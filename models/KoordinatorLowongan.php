
<?php


require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/FormasiDokumen.php';

final class KoordinatorLowongan
{
    private PDO $db;

    private const STATUSES = [
        'draft',
        'dibuka',
        'ditutup',
        'selesai',
        'dibatalkan',
    ];

    private const WORK_SYSTEMS = [
        'onsite',
        'hybrid',
        'remote',
    ];

    public function __construct()
    {
        global $pdo;

        if (!$pdo instanceof PDO) {
            throw new RuntimeException('Koneksi database tidak tersedia.');
        }

        $this->db = $pdo;
    }

    /**
     * Mengambil seluruh lowongan beserta informasi mitra.
     */
    public function getAll(): array
    {
        $sql = "
            SELECT
                f.id,
                f.mitra_id,
                f.judul,
                f.deskripsi,
                f.bidang,
                f.jumlah_kuota,
                f.jumlah_diterima,
                f.persyaratan,
                f.lokasi_magang,
                f.sistem_kerja,
                f.tanggal_mulai,
                f.tanggal_selesai,
                f.tahun_akademik,
                f.status,
                f.dibuat_oleh,
                f.created_at,
                f.updated_at,
                m.nama_perusahaan,
                m.kode_perusahaan,
                m.is_active AS mitra_is_active
            FROM formasi_magang f
            INNER JOIN mitra m ON m.id = f.mitra_id
            ORDER BY f.created_at DESC, f.id DESC
        ";

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
 * Mengambil lowongan dengan pencarian, filter, dan pagination.
 */
public function getPaginated(
    array $filters = [],
    int $page = 1,
    int $perPage = 10
): array {
    $allowedPerPage = [10, 25, 50];

    if (!in_array($perPage, $allowedPerPage, true)) {
        $perPage = 10;
    }

    $page = max(1, $page);

    $where = [];
    $params = [];

    $keyword = trim((string) ($filters['q'] ?? ''));

    if ($keyword !== '') {
        $where[] = "(
            f.judul ILIKE :keyword_judul
            OR m.nama_perusahaan ILIKE :keyword_mitra
            OR COALESCE(f.bidang, '') ILIKE :keyword_bidang
        )";

        $searchValue = '%' . $keyword . '%';

        $params[':keyword_judul'] = $searchValue;
        $params[':keyword_mitra'] = $searchValue;
        $params[':keyword_bidang'] = $searchValue;
    }

    $status = (string) ($filters['status'] ?? '');

    if (in_array($status, self::STATUSES, true)) {
        $where[] = 'f.status = :status';
        $params[':status'] = $status;
    }

    $tahunAkademik = trim(
        (string) ($filters['tahun_akademik'] ?? '')
    );

    if ($tahunAkademik !== '') {
        $where[] = 'f.tahun_akademik = :tahun_akademik';
        $params[':tahun_akademik'] = $tahunAkademik;
    }

    $whereSql = $where
        ? 'WHERE ' . implode(' AND ', $where)
        : '';

    $baseFrom = "
        FROM formasi_magang f
        INNER JOIN mitra m ON m.id = f.mitra_id
        {$whereSql}
    ";

    // Hitung seluruh hasil setelah filter diterapkan.
    $countStmt = $this->db->prepare("
        SELECT COUNT(*)
        {$baseFrom}
    ");

    $countStmt->execute($params);

    $total = (int) $countStmt->fetchColumn();

    $totalPages = max(1, (int) ceil($total / $perPage));

    // Pastikan halaman tidak melebihi halaman terakhir.
    $page = min($page, $totalPages);

    $offset = ($page - 1) * $perPage;

    $sql = "
        SELECT
            f.id,
            f.mitra_id,
            f.judul,
            f.deskripsi,
            f.bidang,
            f.jumlah_kuota,
            f.jumlah_diterima,
            f.persyaratan,
            f.lokasi_magang,
            f.sistem_kerja,
            f.tanggal_mulai,
            f.tanggal_selesai,
            f.tahun_akademik,
            f.status,
            f.dibuat_oleh,
            f.created_at,
            f.updated_at,
            m.nama_perusahaan,
            m.kode_perusahaan,
            m.is_active AS mitra_is_active
        {$baseFrom}
        ORDER BY f.created_at DESC, f.id DESC
        LIMIT :limit OFFSET :offset
    ";

    $stmt = $this->db->prepare($sql);

    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value, PDO::PARAM_STR);
    }

    $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

    $stmt->execute();

    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

    return [
        'items' => $items,
        'total' => $total,
        'page' => $page,
        'per_page' => $perPage,
        'total_pages' => $totalPages,
        'from' => $total > 0 ? $offset + 1 : 0,
        'to' => $total > 0 ? $offset + count($items) : 0,
    ];
}

/**
 * Statistik seluruh lowongan, tidak terpengaruh filter dan pagination.
 */
public function getStatistics(): array
{
    $stmt = $this->db->query("
        SELECT
            COUNT(*) AS total,
            COUNT(*) FILTER (WHERE status = 'dibuka') AS dibuka,
            COUNT(*) FILTER (WHERE status = 'draft') AS draft,
            COUNT(*) FILTER (WHERE status = 'selesai') AS selesai
        FROM formasi_magang
    ");

    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    return [
        'total' => (int) ($result['total'] ?? 0),
        'dibuka' => (int) ($result['dibuka'] ?? 0),
        'draft' => (int) ($result['draft'] ?? 0),
        'selesai' => (int) ($result['selesai'] ?? 0),
    ];
}

/**
 * Mengambil pilihan tahun akademik untuk dropdown filter.
 */
public function getAcademicYearOptions(): array
{
    $stmt = $this->db->query("
        SELECT DISTINCT tahun_akademik
        FROM formasi_magang
        WHERE tahun_akademik IS NOT NULL
          AND BTRIM(tahun_akademik::TEXT) <> ''
        ORDER BY tahun_akademik DESC
    ");

    return $stmt->fetchAll(PDO::FETCH_COLUMN);
}

    /**
     * Dropdown hanya mengambil mitra aktif.
     */
    public function getActiveMitraOptions(): array
    {
        $sql = "
            SELECT
                id,
                nama_perusahaan,
                kode_perusahaan
            FROM mitra
            WHERE is_active = TRUE
            ORDER BY nama_perusahaan ASC
        ";

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Mengambil detail satu lowongan.
     */
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare("
            SELECT
                f.*,
                m.nama_perusahaan,
                m.kode_perusahaan,
                m.is_active AS mitra_is_active
            FROM formasi_magang f
            INNER JOIN mitra m ON m.id = f.mitra_id
            WHERE f.id = :id
            LIMIT 1
        ");

        $stmt->execute([':id' => $id]);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ?: null;
    }

    /**
     * Membuat lowongan baru.
     */
    public function create(array $data, int $userId): int
    {
        global $pdo;
        (new FormasiDokumen())->validateInput($data);
        $sql = "
            INSERT INTO formasi_magang (
                mitra_id,
                judul,
                deskripsi,
                bidang,
                jumlah_kuota,
                persyaratan,
                lokasi_magang,
                sistem_kerja,
                tanggal_mulai,
                tanggal_selesai,
                tahun_akademik,
                status,
                dibuat_oleh
            )
            SELECT
                m.id,
                :judul,
                :deskripsi,
                :bidang,
                :jumlah_kuota,
                :persyaratan,
                :lokasi_magang,
                :sistem_kerja,
                :tanggal_mulai,
                :tanggal_selesai,
                :tahun_akademik,
                :status,
                :dibuat_oleh
            FROM mitra m
            WHERE m.id = :mitra_id
              AND m.is_active = TRUE
            RETURNING id
        ";

        $pdo->beginTransaction();
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':judul' => $data['judul'],
                ':deskripsi' => $data['deskripsi'],
                ':bidang' => $this->nullable($data['bidang']),
                ':jumlah_kuota' => $data['jumlah_kuota'],
                ':persyaratan' => $this->nullable($data['persyaratan']),
                ':lokasi_magang' => $this->nullable($data['lokasi_magang']),
                ':sistem_kerja' => $data['sistem_kerja'],
                ':tanggal_mulai' => $data['tanggal_mulai'],
                ':tanggal_selesai' => $data['tanggal_selesai'],
                ':tahun_akademik' => $data['tahun_akademik'],
                ':status' => $data['status'],
                ':dibuat_oleh' => $userId,
                ':mitra_id' => $data['mitra_id'],
            ]);

            $id = $stmt->fetchColumn();
            if ($id === false) {
                throw new RuntimeException(
                    'Mitra tidak ditemukan atau sudah dinonaktifkan.'
                );
            }
            (new FormasiDokumen())->synchronize((int) $id, $data);
            $pdo->commit();
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }

        return (int) $id;
    }

    /**
     * Memperbarui informasi lowongan.
     * Jumlah diterima tidak diubah melalui form koordinator.
     */

    public function update(int $id, array $data): bool
    {
        global $pdo;
        (new FormasiDokumen())->validateInput($data);
        $sql = "
        UPDATE formasi_magang f
        SET
            mitra_id = m.id,
            judul = :judul,
            deskripsi = :deskripsi,
            bidang = :bidang,
            jumlah_kuota = :jumlah_kuota,
            persyaratan = :persyaratan,
            lokasi_magang = :lokasi_magang,
            sistem_kerja = :sistem_kerja,
            tanggal_mulai = :tanggal_mulai,
            tanggal_selesai = :tanggal_selesai,
            tahun_akademik = :tahun_akademik,
            status = :status,
            updated_at = CURRENT_TIMESTAMP
        FROM mitra m
        WHERE f.id = :id
          AND m.id = :mitra_id
          AND m.is_active = TRUE
          AND :jumlah_kuota_check >= f.jumlah_diterima
    ";

        $pdo->beginTransaction();
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':judul' => $data['judul'],
                ':deskripsi' => $data['deskripsi'],
                ':bidang' => $this->nullable($data['bidang']),
                ':jumlah_kuota' => $data['jumlah_kuota'],
                ':jumlah_kuota_check' => $data['jumlah_kuota'],
                ':persyaratan' => $this->nullable($data['persyaratan']),
                ':lokasi_magang' => $this->nullable($data['lokasi_magang']),
                ':sistem_kerja' => $data['sistem_kerja'],
                ':tanggal_mulai' => $data['tanggal_mulai'],
                ':tanggal_selesai' => $data['tanggal_selesai'],
                ':tahun_akademik' => $data['tahun_akademik'],
                ':status' => $data['status'],
                ':id' => $id,
                ':mitra_id' => $data['mitra_id'],
            ]);
            if ($stmt->rowCount() !== 1) {
                throw new RuntimeException(
                    'Lowongan tidak diperbarui. Periksa kembali mitra dan kuota.'
                );
            }
            (new FormasiDokumen())->synchronize($id, $data);
            $pdo->commit();
            return true;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    /**
     * Mengubah status lowongan.
     */
    public function updateStatus(int $id, string $status): bool
    {
        if (!in_array($status, self::STATUSES, true)) {
            throw new InvalidArgumentException('Status lowongan tidak valid.');
        }

        $stmt = $this->db->prepare("
            UPDATE formasi_magang
            SET
                status = :status,
                updated_at = CURRENT_TIMESTAMP
            WHERE id = :id
        ");

        $stmt->execute([
            ':status' => $status,
            ':id' => $id,
        ]);

        return $stmt->rowCount() > 0;
    }

    private function nullable(string $value): ?string
    {
        return $value !== '' ? $value : null;
    }
}
