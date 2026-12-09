<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/AktivitasPengguna.php';
require_once __DIR__ . '/PdoParameterBinder.php';

class PenilaianMagang
{
    private const FIELDS = [
        'nilai_kedisiplinan',
        'nilai_komunikasi',
        'nilai_kerja_sama',
        'nilai_tanggung_jawab',
        'nilai_keterampilan',
    ];

    /** Pindahkan penempatan ke antrean penilaian setelah tanggal selesai terlewati. */
    public function syncExpiredPlacements(): int
    {
        global $pdo;
        $stmt = $pdo->prepare("UPDATE penempatan_magang
            SET status = 'menunggu_penilaian', updated_at = CURRENT_TIMESTAMP
            WHERE status = 'berlangsung' AND tanggal_selesai < CURRENT_DATE");
        $stmt->execute();
        return $stmt->rowCount();
    }

    /** Antrean penilaian yang diajukan Dosen/Mitra untuk diperiksa Koordinator. */
    public function getCoordinatorQueue(): array
    {
        global $pdo;
        $this->syncExpiredPlacements();
        $stmt = $pdo->query("
            SELECT
                n.id AS penilaian_id,
                n.penempatan_id,
                n.peran_penilai,
                n.status AS status_penilaian,

                n.nilai_kedisiplinan,
                n.nilai_komunikasi,
                n.nilai_kerja_sama,
                n.nilai_tanggung_jawab,
                n.nilai_keterampilan,

                n.nilai_akhir,
                n.catatan,
                n.dinilai_pada,

                pm.status AS status_penempatan,
                pm.tanggal_mulai,
                pm.tanggal_selesai,

                u.name AS mahasiswa_nama,
                prof.nim,
                f.judul,
                m.nama_perusahaan,

                COALESCE(
                    penilai.name,
                    penilai_mitra.nama_perusahaan
                ) AS nama_penilai,

                (
                    SELECT COUNT(*)
                    FROM penilaian_magang nx
                    WHERE nx.penempatan_id = pm.id
                    AND nx.status = 'disetujui'
                ) AS jumlah_disetujui

            FROM penilaian_magang n

            JOIN penempatan_magang pm
                ON pm.id = n.penempatan_id

            JOIN pendaftaran_magang p
                ON p.id = pm.pendaftaran_id

            JOIN profil_mahasiswa prof
                ON prof.id = p.mahasiswa_id

            JOIN users u
                ON u.id = prof.user_id

            JOIN formasi_magang f
                ON f.id = p.formasi_id

            JOIN mitra m
                ON m.id = f.mitra_id

            LEFT JOIN users penilai
                ON n.peran_penilai = 'dosen'
                AND penilai.id = n.penilai_id

            LEFT JOIN mitra penilai_mitra
                ON n.peran_penilai = 'mitra'
                AND penilai_mitra.id = n.penilai_mitra_id

            WHERE n.status = 'diajukan'

            ORDER BY
                n.dinilai_pada ASC NULLS LAST,
                pm.tanggal_selesai DESC,
                n.id ASC
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Keputusan Koordinator atas satu penilaian. */
    public function reviewByCoordinator(int $assessmentId, int $coordinatorUserId, string $decision, string $note = ''): void
    {
        global $pdo;
        if (!in_array($decision, ['disetujui', 'perlu_revisi'], true)) {
            throw new InvalidArgumentException('Keputusan penilaian tidak valid.');
        }
        $note = trim($note);
        if ($decision === 'perlu_revisi' && $note === '') {
            throw new InvalidArgumentException('Catatan wajib diisi jika penilaian perlu direvisi.');
        }
        if (mb_strlen($note) > 5000) {
            throw new InvalidArgumentException('Catatan maksimal 5.000 karakter.');
        }

        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare("SELECT n.id, n.penempatan_id, n.peran_penilai, n.status,
                    pm.pendaftaran_id, pm.status AS status_penempatan,
                    prof.user_id AS mahasiswa_user_id
                FROM penilaian_magang n
                JOIN penempatan_magang pm ON pm.id = n.penempatan_id
                JOIN pendaftaran_magang p ON p.id = pm.pendaftaran_id
                JOIN profil_mahasiswa prof ON prof.id = p.mahasiswa_id
                WHERE n.id = :id FOR UPDATE OF n, pm");
            $stmt->execute(['id' => $assessmentId]);
            $assessment = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$assessment) {
                throw new RuntimeException('Penilaian tidak ditemukan.');
            }
            if (!in_array($assessment['status'], ['diajukan', 'perlu_revisi'], true)) {
                throw new RuntimeException('Penilaian ini sudah diproses atau belum diajukan.');
            }
            if ($assessment['status_penempatan'] !== 'menunggu_penilaian') {
                throw new RuntimeException('Penempatan belum berada pada tahap penilaian.');
            }

            $update = $pdo->prepare("UPDATE penilaian_magang SET status = :status,
                catatan = CASE WHEN :note_check = '' THEN catatan
                    ELSE concat_ws(E'\\n\\n', NULLIF(catatan, ''), 'Catatan Koordinator: ' || :note_value) END,
                updated_at = CURRENT_TIMESTAMP WHERE id = :id");
            $update->execute(['status' => $decision, 'note_check' => $note, 'note_value' => $note, 'id' => $assessmentId]);

            $approved = $pdo->prepare("SELECT COUNT(DISTINCT peran_penilai)
                FROM penilaian_magang
                WHERE penempatan_id = :placement_id AND status = 'disetujui'
                  AND peran_penilai IN ('dosen', 'mitra')");
            $approved->execute(['placement_id' => (int) $assessment['penempatan_id']]);
            $bothApproved = (int) $approved->fetchColumn() === 2;

            if ($bothApproved) {
                $finish = $pdo->prepare("UPDATE penempatan_magang SET status = 'selesai', updated_at = CURRENT_TIMESTAMP
                    WHERE id = :id AND status = 'menunggu_penilaian'");
                $finish->execute(['id' => (int) $assessment['penempatan_id']]);

                // Unique(pendaftaran_id) menjamin pengalaman otomatis tidak terduplikasi.
                $experience = $pdo->prepare("INSERT INTO pengalaman
                    (mahasiswa_id, pendaftaran_id, jenis, posisi, instansi, lokasi, deskripsi,
                     tanggal_mulai, tanggal_selesai, status_publikasi, is_otomatis)
                    SELECT p.mahasiswa_id, p.id, 'magang', f.judul, m.nama_perusahaan,
                           f.lokasi_magang, f.deskripsi, pm.tanggal_mulai, pm.tanggal_selesai,
                           'publik', TRUE
                    FROM penempatan_magang pm
                    JOIN pendaftaran_magang p ON p.id = pm.pendaftaran_id
                    JOIN formasi_magang f ON f.id = p.formasi_id
                    JOIN mitra m ON m.id = f.mitra_id
                    WHERE pm.id = :placement_id
                    ON CONFLICT (pendaftaran_id) DO NOTHING");
                $experience->execute(['placement_id' => (int) $assessment['penempatan_id']]);

                $studentNotice = $pdo->prepare("INSERT INTO notifikasi
                    (user_id, judul, pesan, jenis, referensi_tabel, referensi_id, tautan)
                    VALUES (:user_id, 'Penilaian magang selesai',
                    'Penilaian dari Dosen dan Mitra telah disetujui. Pengalaman magang otomatis ditambahkan ke profil Anda.',
                    'penilaian', 'penempatan_magang', :reference_id, '/dashboard/mahasiswa/pengalaman')");
                $studentNotice->execute([
                    'user_id' => (int) $assessment['mahasiswa_user_id'],
                    'reference_id' => (int) $assessment['penempatan_id'],
                ]);
            }

            $this->notifyAssessmentReviewer((int) $assessment['penempatan_id'], $assessment['peran_penilai'], $decision);
            $pdo->commit();

            (new AktivitasPengguna())->log(
                $coordinatorUserId,
                $decision === 'disetujui' ? 'Penilaian magang disetujui' : 'Penilaian magang diminta revisi',
                'Koordinator memproses penilaian #' . $assessmentId . '.',
                'penilaian', 'penilaian_magang', $assessmentId
            );
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $e;
        }
    }

    private function notifyAssessmentReviewer(int $placementId, string $role, string $decision): void
    {
        global $pdo;

        // Akun Mitra berdiri sendiri dan belum menggunakan tabel notifikasi users.
        if ($role === 'mitra') {
            return;
        }

        $stmt = $pdo->prepare("
            SELECT DISTINCT n.penilai_id
            FROM penilaian_magang n
            WHERE n.penempatan_id = :placement_id
            AND n.peran_penilai = :role
        ");
        $stmt->execute(['placement_id' => $placementId, 'role' => $role]);
        $reviewerId = $stmt->fetchColumn();
        if ($reviewerId === false) return;
        $notice = $pdo->prepare("INSERT INTO notifikasi
            (user_id, judul, pesan, jenis, referensi_tabel, referensi_id, tautan)
            VALUES (:user_id, :judul, :pesan, 'penilaian', 'penempatan_magang', :reference_id, :tautan)");
        $notice->execute([
            'user_id' => (int) $reviewerId,
            'judul' => $decision === 'disetujui' ? 'Penilaian disetujui Koordinator' : 'Penilaian perlu direvisi',
            'pesan' => $decision === 'disetujui'
                ? 'Koordinator Magang telah menyetujui penilaian Anda.'
                : 'Koordinator Magang meminta revisi pada penilaian Anda.',
            'reference_id' => $placementId,
            'tautan' => $role === 'dosen' ? '/dashboard/dosen/penilaian' : '/dashboard/mitra/penilaian',
        ]);
    }

    public function getAssignments(int $identityId, string $role, ?int $actorUserId = null): array
    {
        global $pdo;
        $this->assertRole($role);
        $this->syncExpiredPlacements();
        $ownership = $role === 'dosen' ? 'pd.user_id = :identity_id' : 'm.id = :identity_id';
        $stmt = $pdo->prepare(
            "SELECT pm.id AS penempatan_id, pm.id AS id, pm.status AS status_penempatan,
                    pm.tanggal_mulai, pm.tanggal_selesai,
                    u.name AS mahasiswa_nama, prof.nim,
                    f.judul, m.nama_perusahaan,
                    n.id AS penilaian_id, n.nilai_kedisiplinan, n.nilai_komunikasi,
                    n.nilai_kerja_sama, n.nilai_tanggung_jawab, n.nilai_keterampilan,
                    n.nilai_akhir, n.catatan, n.status AS status_penilaian,
                    n.dinilai_pada
             FROM penempatan_magang pm
             INNER JOIN pendaftaran_magang p ON p.id = pm.pendaftaran_id
             INNER JOIN profil_mahasiswa prof ON prof.id = p.mahasiswa_id
             INNER JOIN users u ON u.id = prof.user_id
             INNER JOIN formasi_magang f ON f.id = p.formasi_id
             INNER JOIN mitra m ON m.id = f.mitra_id
             LEFT JOIN profil_dosen pd ON pd.id = pm.dosen_pembimbing_id
             LEFT JOIN penilaian_magang n
                ON n.penempatan_id = pm.id
                AND n.peran_penilai = :role
                AND (
                    (:role = 'dosen' AND n.penilai_id = :assessment_identity_id)
                OR
                    (:role = 'mitra' AND n.penilai_mitra_id = :assessment_identity_id)
                )
             WHERE {$ownership}
               AND pm.status IN ('menunggu_penilaian', 'selesai')
             ORDER BY pm.tanggal_selesai DESC, pm.id DESC"
        );
        $stmt->execute([
            'identity_id' => $identityId,
            'assessment_identity_id' => $identityId,
            'role' => $role,
        ]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function save(
        int $identityId,
        string $role,
        int $placementId,
        array $input,
        bool $submit,
        ?int $actorUserId = null
    ): void
    {
        global $pdo;
        $this->assertRole($role);
     
        $penilaiId = $role === 'dosen' ? $identityId : null;
        $penilaiMitraId = $role === 'mitra' ? $identityId : null;

        $scores = [];
        foreach (self::FIELDS as $field) {
            $raw = trim((string) ($input[$field] ?? ''));
            if ($raw === '') {
                $scores[$field] = null;
                continue;
            }
            if (!is_numeric($raw) || (float) $raw < 0 || (float) $raw > 100) {
                throw new InvalidArgumentException('Nilai harus berupa angka antara 0 dan 100.');
            }
            $scores[$field] = number_format((float) $raw, 2, '.', '');
        }
        if ($submit) {
            $missingFields = array_filter(self::FIELDS, static fn(string $field): bool => $scores[$field] === null);
            if ($missingFields !== []) {
                throw new InvalidArgumentException('Lengkapi seluruh lima aspek penilaian sebelum mengajukan penilaian.');
            }
        }

        $allScoresFilled = !in_array(null, $scores, true);

        $finalScore = null;

        if ($allScoresFilled) {
            $totalScore = array_sum(array_map('floatval', $scores));
            $finalScore = number_format(
                $totalScore / count(self::FIELDS),
                2,
                '.',
                ''
            );
        }
        
        $note = trim((string) ($input['catatan'] ?? ''));
        if (mb_strlen($note) > 5000) {
            throw new InvalidArgumentException('Catatan maksimal 5.000 karakter.');
        }

        $ownership = $role === 'dosen' ? 'pd.user_id = :identity_id' : 'm.id = :identity_id';
        $pdo->beginTransaction();
        try {
            $placementStmt = $pdo->prepare(
                "SELECT pm.id, pm.status
                 FROM penempatan_magang pm
                 INNER JOIN pendaftaran_magang p ON p.id = pm.pendaftaran_id
                 INNER JOIN formasi_magang f ON f.id = p.formasi_id
                 INNER JOIN mitra m ON m.id = f.mitra_id
                 LEFT JOIN profil_dosen pd ON pd.id = pm.dosen_pembimbing_id
                 WHERE pm.id = :placement_id AND {$ownership}
                 FOR UPDATE OF pm"
            );
            $placementStmt->execute(['placement_id' => $placementId, 'identity_id' => $identityId]);
            $placement = $placementStmt->fetch(PDO::FETCH_ASSOC);
            if (!$placement) {
                throw new RuntimeException('Penempatan tidak ditemukan atau bukan dalam kewenangan Anda.');
            }
            if (!in_array($placement['status'], ['menunggu_penilaian', 'selesai'], true)) {
                throw new RuntimeException('Penilaian hanya tersedia setelah penempatan memasuki tahap menunggu penilaian atau selesai.');
            }

            $identityColumn = $role === 'dosen' ? 'penilai_id' : 'penilai_mitra_id';

            $existingStmt = $pdo->prepare(
                "SELECT id, status FROM penilaian_magang
                WHERE penempatan_id = :placement_id
                AND {$identityColumn} = :reviewer_id
                AND peran_penilai = :role
                FOR UPDATE"
            );

            $existingStmt->execute([
                'placement_id' => $placementId,
                'reviewer_id' => $identityId,
                'role' => $role,
            ]);
            $existing = $existingStmt->fetch(PDO::FETCH_ASSOC);
            if ($existing && !in_array($existing['status'], ['draft', 'perlu_revisi'], true)) {
                throw new RuntimeException('Penilaian yang telah diajukan tidak dapat diubah.');
            }

            $status = $submit ? 'diajukan' : 'draft';
            if ($existing) {
                $stmt = $pdo->prepare(
                    'UPDATE penilaian_magang SET
                        nilai_kedisiplinan = :kedisiplinan,
                        nilai_komunikasi = :komunikasi,
                        nilai_kerja_sama = :kerja_sama,
                        nilai_tanggung_jawab = :tanggung_jawab,
                        nilai_keterampilan = :keterampilan,
                        nilai_akhir = :nilai_akhir,
                        catatan = :catatan,
                        status = :status,
                        dinilai_pada = CASE WHEN :is_submitted THEN CURRENT_TIMESTAMP ELSE NULL END,
                        updated_at = CURRENT_TIMESTAMP
                     WHERE id = :id'
                );
                $params = $this->scoreParams($scores, $finalScore, $note, $status, $submit);
                $params['id'] = (int) $existing['id'];
                PdoParameterBinder::execute($stmt, $params);
                $assessmentId = (int) $existing['id'];
            } else {
                $stmt = $pdo->prepare(
                    'INSERT INTO penilaian_magang
                        (penempatan_id, penilai_id, penilai_mitra_id, peran_penilai,
                         nilai_kedisiplinan, nilai_komunikasi, nilai_kerja_sama,
                         nilai_tanggung_jawab, nilai_keterampilan, nilai_akhir,
                         catatan, status, dinilai_pada)
                     VALUES (
                         :placement_id, :penilai_id, :penilai_mitra_id, :role,
                         :kedisiplinan, :komunikasi, :kerja_sama,
                         :tanggung_jawab, :keterampilan, :nilai_akhir,
                         :catatan, :status,
                         CASE WHEN :is_submitted THEN CURRENT_TIMESTAMP ELSE NULL END
                     )
                     RETURNING id'
                );
                $params = $this->scoreParams($scores, $finalScore, $note, $status, $submit);

                $params += [
                    'placement_id' => $placementId,
                    'penilai_id' => $penilaiId,
                    'penilai_mitra_id' => $penilaiMitraId,
                    'role' => $role,
                ];

                PdoParameterBinder::execute($stmt, $params);
                $assessmentId = (int) $stmt->fetchColumn();
            }

            if ($submit) {
                $studentStmt = $pdo->prepare(
                    'SELECT prof.user_id FROM penempatan_magang pm
                     INNER JOIN pendaftaran_magang p ON p.id = pm.pendaftaran_id
                     INNER JOIN profil_mahasiswa prof ON prof.id = p.mahasiswa_id
                     WHERE pm.id = :id'
                );
                $studentStmt->execute(['id' => $placementId]);
                $studentUserId = $studentStmt->fetchColumn();
                if ($studentUserId !== false) {
                    $notification = $pdo->prepare(
                        "INSERT INTO notifikasi (user_id, judul, pesan, jenis, referensi_tabel, referensi_id, tautan)
                         VALUES (:user_id, :judul, :pesan, 'penilaian', 'penilaian_magang', :reference_id, :tautan)"
                    );
                    $notification->execute([
                        'user_id' => (int) $studentUserId,
                        'judul' => 'Penilaian magang dikirim',
                        'pesan' => 'Penilai ' . $role . ' telah mengirim penilaian magang.',
                        'reference_id' => $assessmentId,
                        'tautan' => '/dashboard/mahasiswa',
                    ]);
                }
            }
            $pdo->commit();

            if ($role === 'dosen') {
                (new AktivitasPengguna())->log(
                    $identityId,
                    $submit ? 'Penilaian magang diajukan' : 'Draft penilaian magang disimpan',
                    'Penilaian dosen untuk penempatan #' . $placementId . ' berhasil disimpan.',
                    'penilaian',
                    'penilaian_magang',
                    $assessmentId
                );
            }
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    private function scoreParams(array $scores, ?string $finalScore, string $note, string $status, bool $submit): array
    {
        return [
            'kedisiplinan' => $scores['nilai_kedisiplinan'],
            'komunikasi' => $scores['nilai_komunikasi'],
            'kerja_sama' => $scores['nilai_kerja_sama'],
            'tanggung_jawab' => $scores['nilai_tanggung_jawab'],
            'keterampilan' => $scores['nilai_keterampilan'],
            'nilai_akhir' => $finalScore,
            'catatan' => $note !== '' ? $note : null,
            'status' => $status,
            'is_submitted' => $submit,
        ];
    }

    private function assertRole(string $role): void
    {
        if (!in_array($role, ['dosen', 'mitra'], true)) {
            throw new InvalidArgumentException('Role tidak dapat memberikan penilaian magang.');
        }
    }
}
