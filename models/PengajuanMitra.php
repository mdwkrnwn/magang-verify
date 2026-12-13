<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/AktivitasPengguna.php';
require_once __DIR__ . '/PdoParameterBinder.php';

class PengajuanMitra
{
    public function getApplications(int $mitraId): array
    {
        global $pdo;
        $stmt = $pdo->prepare(
            "SELECT p.id, p.status_pendaftaran, p.status_persetujuan_dosen,
                    p.status_respons_mitra, p.tanggal_pengajuan, p.catatan_dosen,
                    p.catatan_mitra, f.judul, f.tanggal_mulai, f.tanggal_selesai,
                    prof.nim, prof.program_studi,prof.foto_path, u.name AS mahasiswa_nama,
                    m.nama_perusahaan, docs.dokumen
             FROM pendaftaran_magang p
             INNER JOIN formasi_magang f ON f.id = p.formasi_id
             INNER JOIN mitra m ON m.id = f.mitra_id
             INNER JOIN profil_mahasiswa prof ON prof.id = p.mahasiswa_id
             INNER JOIN users u ON u.id = prof.user_id
             LEFT JOIN LATERAL (
                 SELECT json_agg(json_build_object(
                     'id', d.id,
                     'jenis', COALESCE(fd.nama_dokumen, d.jenis_dokumen),
                     'nama', d.nama_asli
                 ) ORDER BY d.id) AS dokumen
                 FROM dokumen_pendaftaran_magang d
                 LEFT JOIN formasi_magang_dokumen fd ON fd.id = d.formasi_dokumen_id
                 WHERE d.pendaftaran_id = p.id
             ) docs ON TRUE
             WHERE m.id = :mitra_id
               AND p.status_pendaftaran IN ('menunggu_respons_mitra', 'seleksi')
               AND (
                    (p.status_persetujuan_dosen = 'menunggu'
                     AND p.dosen_pembimbing_snapshot_id IS NULL)
                    OR
                    (p.status_persetujuan_dosen = 'disetujui'
                     AND p.dosen_pembimbing_snapshot_id IS NOT NULL)
               )
             ORDER BY p.tanggal_pengajuan ASC, p.id ASC"
        );
        $stmt->execute(['mitra_id' => $mitraId]);

        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($items as &$item) {
            $item['dokumen'] = is_string($item['dokumen'] ?? null)
                ? (json_decode($item['dokumen'], true) ?: [])
                : [];
        }
        unset($item);

        return $items;
    }

    public function respond(
        int $mitraId,
        int $applicationId,
        string $decision,
        ?string $note,
        ?int $actorUserId = null
    ): void {
        global $pdo;
        if (!in_array($decision, ['diterima', 'ditolak', 'seleksi'], true)) {
            throw new InvalidArgumentException('Keputusan mitra tidak valid.');
        }
        $note = $note !== null ? trim($note) : null;
        if ($note !== null && mb_strlen($note) > 5000) {
            throw new InvalidArgumentException('Catatan mitra maksimal 5.000 karakter.');
        }

        $pdo->beginTransaction();
        try {
            $applicationStmt = $pdo->prepare(
                "SELECT p.id, p.formasi_id, p.mahasiswa_id, p.status_pendaftaran,
                        p.status_persetujuan_dosen, p.dosen_pembimbing_snapshot_id,
                        m.id AS mitra_id
                 FROM pendaftaran_magang p
                 INNER JOIN formasi_magang f ON f.id = p.formasi_id
                 INNER JOIN mitra m ON m.id = f.mitra_id
                 WHERE p.id = :application_id AND m.id = :mitra_id
                 FOR UPDATE OF p"
            );
            $applicationStmt->execute([
                'application_id' => $applicationId,
                'mitra_id' => $mitraId,
            ]);
            $application = $applicationStmt->fetch(PDO::FETCH_ASSOC);
            if (!$application) {
                throw new RuntimeException('Pengajuan tidak ditemukan atau bukan milik perusahaan Anda.');
            }
            $legacyApprovedApplication = $application['status_persetujuan_dosen'] === 'disetujui'
                && $application['dosen_pembimbing_snapshot_id'] !== null;
            $newApplicationWithoutAdvisor = $application['status_persetujuan_dosen'] === 'menunggu'
                && $application['dosen_pembimbing_snapshot_id'] === null;
            if ((!$legacyApprovedApplication && !$newApplicationWithoutAdvisor)
                || !in_array($application['status_pendaftaran'], ['menunggu_respons_mitra', 'seleksi'], true)
            ) {
                throw new RuntimeException('Pengajuan belum berada pada tahap respons mitra.');
            }
            if ($decision === 'seleksi' && $application['status_pendaftaran'] === 'seleksi') {
                throw new RuntimeException('Pengajuan sudah berada pada tahap seleksi. Pilih keputusan akhir setelah proses seleksi selesai.');
            }

            if ($decision === 'diterima') {
                $formStmt = $pdo->prepare(
                    'SELECT jumlah_kuota, jumlah_diterima FROM formasi_magang WHERE id = :id FOR UPDATE'
                );
                $formStmt->execute(['id' => (int) $application['formasi_id']]);
                $form = $formStmt->fetch(PDO::FETCH_ASSOC);
                if (!$form || (int) $form['jumlah_diterima'] >= (int) $form['jumlah_kuota']) {
                    throw new RuntimeException('Kuota formasi telah penuh; pengajuan tidak dapat diterima.');
                }
                $increment = $pdo->prepare(
                    'UPDATE formasi_magang SET jumlah_diterima = jumlah_diterima + 1, updated_at = CURRENT_TIMESTAMP
                     WHERE id = :id AND jumlah_diterima < jumlah_kuota'
                );
                $increment->execute(['id' => (int) $application['formasi_id']]);
                if ($increment->rowCount() !== 1) {
                    throw new RuntimeException('Kuota formasi berubah saat keputusan disimpan.');
                }
            }

            $nextStatus = match ($decision) {
                'diterima' => 'diterima',
                'ditolak' => 'ditolak_mitra',
                'seleksi' => 'seleksi',
            };
            $update = $pdo->prepare(
                "UPDATE pendaftaran_magang
                 SET status_respons_mitra = :decision,
                     catatan_mitra = :note,
                     waktu_respons_mitra = CURRENT_TIMESTAMP,
                     status_pendaftaran = :next_status,
                     tanggal_selesai_proses = CASE WHEN :terminal THEN CURRENT_TIMESTAMP ELSE NULL END,
                     updated_at = CURRENT_TIMESTAMP
                 WHERE id = :id
                   AND (
                        (status_persetujuan_dosen = 'menunggu'
                         AND dosen_pembimbing_snapshot_id IS NULL)
                        OR
                        (status_persetujuan_dosen = 'disetujui'
                         AND dosen_pembimbing_snapshot_id IS NOT NULL)
                   )
                   AND status_pendaftaran IN ('menunggu_respons_mitra', 'seleksi')"
            );
            PdoParameterBinder::execute($update, [
                'decision' => $decision,
                'note' => $note,
                'next_status' => $nextStatus,
                'terminal' => $decision !== 'seleksi',
                'id' => $applicationId,
            ]);
            if ($update->rowCount() !== 1) {
                throw new RuntimeException('Pengajuan telah diproses atau tidak lagi berada pada tahap respons Mitra.');
            }

            $history = $pdo->prepare(
                'INSERT INTO riwayat_pendaftaran_magang
                    (pendaftaran_id, status_sebelumnya, status_baru, catatan, diubah_oleh)
                 VALUES (:id, :previous, :next, :note, :actor)'
            );
            $history->execute([
                'id' => $applicationId,
                'previous' => (string) $application['status_pendaftaran'],
                'next' => $nextStatus,
                'note' => $note,
                'actor' => $actorUserId,
            ]);

            $studentStmt = $pdo->prepare(
                'SELECT user_id FROM profil_mahasiswa WHERE id = :id'
            );
            $studentStmt->execute(['id' => (int) $application['mahasiswa_id']]);
            $studentUserId = $studentStmt->fetchColumn();
            if ($studentUserId === false) {
                throw new RuntimeException('Profil mahasiswa pengajuan tidak ditemukan.');
            }
            $notification = $pdo->prepare(
                "INSERT INTO notifikasi (user_id, judul, pesan, jenis, referensi_tabel, referensi_id, tautan)
                 VALUES (:user_id, :judul, :pesan, 'pendaftaran', 'pendaftaran_magang', :reference_id, :tautan)"
            );
            $notification->execute([
                'user_id' => (int) $studentUserId,
                'judul' => 'Respons mitra atas pengajuan magang',
                'pesan' => 'Mitra memberikan respons ' . $decision . ' terhadap pengajuan Anda.',
                'reference_id' => $applicationId,
                'tautan' => '/dashboard/mahasiswa/pengajuan/detail/' . $applicationId,
            ]);
            $pdo->commit();

            if ($actorUserId !== null && $actorUserId > 0) {
                (new AktivitasPengguna())->log(
                    $actorUserId,
                    'Respons pengajuan magang diperbarui',
                    'Pengajuan #' . $applicationId . ' direspons mitra dengan keputusan ' . $decision . '.',
                    'pendaftaran',
                    'pendaftaran_magang',
                    $applicationId
                );
            }
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }



    /**
     * Mengambil profil mahasiswa berdasarkan pengajuan yang dimiliki mitra.
     * Hanya portofolio dan sertifikat terverifikasi yang ditampilkan.
     */
    public function getApplicantProfile(int $mitraId, int $applicationId): ?array
    {
        global $pdo;

        // Validasi bahwa pengajuan benar-benar milik mitra yang login.
        $profileStmt = $pdo->prepare(
            "SELECT
            p.id AS application_id,
            prof.id AS profil_id,
            u.id AS user_id,
            u.name AS nama,
            prof.nim,
            prof.program_studi AS prodi,
            prof.angkatan,
            prof.email,
            prof.no_telepon,
            prof.github_url,
            prof.linkedin_url,
            prof.portfolio_url,
            prof.alamat,
            prof.deskripsi AS bio,
            prof.foto_path,
            prof.cv_path,
            prof.cv_nama_asli,
            prof.cv_mime_type,
            prof.cv_ukuran_bytes,
            prof.cv_updated_at
         FROM pendaftaran_magang p
         INNER JOIN formasi_magang f ON f.id = p.formasi_id
         INNER JOIN mitra m ON m.id = f.mitra_id
         INNER JOIN profil_mahasiswa prof ON prof.id = p.mahasiswa_id
         INNER JOIN users u ON u.id = prof.user_id
         WHERE p.id = :application_id
           AND m.id = :mitra_id
         LIMIT 1"
        );

        $profileStmt->execute([
            'application_id' => $applicationId,
            'mitra_id' => $mitraId,
        ]);

        $profile = $profileStmt->fetch(PDO::FETCH_ASSOC);

        if (!$profile) {
            return null;
        }

        $profilId = (int) $profile['profil_id'];
        $userId = (int) $profile['user_id'];

        // Keterampilan mahasiswa.
        $skillStmt = $pdo->prepare(
            "SELECT k.nama
         FROM mahasiswa_keterampilan mk
         INNER JOIN keterampilan k ON k.id = mk.keterampilan_id
         WHERE mk.mahasiswa_id = :profil_id
         ORDER BY k.nama ASC"
        );
        $skillStmt->execute(['profil_id' => $profilId]);

        $profile['skills'] = array_map(
            'strval',
            $skillStmt->fetchAll(PDO::FETCH_COLUMN)
        );

        // Portofolio: hanya yang sudah terverifikasi.
        $portfolioStmt = $pdo->prepare(
            "SELECT p.*
         FROM portofolios p
         WHERE p.mahasiswa_id = :profil_id
           AND p.status_verifikasi = 'terverifikasi'
         ORDER BY p.created_at DESC, p.id DESC"
        );
        $portfolioStmt->execute(['profil_id' => $profilId]);

        $profile['daftar_proyek'] = [];

        $technologyStmt = $pdo->prepare(
            "SELECT nama_teknologi
         FROM portofolio_teknologi
         WHERE portofolio_id = :portfolio_id
         ORDER BY nama_teknologi ASC"
        );

        $portfolioFileStmt = $pdo->prepare(
            "SELECT id, nama_berkas, file_path, tipe_mime, ukuran_byte
         FROM berkas_portofolio
         WHERE portofolio_id = :portfolio_id
         ORDER BY id ASC"
        );

        foreach ($portfolioStmt->fetchAll(PDO::FETCH_ASSOC) as $portfolio) {
            $portfolioId = (int) $portfolio['id'];

            $technologyStmt->execute([
                'portfolio_id' => $portfolioId,
            ]);

            $portfolioFileStmt->execute([
                'portfolio_id' => $portfolioId,
            ]);

            $portfolio['teknologi'] = array_map(
                'strval',
                $technologyStmt->fetchAll(PDO::FETCH_COLUMN)
            );

            $portfolio['berkas'] = $portfolioFileStmt->fetchAll(
                PDO::FETCH_ASSOC
            );

            $profile['daftar_proyek'][] = $portfolio;
        }

        // Sertifikat: hanya yang sudah terverifikasi.
        $certificateStmt = $pdo->prepare(
            "SELECT
            id, nama, jenis, penerbit, tanggal_terbit,
            tanggal_kedaluwarsa, nomor_sertifikat,
            deskripsi, file_path, tautan
         FROM sertifikat
         WHERE user_id = :user_id
           AND status_verifikasi = 'terverifikasi'
         ORDER BY tanggal_terbit DESC NULLS LAST, id DESC"
        );

        $certificateStmt->execute(['user_id' => $userId]);

        $profile['daftar_sertifikat'] = $certificateStmt->fetchAll(
            PDO::FETCH_ASSOC
        );

        // Pengalaman: semua pengalaman manual tanpa filter publikasi.
        // Pengalaman magang otomatis tetap mengikuti aturan penyelesaian
        // dan persetujuan penilaian yang sudah digunakan aplikasi.
        $experienceStmt = $pdo->prepare(
            "SELECT
            jenis, posisi, instansi, lokasi, deskripsi,
            tanggal_mulai, tanggal_selesai, is_otomatis
         FROM (
            SELECT
                jenis, posisi, instansi, lokasi, deskripsi,
                tanggal_mulai, tanggal_selesai,
                status_publikasi, is_otomatis,
                pendaftaran_id, created_at
            FROM pengalaman
            WHERE mahasiswa_id = :experience_profile_id

            UNION ALL

            SELECT
                'magang',
                fm.judul,
                m.nama_perusahaan,
                fm.lokasi_magang,
                fm.deskripsi,
                pen.tanggal_mulai,
                pen.tanggal_selesai,
                'publik',
                TRUE,
                pd.id,
                pd.created_at
            FROM penempatan_magang pen
            INNER JOIN pendaftaran_magang pd
                ON pd.id = pen.pendaftaran_id
            INNER JOIN profil_mahasiswa pm
                ON pm.id = pd.mahasiswa_id
            INNER JOIN formasi_magang fm
                ON fm.id = pd.formasi_id
            INNER JOIN mitra m
                ON m.id = fm.mitra_id
            WHERE pm.id = :completed_profile_id
              AND pen.status = 'selesai'
              AND (
                  SELECT COUNT(DISTINCT n.peran_penilai)
                  FROM penilaian_magang n
                  WHERE n.penempatan_id = pen.id
                    AND n.status = 'disetujui'
                    AND n.peran_penilai IN ('dosen', 'mitra')
              ) = 2
              AND NOT EXISTS (
                  SELECT 1
                  FROM pengalaman e
                  WHERE e.pendaftaran_id = pd.id
              )
         ) combined_experience
         ORDER BY
            tanggal_selesai DESC NULLS LAST,
            tanggal_mulai DESC NULLS LAST,
            created_at DESC"
        );

        $experienceStmt->execute([
            'experience_profile_id' => $profilId,
            'completed_profile_id' => $profilId,
        ]);

        $profile['pengalaman'] = $experienceStmt->fetchAll(
            PDO::FETCH_ASSOC
        );

        return $profile;
    }
}
