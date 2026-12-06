<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

class DashboardDosen
{
    
public function getBimbingan(int $userId): array
{
    global $pdo;

    $stmt = $pdo->prepare(
        "SELECT
            pm.id AS penempatan_id,
            pm.status AS status_penempatan,
            pm.tanggal_mulai,
            pm.tanggal_selesai,

            p.id AS pendaftaran_id,
            prof.id AS mahasiswa_id,
            prof.nim,
            prof.program_studi,
            u.name AS mahasiswa_nama,

            f.judul,
            m.nama_perusahaan,

            COALESCE(lb.minggu_total, 0) AS logbook_minggu_total,
            COALESCE(lb.hari_total, 0) AS logbook_hari_total,
            COALESCE(lb.hari_terisi, 0) AS logbook_hari_terisi

        FROM penugasan_pembimbing pp

        INNER JOIN profil_dosen pd
            ON pd.id = pp.dosen_pembimbing_id

        INNER JOIN proses_magang pr
            ON pr.id = pp.proses_magang_id

        INNER JOIN pendaftaran_magang p
            ON p.proses_magang_id = pr.id

        INNER JOIN profil_mahasiswa prof
            ON prof.id = p.mahasiswa_id

        INNER JOIN users u
            ON u.id = prof.user_id

        INNER JOIN formasi_magang f
            ON f.id = p.formasi_id

        INNER JOIN mitra m
            ON m.id = f.mitra_id

        LEFT JOIN penempatan_magang pm
            ON pm.pendaftaran_id = p.id
            AND pm.dosen_pembimbing_id = pp.dosen_pembimbing_id

        LEFT JOIN LATERAL (
            SELECT
                COUNT(lm.id) AS minggu_total,

                COALESCE(
                    SUM((lm.tanggal_selesai - lm.tanggal_mulai) + 1),
                    0
                ) AS hari_total,

                COALESCE(SUM(h.hari_terisi), 0) AS hari_terisi

            FROM logbook_mingguan lm

            LEFT JOIN LATERAL (
                SELECT COUNT(*) AS hari_terisi
                FROM logbook_harian lh
                WHERE lh.logbook_id = lm.id
            ) h ON TRUE

            WHERE lm.penempatan_id = pm.id
        ) lb ON TRUE

        WHERE
            pd.user_id = :user_id
            AND pp.status = 'aktif'
            AND pr.status = 'aktif'
            AND p.status_pendaftaran = 'diterima'

        ORDER BY
            CASE
                WHEN pm.status = 'berlangsung' THEN 0
                WHEN pm.status = 'persiapan' THEN 1
                WHEN pm.id IS NULL THEN 2
                ELSE 3
            END,
            pm.tanggal_mulai DESC NULLS LAST,
            pp.id DESC"
    );

    $stmt->execute([
        'user_id' => $userId
    ]);

    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($students as &$student) {
        $student['penempatan_id'] =
            $student['penempatan_id'] !== null
                ? (int) $student['penempatan_id']
                : null;

        $student['logbook_minggu_total'] =
            (int) $student['logbook_minggu_total'];

        $student['logbook_hari_total'] =
            (int) $student['logbook_hari_total'];

        $student['logbook_hari_terisi'] =
            (int) $student['logbook_hari_terisi'];

        $status = $student['status_penempatan'];

        $student['status_label'] = match ($status) {
            'berlangsung' => 'Sedang Magang',
            'persiapan' => 'Persiapan',
            'menunggu_penilaian' => 'Menunggu Penilaian',
            'selesai' => 'Selesai',
            'dibatalkan' => 'Dibatalkan',
            null => 'Menunggu Penempatan',
            default => ucfirst(str_replace('_', ' ', (string) $status)),
        };
    }

    unset($student);

    return $students;
}

    public function getPlacementForLecturer(int $userId, int $placementId): ?array
    {
        global $pdo;

        $stmt = $pdo->prepare(
            "SELECT pm.id AS penempatan_id, pm.status AS status_penempatan,
                    pm.tanggal_mulai, pm.tanggal_selesai,
                    pm.tanggal_penetapan,
                    prof.id AS mahasiswa_id, prof.user_id AS mahasiswa_user_id,
                    prof.nim, prof.program_studi,
                    u.name AS mahasiswa_nama, f.judul, m.nama_perusahaan,
                    m.alamat AS lokasi_perusahaan
             FROM penempatan_magang pm
             INNER JOIN profil_dosen pd ON pd.id = pm.dosen_pembimbing_id
             INNER JOIN pendaftaran_magang p ON p.id = pm.pendaftaran_id
             INNER JOIN profil_mahasiswa prof ON prof.id = p.mahasiswa_id
             INNER JOIN users u ON u.id = prof.user_id
             INNER JOIN formasi_magang f ON f.id = p.formasi_id
             INNER JOIN mitra m ON m.id = f.mitra_id
             WHERE pd.user_id = :user_id AND pm.id = :placement_id
             LIMIT 1"
        );
        $stmt->execute(['user_id' => $userId, 'placement_id' => $placementId]);
        $placement = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$placement) {
            return null;
        }

        $placement['status_label'] = match ($placement['status_penempatan']) {
            'berlangsung' => 'Sedang Magang',
            'persiapan' => 'Persiapan',
            'menunggu_penilaian' => 'Menunggu Penilaian',
            'selesai' => 'Selesai',
            'dibatalkan' => 'Dibatalkan',
            default => ucfirst(str_replace('_', ' ', (string) $placement['status_penempatan'])),
        };

        return $placement;
    }

    public function getBimbinganStatistics(int $userId): array
    {
        global $pdo;

        $stmt = $pdo->prepare(
            "SELECT
            total_mahasiswa,
            total_berlangsung,
            total_persiapan,
            total_logbook_pending
         FROM v_dashboard_dosen_statistik
         WHERE dosen_user_id = :user_id
         LIMIT 1"
        );

        $stmt->execute(['user_id' => $userId]);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return [
            'mahasiswa' => (int) ($row['total_mahasiswa'] ?? 0),
            'berlangsung' => (int) ($row['total_berlangsung'] ?? 0),
            'persiapan' => (int) ($row['total_persiapan'] ?? 0),
            'logbook_pending' => (int) ($row['total_logbook_pending'] ?? 0),
        ];
    }

    public function getPlacementStatistics(array $placements): array
    {
        $statistics = [
            'mahasiswa' => count($placements),
            'berlangsung' => 0,
            'persiapan' => 0,
            'menunggu_penilaian' => 0,
            'selesai' => 0,
        ];

        foreach ($placements as $placement) {
            $status = (string) ($placement['status_penempatan'] ?? '');
            if (array_key_exists($status, $statistics)) {
                $statistics[$status]++;
            }
        }

        return $statistics;
    }

    public function getVerificationSummaryForLecturer(int $userId, int $placementId): array
    {
        global $pdo;

        $owner = $pdo->prepare(
            'SELECT prof.id AS mahasiswa_id, prof.user_id AS mahasiswa_user_id
             FROM penempatan_magang pm
             INNER JOIN profil_dosen pd ON pd.id = pm.dosen_pembimbing_id
             INNER JOIN pendaftaran_magang p ON p.id = pm.pendaftaran_id
             INNER JOIN profil_mahasiswa prof ON prof.id = p.mahasiswa_id
             WHERE pm.id = :placement_id AND pd.user_id = :user_id
             LIMIT 1'
        );
        $owner->execute(['placement_id' => $placementId, 'user_id' => $userId]);
        $student = $owner->fetch(PDO::FETCH_ASSOC);
        if (!$student) {
            throw new RuntimeException('Penempatan tidak ditemukan atau bukan dalam kewenangan Anda.');
        }

        $certificateStmt = $pdo->prepare(
            'SELECT status_verifikasi, COUNT(*) AS total
             FROM sertifikat
             WHERE user_id = :user_id
             GROUP BY status_verifikasi'
        );
        $certificateStmt->execute(['user_id' => (int) $student['mahasiswa_user_id']]);

        $portfolioStmt = $pdo->prepare(
            'SELECT status_verifikasi, COUNT(*) AS total
             FROM portofolios
             WHERE mahasiswa_id = :mahasiswa_id
             GROUP BY status_verifikasi'
        );
        $portfolioStmt->execute(['mahasiswa_id' => (int) $student['mahasiswa_id']]);

        $groupCounts = static function (array $rows): array {
            $counts = [];
            foreach ($rows as $row) {
                $counts[(string) $row['status_verifikasi']] = (int) $row['total'];
            }
            return $counts;
        };

        return [
            'sertifikat' => $groupCounts($certificateStmt->fetchAll(PDO::FETCH_ASSOC)),
            'portofolio' => $groupCounts($portfolioStmt->fetchAll(PDO::FETCH_ASSOC)),
        ];
    }

    public function getLaporanUntukVerifikasi(int $userId): array
    {
        global $pdo;

        $stmt = $pdo->prepare(
            "SELECT
            lm.id AS laporan_id,
            lm.penempatan_id,
            lm.jenis_laporan,
            lm.judul AS judul_laporan,
            lm.versi_terkini,
            lm.status AS status_laporan,
            lm.diajukan_pada,
            lm.created_at,
            lm.minggu_ke,
            lm.file_path,
            lm.tanggal_unggah,

            pm.status AS status_penempatan,

            prof.id AS mahasiswa_id,
            prof.nim,
            prof.program_studi,
            u.name AS mahasiswa_nama,

            f.judul AS judul_formasi,
            m.nama_perusahaan,

            pemeriksaan.id AS pemeriksaan_id,
            pemeriksaan.pemeriksa_id,
            pemeriksaan.tahap_pemeriksaan,
            pemeriksaan.status AS status_pemeriksaan,
            pemeriksaan.catatan,
            pemeriksaan.tanggal_pemeriksaan

        FROM laporan_magang lm

        INNER JOIN penempatan_magang pm
            ON pm.id = lm.penempatan_id

        INNER JOIN profil_dosen pd
            ON pd.id = pm.dosen_pembimbing_id

        INNER JOIN pendaftaran_magang p
            ON p.id = pm.pendaftaran_id

        INNER JOIN profil_mahasiswa prof
            ON prof.id = p.mahasiswa_id

        INNER JOIN users u
            ON u.id = prof.user_id

        INNER JOIN formasi_magang f
            ON f.id = p.formasi_id

        INNER JOIN mitra m
            ON m.id = f.mitra_id

        LEFT JOIN LATERAL (
        SELECT
            pl.id,
            pl.pemeriksa_id,
            pl.tahap_pemeriksaan,
            pl.status,
            pl.catatan,
            pl.tanggal_pemeriksaan
        FROM pemeriksaan_laporan pl
        WHERE pl.laporan_id = lm.id
        AND pl.tahap_pemeriksaan = 'dosen'
        ORDER BY pl.id DESC
        LIMIT 1
        ) pemeriksaan ON TRUE

        WHERE pd.user_id = :user_id
        AND lm.status = 'diajukan'

        ORDER BY
            CASE
                WHEN pemeriksaan.status IS NULL THEN 0
                ELSE 1
            END,
            lm.diajukan_pada DESC NULLS LAST,
            lm.id DESC"
        );

        $stmt->execute([
            'user_id' => $userId,
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }



    public function getDetailLaporanUntukVerifikasi(
        int $userId,
        int $laporanId
    ): ?array {
        global $pdo;

        $stmt = $pdo->prepare(
            "SELECT
            lm.id AS laporan_id,
            lm.penempatan_id,
            lm.jenis_laporan,
            lm.judul AS judul_laporan,
            lm.versi_terkini,
            lm.status AS status_laporan,
            lm.diajukan_pada,
            lm.created_at,
            lm.minggu_ke,
            lm.file_path,
            lm.tanggal_unggah,

            pm.status AS status_penempatan,
            pm.tanggal_mulai,
            pm.tanggal_selesai,

            prof.id AS mahasiswa_id,
            prof.nim,
            prof.program_studi,
            u.name AS mahasiswa_nama,

            f.judul AS judul_formasi,
            m.nama_perusahaan,
            m.alamat AS lokasi_perusahaan,

            pemeriksaan.id AS pemeriksaan_id,
            pemeriksaan.pemeriksa_id,
            pemeriksaan.status AS status_pemeriksaan,
            pemeriksaan.catatan,
            pemeriksaan.tanggal_pemeriksaan

        FROM laporan_magang lm

        INNER JOIN penempatan_magang pm
            ON pm.id = lm.penempatan_id

        INNER JOIN profil_dosen pd
            ON pd.id = pm.dosen_pembimbing_id

        INNER JOIN pendaftaran_magang p
            ON p.id = pm.pendaftaran_id

        INNER JOIN profil_mahasiswa prof
            ON prof.id = p.mahasiswa_id

        INNER JOIN users u
            ON u.id = prof.user_id

        INNER JOIN formasi_magang f
            ON f.id = p.formasi_id

        INNER JOIN mitra m
            ON m.id = f.mitra_id

        LEFT JOIN LATERAL (
            SELECT
                pl.id,
                pl.pemeriksa_id,
                pl.status,
                pl.catatan,
                pl.tanggal_pemeriksaan
            FROM pemeriksaan_laporan pl
            WHERE pl.laporan_id = lm.id
              AND pl.tahap_pemeriksaan = 'dosen'
            ORDER BY pl.id DESC
            LIMIT 1
        ) pemeriksaan ON TRUE

        WHERE pd.user_id = :user_id
          AND lm.id = :laporan_id

        LIMIT 1"
        );

        $stmt->execute([
            'user_id' => $userId,
            'laporan_id' => $laporanId,
        ]);

        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return $result ?: null;
    }

    public function updateStatusLaporan(
        int $userId,
        int $laporanId,
        string $status
    ): bool {
        global $pdo;

        $allowedStatuses = [
            LaporanMagang::REVIEWED_BY_LECTURER,
            LaporanMagang::NEEDS_REVISION,
            LaporanMagang::REJECTED,
        ];

        if (!in_array($status, $allowedStatuses, true)) {
            throw new InvalidArgumentException('Status laporan tidak valid.');
        }

        $stmt = $pdo->prepare(
            "UPDATE laporan_magang lm
         SET status = :status,
             updated_at = CURRENT_TIMESTAMP
         WHERE lm.id = :laporan_id
           AND lm.status = :status_awal
           AND EXISTS (
               SELECT 1
               FROM penempatan_magang pm
               INNER JOIN profil_dosen pd
                   ON pd.id = pm.dosen_pembimbing_id
               WHERE pm.id = lm.penempatan_id
                 AND pd.user_id = :user_id
           )"
        );

        $stmt->execute([
            'status' => $status,
            'laporan_id' => $laporanId,
            'status_awal' => LaporanMagang::SUBMITTED,
            'user_id' => $userId,
        ]);

        return $stmt->rowCount() === 1;
    }
}
