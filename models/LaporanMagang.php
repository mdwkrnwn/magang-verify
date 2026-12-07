<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

class LaporanMagang
{
    public const WEEKLY = 'laporan_mingguan';
    public const FINAL = 'laporan_akhir';

    public const DRAFT = 'draft';
    public const SUBMITTED = 'diajukan';
    public const REVIEWED_BY_LECTURER = 'diperiksa_dosen';
    public const NEEDS_REVISION = 'perlu_revisi';
    public const WAITING_VERIFICATION = 'menunggu_verifikasi';
    public const VERIFIED = 'terverifikasi';
    public const REJECTED = 'ditolak';

    /**
     * Mengambil seluruh penempatan milik mahasiswa beserta ringkasan laporan.
     */
    public function getPlacements(int $userId): array
    {
        global $pdo;

        $stmt = $pdo->prepare(
            "SELECT
                pm.id,
                pm.pendaftaran_id,
                pm.status,
                pm.tanggal_mulai,
                pm.tanggal_selesai,
                f.judul,
                m.nama_perusahaan,
                COALESCE(r.total_laporan, 0) AS total_laporan,
                COALESCE(r.total_mingguan, 0) AS total_mingguan,
                COALESCE(r.total_akhir, 0) AS total_akhir
            FROM penempatan_magang pm
            INNER JOIN pendaftaran_magang p
                ON p.id = pm.pendaftaran_id
            INNER JOIN profil_mahasiswa prof
                ON prof.id = p.mahasiswa_id
            INNER JOIN formasi_magang f
                ON f.id = p.formasi_id
            INNER JOIN mitra m
                ON m.id = f.mitra_id
            LEFT JOIN (
                SELECT
                    penempatan_id,
                    COUNT(*) AS total_laporan,
                    COUNT(*) FILTER (
                        WHERE jenis_laporan = 'laporan_mingguan'
                    ) AS total_mingguan,
                    COUNT(*) FILTER (
                        WHERE jenis_laporan = 'laporan_akhir'
                    ) AS total_akhir
                FROM laporan_magang
                GROUP BY penempatan_id
            ) r ON r.penempatan_id = pm.id
            WHERE prof.user_id = :user_id
            ORDER BY pm.tanggal_mulai DESC, pm.id DESC"
        );

        $stmt->execute(['user_id' => $userId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Mengambil satu penempatan yang benar-benar dimiliki mahasiswa.
     */
    public function getPlacement(int $userId, ?int $placementId = null): ?array
    {
        global $pdo;

        $sql =
            "SELECT
                pm.id,
                pm.pendaftaran_id,
                pm.status,
                pm.tanggal_mulai,
                pm.tanggal_selesai,
                pm.dosen_pembimbing_id,
                f.judul,
                m.id AS mitra_id,
                m.nama_perusahaan,
                pd.user_id AS dosen_user_id
            FROM penempatan_magang pm
            INNER JOIN pendaftaran_magang p
                ON p.id = pm.pendaftaran_id
            INNER JOIN profil_mahasiswa prof
                ON prof.id = p.mahasiswa_id
            INNER JOIN formasi_magang f
                ON f.id = p.formasi_id
            INNER JOIN mitra m
                ON m.id = f.mitra_id
            LEFT JOIN profil_dosen pd
                ON pd.id = pm.dosen_pembimbing_id
            WHERE prof.user_id = :user_id";

        $params = ['user_id' => $userId];

        if ($placementId !== null) {
            $sql .= ' AND pm.id = :placement_id';
            $params['placement_id'] = $placementId;
        } else {
            $sql .= " ORDER BY
                CASE WHEN pm.status = 'berlangsung' THEN 0 ELSE 1 END,
                pm.tanggal_mulai DESC,
                pm.id DESC
                LIMIT 1";
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    /**
     * Mengambil daftar laporan berdasarkan penempatan.
     */
    public function getByPlacement(int $placementId): array
    {
        global $pdo;

        $stmt = $pdo->prepare(
            "SELECT
                lm.*,
                tl.nama_template,
                tl.versi AS template_versi
            FROM laporan_magang lm
            LEFT JOIN template_laporan tl
                ON tl.id = lm.template_id
            WHERE lm.penempatan_id = :penempatan_id
            ORDER BY
                CASE WHEN lm.jenis_laporan = 'laporan_mingguan'
                     THEN 0 ELSE 1 END,
                lm.minggu_ke ASC NULLS LAST,
                lm.id ASC"
        );

        $stmt->execute(['penempatan_id' => $placementId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Mengambil detail laporan sekaligus memastikan kepemilikan melalui user mahasiswa.
     */
    public function getById(int $laporanId, int $userId): ?array
    {
        global $pdo;

        $stmt = $pdo->prepare(
            "SELECT
            lm.*,
            pm.tanggal_mulai,
            pm.tanggal_selesai,
            pm.status AS status_penempatan,

            prof.id AS mahasiswa_id,
            prof.nim,
            prof.program_studi,
            u.name AS nama_mahasiswa,

            f.judul AS posisi_magang,
            f.judul AS unit_bagian,
            m.nama_perusahaan,

            ud.name AS dosen_pembimbing,

            tl.nama_template,
            tl.file_template,
            tl.versi AS template_versi

        FROM laporan_magang lm

        INNER JOIN penempatan_magang pm
            ON pm.id = lm.penempatan_id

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

        LEFT JOIN profil_dosen pd
            ON pd.id = pm.dosen_pembimbing_id

        LEFT JOIN users ud
            ON ud.id = pd.user_id

        LEFT JOIN template_laporan tl
            ON tl.id = lm.template_id

        WHERE lm.id = :laporan_id
          AND prof.user_id = :user_id

        LIMIT 1"
        );

        $stmt->execute([
            'laporan_id' => $laporanId,
            'user_id' => $userId,
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    /**
     * Mengambil template aktif berdasarkan jenis laporan.
     */
    public function getActiveTemplate(string $jenisLaporan): ?array
    {
        global $pdo;

        $stmt = $pdo->prepare(
            "SELECT id, jenis_laporan, nama_template, file_template, versi
             FROM template_laporan
             WHERE jenis_laporan = :jenis_laporan
               AND status_aktif = TRUE
             LIMIT 1"
        );

        $stmt->execute(['jenis_laporan' => $jenisLaporan]);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function canUploadReport(string $status): bool
    {
        return in_array(
            $status,
            [self::DRAFT, self::NEEDS_REVISION, self::REJECTED],
            true
        );
    }

    public function getRequiredWeeklyNumbers(array $placement): array
    {
        $tanggalMulai = (string) ($placement['tanggal_mulai'] ?? '');
        $tanggalSelesai = (string) ($placement['tanggal_selesai'] ?? '');
        if ($tanggalMulai === '' || $tanggalSelesai === '') {
            return [];
        }

        $start = new DateTimeImmutable($tanggalMulai);
        $placementEnd = new DateTimeImmutable($tanggalSelesai);
        if ($start > $placementEnd) {
            return [];
        }

        $weekNumbers = [];
        $weekNumber = 1;
        while ($start <= $placementEnd) {
            $end = $weekNumber === 1
                ? $start->modify('sunday this week')
                : $start->modify('+6 days');
            if ($end > $placementEnd) {
                $end = $placementEnd;
            }

            $weekNumbers[] = $weekNumber++;
            $start = $end->modify('+1 day');
        }

        return $weekNumbers;
    }

    public function getCreationOptions(array $placement, array $reports, array $logbookWeeks): array
    {
        $placementId = (int) ($placement['id'] ?? 0);
        $requiredWeeks = $this->getRequiredWeeklyNumbers($placement);
        $requiredWeekSet = array_fill_keys($requiredWeeks, true);
        $weeklyReports = [];
        $finalReport = null;
        $actionableReports = [];

        foreach ($reports as $report) {
            if (
                isset($report['penempatan_id'])
                && (int) $report['penempatan_id'] !== $placementId
            ) {
                continue;
            }

            $status = (string) ($report['status'] ?? '');
            if ($this->canUploadReport($status)) {
                $actionableReports[] = $report;
            }

            if (($report['jenis_laporan'] ?? '') === self::WEEKLY) {
                $weekNumber = (int) ($report['minggu_ke'] ?? 0);
                if (isset($requiredWeekSet[$weekNumber])) {
                    $weeklyReports[$weekNumber] = $report;
                }
            } elseif (($report['jenis_laporan'] ?? '') === self::FINAL) {
                $finalReport = $report;
            }
        }

        $missingWeeks = [];
        $unverifiedWeeks = [];
        $verifiedCount = 0;
        foreach ($requiredWeeks as $weekNumber) {
            if (!isset($weeklyReports[$weekNumber])) {
                $missingWeeks[] = $weekNumber;
                continue;
            }

            if (($weeklyReports[$weekNumber]['status'] ?? '') === self::VERIFIED) {
                $verifiedCount++;
            } else {
                $unverifiedWeeks[] = $weekNumber;
            }
        }

        $weeklyComplete = $requiredWeeks !== []
            && $missingWeeks === []
            && $unverifiedWeeks === [];

        $availableWeekNumbers = [];
        foreach ($logbookWeeks as $week) {
            $weekNumber = (int) ($week['minggu_ke'] ?? 0);
            if (
                !isset($requiredWeekSet[$weekNumber])
                || isset($weeklyReports[$weekNumber])
                || (int) ($week['hari_terisi'] ?? 0) < 5
            ) {
                continue;
            }

            $availableWeekNumbers[] = $weekNumber;
        }
        $availableWeekNumbers = array_values(array_unique($availableWeekNumbers));
        sort($availableWeekNumbers);

        $finalAvailable = $finalReport === null && $weeklyComplete;
        $availableTypes = [];
        if ($availableWeekNumbers !== []) {
            $availableTypes[] = self::WEEKLY;
        }
        if ($finalAvailable) {
            $availableTypes[] = self::FINAL;
        }

        return [
            'required_week_numbers' => $requiredWeeks,
            'weekly_reports_by_week' => $weeklyReports,
            'weekly_created_count' => count($weeklyReports),
            'weekly_verified_count' => $verifiedCount,
            'weekly_missing_numbers' => $missingWeeks,
            'weekly_unverified_numbers' => $unverifiedWeeks,
            'weekly_complete' => $weeklyComplete,
            'available_week_numbers' => $availableWeekNumbers,
            'final_report' => $finalReport,
            'final_available' => $finalAvailable,
            'available_types' => $availableTypes,
            'actionable_reports' => $actionableReports,
        ];
    }

    /**
     * Membuat record laporan baru.
     * File fisik dan histori versi pertama dibuat oleh layer upload/controller.
     */
    public function createDraft(
        int $placementId,
        string $jenisLaporan,
        ?int $mingguKe,
        string $judul,
        ?int $templateId = null
    ): int {
        global $pdo;

        $this->assertValidType($jenisLaporan, $mingguKe);

        $judul = trim($judul);
        if ($judul === '') {
            throw new InvalidArgumentException('Judul laporan wajib diisi.');
        }

        if (mb_strlen($judul) > 200) {
            throw new InvalidArgumentException('Judul laporan maksimal 200 karakter.');
        }

        $this->assertCanCreateDraft($placementId, $jenisLaporan, $mingguKe);

        $stmt = $pdo->prepare(
            "INSERT INTO laporan_magang (
                penempatan_id,
                template_id,
                jenis_laporan,
                minggu_ke,
                judul,
                status
            ) VALUES (
                :penempatan_id,
                :template_id,
                :jenis_laporan,
                :minggu_ke,
                :judul,
                'draft'
            )
            RETURNING id"
        );

        try {
            $stmt->execute([
                'penempatan_id' => $placementId,
                'template_id' => $templateId,
                'jenis_laporan' => $jenisLaporan,
                'minggu_ke' => $mingguKe,
                'judul' => $judul,
            ]);
        } catch (PDOException $e) {
            $sqlState = (string) ($e->errorInfo[0] ?? $e->getCode());
            $errorMessage = (string) ($e->errorInfo[2] ?? '');
            if ($sqlState === '23505' && str_contains($errorMessage, 'uq_laporan_mingguan')) {
                throw new RuntimeException(
                    'Laporan untuk minggu ini sudah dibuat. Gunakan halaman detail laporan untuk mengunggah revisi.',
                    0,
                    $e
                );
            }
            if ($sqlState === '23505' && str_contains($errorMessage, 'uq_laporan_akhir')) {
                throw new RuntimeException('Laporan akhir untuk penempatan ini sudah dibuat.', 0, $e);
            }

            throw $e;
        }

        return (int) $stmt->fetchColumn();
    }

    private function assertCanCreateDraft(int $placementId, string $jenisLaporan, ?int $mingguKe): void
    {
        global $pdo;

        $placementStmt = $pdo->prepare(
            'SELECT id, tanggal_mulai, tanggal_selesai
             FROM penempatan_magang
             WHERE id = :placement_id
             LIMIT 1'
        );
        $placementStmt->execute(['placement_id' => $placementId]);
        $placement = $placementStmt->fetch(PDO::FETCH_ASSOC);
        if (!$placement) {
            throw new RuntimeException('Penempatan magang tidak ditemukan.');
        }

        $reports = $this->getByPlacement($placementId);
        $options = $this->getCreationOptions($placement, $reports, []);

        if ($jenisLaporan === self::WEEKLY) {
            if (!in_array($mingguKe, $options['required_week_numbers'], true)) {
                throw new RuntimeException('Minggu laporan tidak termasuk jadwal penempatan ini.');
            }

            if (isset($options['weekly_reports_by_week'][$mingguKe])) {
                throw new RuntimeException(
                    'Laporan Minggu ke-' . $mingguKe
                        . ' sudah dibuat. Gunakan halaman detail laporan untuk mengunggah revisi.'
                );
            }

            $logbookStmt = $pdo->prepare(
                'SELECT 1
                 FROM logbook_mingguan lm
                 WHERE lm.penempatan_id = :placement_id
                   AND lm.minggu_ke = :minggu_ke
                   AND (
                    SELECT COUNT(*)
                    FROM logbook_harian lh
                    WHERE lh.logbook_id = lm.id
                    AND lh.tanggal BETWEEN lm.tanggal_mulai AND lm.tanggal_selesai
                    ) >= 5
                 LIMIT 1'
            );
            $logbookStmt->execute([
                'placement_id' => $placementId,
                'minggu_ke' => $mingguKe,
            ]);
            if ($logbookStmt->fetchColumn() === false) {
                throw new RuntimeException(
                    'Logbook Minggu ke-' . $mingguKe . ' belum tersedia atau belum memiliki kegiatan.'
                );
            }

            return;
        }

        if ($options['final_report'] !== null) {
            throw new RuntimeException('Laporan akhir untuk penempatan ini sudah dibuat.');
        }

        if (!$options['weekly_complete']) {
            $incomplete = [];
            if ($options['weekly_missing_numbers'] !== []) {
                $incomplete[] = 'laporan Minggu ke-'
                    . implode(', Minggu ke-', $options['weekly_missing_numbers'])
                    . ' belum dibuat';
            }
            if ($options['weekly_unverified_numbers'] !== []) {
                $incomplete[] = 'laporan Minggu ke-'
                    . implode(', Minggu ke-', $options['weekly_unverified_numbers'])
                    . ' belum terverifikasi';
            }

            throw new RuntimeException(
                'Laporan akhir belum dapat dibuat karena '
                    . ($incomplete !== [] ? implode(' dan ', $incomplete) : 'seluruh laporan mingguan belum selesai')
                    . '.'
            );
        }
    }

    /**
     * Menyimpan file terbaru pada laporan dan memperbarui metadata pengajuan.
     */
    public function submit(
        int $laporanId,
        int $userId,
        string $filePath,
        int $version = 1,
        ?string $statusKetepatanWaktu = null
    ): bool {
        global $pdo;

        if ($version < 1) {
            throw new InvalidArgumentException('Versi laporan tidak valid.');
        }

        $allowedTiming = [null, 'tepat_waktu', 'terlambat'];
        if (!in_array($statusKetepatanWaktu, $allowedTiming, true)) {
            throw new InvalidArgumentException('Status ketepatan waktu tidak valid.');
        }

        $stmt = $pdo->prepare(
            "UPDATE laporan_magang lm
             SET file_path = :file_path,
                 versi_terkini = :versi,
                 tanggal_unggah = CURRENT_TIMESTAMP,
                 status_ketepatan_waktu = :status_ketepatan_waktu,
                 status = 'diajukan',
                 diajukan_pada = CURRENT_TIMESTAMP,
                 updated_at = CURRENT_TIMESTAMP
             WHERE lm.id = :laporan_id
               AND EXISTS (
                   SELECT 1
                   FROM penempatan_magang pm
                   INNER JOIN pendaftaran_magang p
                       ON p.id = pm.pendaftaran_id
                   INNER JOIN profil_mahasiswa prof
                       ON prof.id = p.mahasiswa_id
                   WHERE pm.id = lm.penempatan_id
                     AND prof.user_id = :user_id
               )"
        );

        $stmt->execute([
            'file_path' => $filePath,
            'versi' => $version,
            'status_ketepatan_waktu' => $statusKetepatanWaktu,
            'laporan_id' => $laporanId,
            'user_id' => $userId,
        ]);

        return $stmt->rowCount() === 1;
    }

    public function assertValidType(string $jenisLaporan, ?int $mingguKe): void
    {
        if ($jenisLaporan === self::WEEKLY) {
            if ($mingguKe === null || $mingguKe < 1) {
                throw new InvalidArgumentException('Minggu laporan mingguan harus lebih dari 0.');
            }
            return;
        }

        if ($jenisLaporan === self::FINAL) {
            if ($mingguKe !== null) {
                throw new InvalidArgumentException('Laporan akhir tidak memiliki minggu ke.');
            }
            return;
        }

        throw new InvalidArgumentException('Jenis laporan tidak valid.');
    }


    public function getQueueForKoordinator(): array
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
            pemeriksaan.status AS status_pemeriksaan,
            pemeriksaan.catatan,
            pemeriksaan.tanggal_pemeriksaan

        FROM laporan_magang lm

        INNER JOIN penempatan_magang pm
            ON pm.id = lm.penempatan_id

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
              AND pl.tahap_pemeriksaan = 'koordinator'
            ORDER BY pl.id DESC
            LIMIT 1
        ) pemeriksaan ON TRUE

        WHERE lm.status = 'diperiksa_dosen'

        ORDER BY
            lm.diajukan_pada ASC NULLS LAST,
            lm.id ASC"
        );

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    /**
     * Mengambil detail laporan untuk pemeriksaan Koordinator Magang.
     * Hanya laporan yang sudah diperiksa dosen.
     */
    public function getDetailForKoordinator(int $laporanId): ?array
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
            pm.tanggal_mulai,
            pm.tanggal_selesai,

            prof.id AS mahasiswa_id,
            prof.nim,
            prof.program_studi,
            u.name AS mahasiswa_nama,

            f.judul AS judul_formasi,
            m.nama_perusahaan,

            pemeriksaan.id AS pemeriksaan_id,
            pemeriksaan.pemeriksa_id,
            pemeriksaan.status AS status_pemeriksaan,
            pemeriksaan.catatan,
            pemeriksaan.tanggal_pemeriksaan

        FROM laporan_magang lm

        INNER JOIN penempatan_magang pm
            ON pm.id = lm.penempatan_id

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
              AND pl.tahap_pemeriksaan = 'koordinator'
            ORDER BY pl.id DESC
            LIMIT 1
        ) pemeriksaan ON TRUE

        WHERE lm.id = :laporan_id
          AND lm.status = 'diperiksa_dosen'

        LIMIT 1"
        );

        $stmt->execute([
            'laporan_id' => $laporanId,
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    /**
     * Memperbarui status laporan setelah keputusan Koordinator Magang.
     */
    public function updateStatusByKoordinator(
        int $laporanId,
        string $status
    ): bool {
        global $pdo;

        $allowedStatuses = [
            self::VERIFIED,
            self::NEEDS_REVISION,
            self::REJECTED,
        ];

        if (!in_array($status, $allowedStatuses, true)) {
            throw new InvalidArgumentException('Status laporan tidak valid.');
        }

        $stmt = $pdo->prepare(
            "UPDATE laporan_magang
         SET status = :status,
             updated_at = CURRENT_TIMESTAMP
         WHERE id = :laporan_id
           AND status = 'diperiksa_dosen'"
        );

        $stmt->execute([
            'status' => $status,
            'laporan_id' => $laporanId,
        ]);

        return $stmt->rowCount() === 1;
    }
}
