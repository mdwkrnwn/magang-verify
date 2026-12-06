<?php

declare(strict_types=1);

/**
 * Shared helper untuk seluruh seeder VerifyMagang.
 */

require_once __DIR__ . '/../../../../config/database.php';

if (!isset($pdo) || !$pdo instanceof PDO) {
    throw new RuntimeException(
        'Koneksi PDO tidak tersedia dari config/database.php.'
    );
}

/**
 * Mengambil koneksi database.
 */
function seedDb(): PDO
{
    global $pdo;
    return $pdo;
}

/**
 * Mengambil daftar kolom tabel.
 */
function seedColumns(string $table): array
{
    static $cache = [];

    if (!preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $table)) {
        throw new InvalidArgumentException('Nama tabel tidak valid.');
    }

    if (!isset($cache[$table])) {
        $stmt = seedDb()->prepare(
            'SELECT column_name
             FROM information_schema.columns
             WHERE table_schema = :schema
               AND table_name = :table'
        );

        $stmt->execute([
            'schema' => 'public',
            'table' => $table,
        ]);

        $cache[$table] = array_fill_keys(
            $stmt->fetchAll(PDO::FETCH_COLUMN),
            true
        );
    }

    return $cache[$table];
}

/**
 * Memasukkan data ke tabel yang memiliki kolom id.
 */
function seedInsert(string $table, array $data): int
{
    if (!preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $table)) {
        throw new InvalidArgumentException('Nama tabel tidak valid.');
    }

    if ($data === []) {
        throw new InvalidArgumentException('Data insert tidak boleh kosong.');
    }

    $availableColumns = seedColumns($table);

    foreach (array_keys($data) as $column) {
        if (
            !preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $column) ||
            !isset($availableColumns[$column])
        ) {
            throw new InvalidArgumentException(
                "Kolom {$column} tidak ditemukan pada tabel {$table}."
            );
        }
    }

    $columns = array_keys($data);

    $placeholders = array_map(
        static fn(string $column): string => ':' . $column,
        $columns
    );

    $sql = sprintf(
        'INSERT INTO public.%s (%s)
         VALUES (%s)
         RETURNING id',
        $table,
        implode(', ', $columns),
        implode(', ', $placeholders)
    );

    $stmt = seedDb()->prepare($sql);

    foreach ($data as $column => $value) {
        $type = match (true) {
            is_bool($value) => PDO::PARAM_BOOL,
            is_int($value) => PDO::PARAM_INT,
            $value === null => PDO::PARAM_NULL,
            default => PDO::PARAM_STR,
        };

        $stmt->bindValue(':' . $column, $value, $type);
    }

    $stmt->execute();

    return (int) $stmt->fetchColumn();
}

/**
 * Mencari ID user berdasarkan login_id.
 */
function seedUserId(string $loginId): int
{
    $stmt = seedDb()->prepare(
        'SELECT id
         FROM public.users
         WHERE login_id = :login_id
         LIMIT 1'
    );

    $stmt->execute(['login_id' => $loginId]);

    $id = $stmt->fetchColumn();

    if ($id === false) {
        throw new RuntimeException(
            "User {$loginId} belum ditemukan."
        );
    }

    return (int) $id;
}

/**
 * Mencari ID profil mahasiswa berdasarkan NIM.
 */
function seedMahasiswaId(string $nim): int
{
    $stmt = seedDb()->prepare(
        'SELECT id
         FROM public.profil_mahasiswa
         WHERE nim = :nim
         LIMIT 1'
    );

    $stmt->execute(['nim' => $nim]);

    $id = $stmt->fetchColumn();

    if ($id === false) {
        throw new RuntimeException(
            "Mahasiswa dengan NIM {$nim} belum ditemukan."
        );
    }

    return (int) $id;
}

/**
 * Membuat slug.
 */
function seedSlug(string $value): string
{
    $value = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $value) ?: $value;
    $value = strtolower($value);
    $value = preg_replace('/[^a-z0-9]+/', '-', $value) ?? '';

    return trim($value, '-') ?: 'seed-data';
}

/**
 * Memeriksa keberadaan data.
 */
function seedExists(string $sql, array $params = []): bool
{
    $stmt = seedDb()->prepare($sql);
    $stmt->execute($params);

    return $stmt->fetchColumn() !== false;
}

/**
 * Menampilkan log proses seeder.
 */
function seedLog(string $message): void
{
    echo '[SEED] ' . $message . PHP_EOL;
}
