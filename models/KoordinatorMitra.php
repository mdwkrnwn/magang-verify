<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/database.php';

final class KoordinatorMitra
{
    private PDO $db;

    public function __construct()
    {
        global $pdo;
        if (!$pdo instanceof PDO) {
            throw new RuntimeException('Koneksi database tidak tersedia.');
        }
        $this->db = $pdo;
    }

    public function getAllActive(): array
    {
        $sql = "SELECT id, user_id, nama_perusahaan, kode_perusahaan, kategori,
                       bidang_usaha, deskripsi, email, no_telepon, website,
                       provinsi, kota, alamat, is_active, created_at, updated_at
                FROM mitra
                WHERE is_active = TRUE
                ORDER BY created_at DESC, id DESC";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
 * Mengambil data mitra dengan pencarian, filter, dan pagination.
 */
public function getPaginated(
    array $filters = [],
    int $page = 1,
    int $perPage = 10
): array {
    if (!in_array($perPage, [10, 25, 50], true)) {
        $perPage = 10;
    }

    $page = max(1, $page);

    $where = [];
    $params = [];

    // Pencarian nama, kode, kategori, bidang, email, telepon, dan lokasi.
    $keyword = trim((string) ($filters['q'] ?? ''));

    if ($keyword !== '') {
        $where[] = "(
            nama_perusahaan ILIKE :q_nama
            OR kode_perusahaan ILIKE :q_kode
            OR kategori ILIKE :q_kategori
            OR COALESCE(bidang_usaha, '') ILIKE :q_bidang
            OR COALESCE(email, '') ILIKE :q_email
            OR COALESCE(no_telepon, '') ILIKE :q_telepon
            OR COALESCE(kota, '') ILIKE :q_kota
            OR COALESCE(provinsi, '') ILIKE :q_provinsi
        )";

        $search = '%' . $keyword . '%';

        $params[':q_nama'] = $search;
        $params[':q_kode'] = $search;
        $params[':q_kategori'] = $search;
        $params[':q_bidang'] = $search;
        $params[':q_email'] = $search;
        $params[':q_telepon'] = $search;
        $params[':q_kota'] = $search;
        $params[':q_provinsi'] = $search;
    }

    // Filter kategori.
    $kategori = trim((string) ($filters['kategori'] ?? ''));

    $allowedCategories = [
        'BUMN',
        'BUMD',
        'Perusahaan Swasta',
        'Instansi Pemerintah',
        'Institusi Pendidikan',
        'UMKM',
        'Organisasi',
        'Lainnya',
    ];

    if (in_array($kategori, $allowedCategories, true)) {
        $where[] = 'kategori = :kategori';
        $params[':kategori'] = $kategori;
    }

    // Filter status aktif/nonaktif.
    $status = (string) ($filters['status'] ?? '');

    if ($status === 'aktif') {
        $where[] = 'is_active = TRUE';
    } elseif ($status === 'nonaktif') {
        $where[] = 'is_active = FALSE';
    }

    $whereSql = $where
        ? 'WHERE ' . implode(' AND ', $where)
        : '';

    // Hitung total hasil sesuai filter.
    $countStmt = $this->db->prepare("
        SELECT COUNT(*)
        FROM mitra
        {$whereSql}
    ");

    $countStmt->execute($params);

    $total = (int) $countStmt->fetchColumn();

    $totalPages = max(1, (int) ceil($total / $perPage));

    $page = min($page, $totalPages);
    $offset = ($page - 1) * $perPage;

    // Ambil data untuk halaman aktif.
    $sql = "
        SELECT
            id,
            user_id,
            nama_perusahaan,
            kode_perusahaan,
            kategori,
            bidang_usaha,
            deskripsi,
            email,
            no_telepon,
            website,
            provinsi,
            kota,
            alamat,
            is_active,
            created_at,
            updated_at
        FROM mitra
        {$whereSql}
        ORDER BY created_at DESC, id DESC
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
 * Statistik seluruh mitra, tidak terpengaruh filter.
 */
public function getStatistics(): array
{
    $stmt = $this->db->query("
        SELECT
            COUNT(*) AS total,
            COUNT(*) FILTER (WHERE is_active = TRUE) AS aktif,
            COUNT(*) FILTER (WHERE is_active = FALSE) AS nonaktif
        FROM mitra
    ");

    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    return [
        'total' => (int) ($result['total'] ?? 0),
        'aktif' => (int) ($result['aktif'] ?? 0),
        'nonaktif' => (int) ($result['nonaktif'] ?? 0),
    ];
}

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT id, nama_perusahaan, kode_perusahaan,
                kategori, bidang_usaha, deskripsi, email, no_telepon, website,
                provinsi, kota, alamat, is_active
            FROM mitra WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare("INSERT INTO mitra (
            nama_perusahaan, kode_perusahaan, kategori, bidang_usaha, deskripsi,
            email, no_telepon, website, provinsi, kota, alamat
        ) VALUES (
            :nama_perusahaan, :kode_perusahaan, :kategori, :bidang_usaha,
            :deskripsi, :email, :no_telepon, :website, :provinsi, :kota, :alamat
        ) RETURNING id");
        $stmt->execute($this->mapData($data));
        return (int) $stmt->fetchColumn();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare("UPDATE mitra SET
            nama_perusahaan = :nama_perusahaan,
            kode_perusahaan = :kode_perusahaan,
            kategori = :kategori,
            bidang_usaha = :bidang_usaha,
            deskripsi = :deskripsi,
            email = :email,
            no_telepon = :no_telepon,
            website = :website,
            provinsi = :provinsi,
            kota = :kota,
            alamat = :alamat,
            updated_at = CURRENT_TIMESTAMP
            WHERE id = :id AND is_active = TRUE");
        $params = $this->mapData($data);
        $params[':id'] = $id;
        return $stmt->execute($params);
    }

    public function deactivate(int $id): bool
    {
        $stmt = $this->db->prepare("UPDATE mitra
            SET is_active = FALSE, updated_at = CURRENT_TIMESTAMP
            WHERE id = :id AND is_active = TRUE");
        $stmt->execute([':id' => $id]);
        return $stmt->rowCount() > 0;
    }

    public function activate(int $id): bool
    {
        $stmt = $this->db->prepare("UPDATE mitra
            SET is_active = TRUE, updated_at = CURRENT_TIMESTAMP
            WHERE id = :id AND is_active = FALSE");
        $stmt->execute([':id' => $id]);
        return $stmt->rowCount() > 0;
    }

    private function mapData(array $data): array
    {
        return [
            ':nama_perusahaan' => $data['nama_perusahaan'],
            ':kode_perusahaan' => $data['kode_perusahaan'],
            ':kategori' => $data['kategori'],
            ':bidang_usaha' => $data['bidang_usaha'] !== '' ? $data['bidang_usaha'] : null,
            ':deskripsi' => $data['deskripsi'] !== '' ? $data['deskripsi'] : null,
            ':email' => $data['email'] !== '' ? $data['email'] : null,
            ':no_telepon' => $data['no_telepon'] !== '' ? $data['no_telepon'] : null,
            ':website' => $data['website'] !== '' ? $data['website'] : null,
            ':provinsi' => $data['provinsi'] !== '' ? $data['provinsi'] : null,
            ':kota' => $data['kota'] !== '' ? $data['kota'] : null,
            ':alamat' => $data['alamat'] !== '' ? $data['alamat'] : null,
        ];
    }
}
