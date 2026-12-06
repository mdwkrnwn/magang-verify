<?php

    declare(strict_types=1);

    /**
     * Seeder Mitra VerifyMagang dari SIMMAGANG POLINEMA.csv
     *
     * Cara menjalankan dari root project:
     * php database/seeders/user/mitra/SeedUsersMitra.php
     *
     * Letakkan CSV di direktori yang sama dengan file seeder ini.
     * Seeder tidak mengubah data Mitra yang sudah ada dan melewati Mitra nonaktif.
     * APP_URL sebaiknya diatur pada environment agar link login lengkap.
     */

    require_once __DIR__ . '/../../../../config/database.php';
    require_once __DIR__ . '/../../../../models/GenerateLoginMitra.php';

    global $pdo;

    if (!$pdo instanceof PDO) {
        throw new RuntimeException('Koneksi database tidak tersedia.');
    }

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $csvPath = __DIR__ . '/SIMMAGANG POLINEMA.csv';
    if (!is_file($csvPath) || !is_readable($csvPath)) {
        throw new RuntimeException(
            "CSV tidak ditemukan atau tidak bisa dibaca: {$csvPath}\n" .
            'Salin SIMMAGANG POLINEMA.csv ke direktori seeder Mitra.'
        );
    }

    // Pastikan pembuat token adalah akun Tendik aktif.
    $createdBy = 131;
    $checkTendik = $pdo->prepare("
        SELECT id
        FROM users
        WHERE id = :id
        AND role = 'tendik'
        AND is_active = TRUE
        LIMIT 1
    ");
    $checkTendik->execute([':id' => $createdBy]);
    if (!$checkTendik->fetchColumn()) {
        throw new RuntimeException(
            "Tendik aktif dengan ID {$createdBy} tidak ditemukan. Periksa ID pembuat token."
        );
    }

    // Memvalidasi MITRA_LINK_ENCRYPTION_KEY saat inisialisasi.
    $tokenGenerator = new GenerateLoginMitra();

    /** Normalisasi untuk mendeteksi nama yang sama tanpa membedakan kapital/spasi. */
    function normalizeMitraName(string $name): string
    {
        $name = trim($name);
        $name = preg_replace('/\s+/u', ' ', $name) ?? $name;
        return function_exists('mb_strtolower')
            ? mb_strtolower($name, 'UTF-8')
            : strtolower($name);
    }

    /** Menganggap nilai kosong dan variasi tanda strip sebagai kategori kosong. */
    function isEmptyMitraCategory(?string $category): bool
    {
        $value = trim((string) $category);
        return $value === '' || $value === '-' || $value === "'-" || $value === "'-'";
    }

    /** Pemetaan kategori CSV ke nilai yang diizinkan oleh CHECK constraint mitra. */
    function mapMitraCategory(?string $source): string
    {
        $category = trim((string) $source);
        $lower = function_exists('mb_strtolower')
            ? mb_strtolower($category, 'UTF-8')
            : strtolower($category);

        if (isEmptyMitraCategory($category)) {
            return 'Lainnya';
        }
        if (str_contains($lower, 'bumn')) return 'BUMN';
        if (str_contains($lower, 'bumd')) return 'BUMD';
        if (str_contains($lower, 'umkm')) return 'UMKM';
        if (str_contains($lower, 'instansi pemerintah') || str_contains($lower, 'pemerintah daerah')) {
            return 'Instansi Pemerintah';
        }
        if (str_contains($lower, 'perguruan tinggi')) return 'Institusi Pendidikan';
        if (str_contains($lower, 'multilateral') || str_contains($lower, 'nirlaba')) return 'Organisasi';
        if (
            str_contains($lower, 'perusahaan nasional') ||
            str_contains($lower, 'perusahaan multinasional') ||
            str_contains($lower, 'startup') ||
            str_contains($lower, 'rintisan') ||
            str_contains($lower, 'teknologi global')
        ) {
            return 'Perusahaan Swasta';
        }

        // Kategori rumah sakit, lembaga riset, dan kebudayaan tidak menyebut
        // kepemilikan secara eksplisit, sehingga dipetakan ke Lainnya.
        return 'Lainnya';
    }

    $handle = fopen($csvPath, 'rb');
    if ($handle === false) {
        throw new RuntimeException('Gagal membuka file CSV.');
    }

    $header = fgetcsv($handle);
    if ($header === false) {
        fclose($handle);
        throw new RuntimeException('CSV kosong.');
    }

    // Hilangkan BOM UTF-8 pada nama kolom jika ada.
    $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $header[0]);
    $nameColumn = array_search('Daftar Mitra', $header, true);
    $categoryColumn = array_search('Kategori', $header, true);
    if ($nameColumn === false || $categoryColumn === false) {
        fclose($handle);
        throw new RuntimeException("Kolom 'Daftar Mitra' dan/atau 'Kategori' tidak ditemukan.");
    }

    // Kumpulkan satu nama per mitra. Jika nama berulang dengan kategori berbeda,
    // kategori pertama yang tidak kosong dan bukan '-' akan dipertahankan.
    $companies = [];
    $duplicates = 0;
    $emptyNames = 0;
    $excludedNoise = 0;
    $sourceRows = 0;

    while (($row = fgetcsv($handle)) !== false) {
        $sourceRows++;
        $name = trim((string) ($row[$nameColumn] ?? ''));
        $sourceCategory = trim((string) ($row[$categoryColumn] ?? ''));

        if ($name === '') {
            $emptyNames++;
            continue;
        }

        // Baris ini merupakan judul/artikel spam, bukan nama mitra.
        $normalized = normalizeMitraName($name);
        if (str_contains($normalized, 'tarik tunai di atm') && str_contains($normalized, 'saldo terpotong')) {
            $excludedNoise++;
            continue;
        }

        if (isset($companies[$normalized])) {
            $duplicates++;
            if (
                isEmptyMitraCategory($companies[$normalized]['kategori_sumber']) &&
                !isEmptyMitraCategory($sourceCategory)
            ) {
                $companies[$normalized]['kategori_sumber'] = $sourceCategory;
            }
            continue;
        }

        $companies[$normalized] = [
            'nama_perusahaan' => $name,
            'kategori_sumber' => $sourceCategory,
        ];
    }
    fclose($handle);

    if (!$companies) {
        throw new RuntimeException('Tidak ada nama mitra valid yang ditemukan dalam CSV.');
    }

    $findExisting = $pdo->prepare("
        SELECT
            id,
            nama_perusahaan,
            kode_perusahaan,
            kategori,
            CASE WHEN is_active = TRUE THEN 1 ELSE 0 END AS is_active_flag
        FROM mitra
        WHERE kode_perusahaan = :kode
           OR LOWER(TRIM(nama_perusahaan)) = LOWER(TRIM(:nama))
        ORDER BY
            CASE
                WHEN LOWER(TRIM(nama_perusahaan)) = LOWER(TRIM(:nama)) THEN 0
                ELSE 1
            END,
            id
        LIMIT 2
    ");

    $insertMitra = $pdo->prepare("
        INSERT INTO mitra (
            nama_perusahaan,
            kode_perusahaan,
            kategori,
            is_active
        ) VALUES (
            :nama,
            :kode,
            :kategori,
            TRUE
        )
        RETURNING id
    ");

    // Link mengarah ke route yang sudah dikonfirmasi: /mitra/akses/{64-hex-token}.
    $appUrl = rtrim((string) (getenv('APP_URL') ?: (defined('BASE_URL') ? BASE_URL : '')), '/');

    // File keluaran berisi token login. Simpan di direktori privat dan jangan commit.
    $outputDir = dirname(__DIR__, 4) . '/storage/private';
    if (!is_dir($outputDir) && !mkdir($outputDir, 0700, true) && !is_dir($outputDir)) {
        throw new RuntimeException("Gagal membuat direktori keluaran: {$outputDir}");
    }
    @chmod($outputDir, 0700);
    $outputPath = $outputDir . '/mitra-login-links-' . date('Ymd-His') . '-' . bin2hex(random_bytes(3)) . '.csv';
    $output = fopen($outputPath, 'xb');
    if ($output === false) {
        throw new RuntimeException('Gagal membuat file keluaran link Mitra.');
    }
    @chmod($outputPath, 0600);
    fputcsv($output, ['id_mitra', 'nama_perusahaan', 'kode_perusahaan', 'kategori_database', 'login_url']);

    $inserted = 0;
    $existing = 0;
    $tokensCreated = 0;
    $tokensReused = 0;
    $inactiveSkipped = 0;
    $errors = 0;

    foreach ($companies as $normalized => $company) {
        $name = $company['nama_perusahaan'];
        $category = mapMitraCategory($company['kategori_sumber']);
        $code = 'CSV-' . strtoupper(substr(hash('sha256', $normalized), 0, 16));

        $stage = 'inisialisasi';

        try {
            $stage = 'mencari mitra';
            $findExisting->execute([
                ':kode' => $code,
                ':nama' => $name,
            ]);

            $existingRows = $findExisting->fetchAll(PDO::FETCH_ASSOC);

            // Jangan menebak jika nama dan kode mengarah ke baris berbeda.
            if (count($existingRows) > 1) {
                throw new RuntimeException(
                    "Pencocokan Mitra ambigu untuk '{$name}'. Nama dan kode mengarah ke lebih dari satu baris. Periksa data Mitra terlebih dahulu."
                );
            }

            $existingRow = $existingRows[0] ?? null;

            if ($existingRow) {
                // Kode yang sama tetapi nama berbeda adalah konflik, bukan Mitra yang sama.
                if (normalizeMitraName((string) $existingRow['nama_perusahaan']) !== $normalized) {
                    throw new RuntimeException(
                        "Kode perusahaan '{$code}' sudah digunakan oleh '{$existingRow['nama_perusahaan']}', bukan '{$name}'. Seeder melewati baris ini agar tidak salah menghubungkan Mitra."
                    );
                }

                $mitraId = (int) $existingRow['id'];
                $existing++;

                // Untuk Mitra yang sudah ada, gunakan nilai aktual dari database.
                $code = (string) $existingRow['kode_perusahaan'];
                $category = (string) $existingRow['kategori'];

                // CASE di query mengubah boolean PostgreSQL menjadi 1 atau 0.
                if ((int) $existingRow['is_active_flag'] !== 1) {
                    $inactiveSkipped++;
                    continue;
                }
            } else {
                $stage = 'memulai transaksi insert mitra';
                $pdo->beginTransaction();

                try {
                    $stage = 'insert mitra';
                    $insertMitra->execute([
                        ':nama' => $name,
                        ':kode' => $code,
                        ':kategori' => $category,
                    ]);

                    $mitraId = (int) $insertMitra->fetchColumn();

                    if ($mitraId <= 0) {
                        throw new RuntimeException('INSERT Mitra tidak mengembalikan ID yang valid.');
                    }

                    $stage = 'commit transaksi mitra';
                    $pdo->commit();

                    $inserted++;
                } catch (Throwable $e) {
                    if ($pdo->inTransaction()) {
                        $pdo->rollBack();
                    }

                    throw $e;
                }
            }

            $stage = 'memeriksa token aktif';
            $token = $tokenGenerator->getExistingToken($mitraId);

            if ($token === null) {
                $stage = 'membuat token';
                $token = $tokenGenerator->generateToken($mitraId, $createdBy);
                $tokensCreated++;
            } else {
                $tokensReused++;
            }

            // Route akses Mitra menggunakan token 64 karakter heksadesimal.
            if (!is_string($token) || !preg_match('/\\A[a-f0-9]{64}\\z/i', $token)) {
                throw new RuntimeException(
                    "Token untuk Mitra ID {$mitraId} tidak valid atau formatnya bukan 64 karakter heksadesimal."
                );
            }

            $stage = 'menulis file CSV keluaran';
            $path = '/mitra/akses/' . $token;
            $loginUrl = $appUrl !== '' ? $appUrl . $path : $path;

            if (fputcsv($output, [
                $mitraId,
                $name,
                $code,
                $category,
                $loginUrl
            ]) === false) {
                throw new RuntimeException('Gagal menulis baris link login ke file CSV.');
            }

        } catch (Throwable $e) {
            $errors++;

            fwrite(
                STDERR,
                "\n[ERROR]\n" .
                "Mitra  : {$name}\n" .
                "Tahap  : {$stage}\n" .
                "Tipe   : " . get_class($e) . "\n" .
                "Code   : " . $e->getCode() . "\n" .
                "File   : " . $e->getFile() . "\n" .
                "Line   : " . $e->getLine() . "\n" .
                "Pesan  : " . $e->getMessage() . "\n\n"
            );

            if ($e instanceof PDOException && isset($e->errorInfo)) {
                fwrite(
                    STDERR,
                    "SQLSTATE: " . ($e->errorInfo[0] ?? '-') . "\n" .
                    "Driver code: " . ($e->errorInfo[1] ?? '-') . "\n" .
                    "Driver message: " . ($e->errorInfo[2] ?? '-') . "\n"
                );
            }
        }
    }

    if (!fclose($output)) {
        fwrite(STDERR, "[WARNING] Gagal menutup file CSV keluaran dengan sempurna.\n");
    }
    @chmod($outputPath, 0600);

    $uniqueCount = count($companies);
    echo "\n==============================================\n";
    echo "SEEDER MITRA DARI CSV SELESAI\n";
    echo "==============================================\n";
    echo "Baris CSV dibaca       : {$sourceRows}\n";
    echo "Nama unik diproses     : {$uniqueCount}\n";
    echo "Duplikat dilewati      : {$duplicates}\n";
    echo "Nama kosong dilewati   : {$emptyNames}\n";
    echo "Baris non-mitra dibuang: {$excludedNoise}\n";
    echo "Mitra baru             : {$inserted}\n";
    echo "Mitra sudah ada        : {$existing}\n";
    echo "Mitra tidak aktif      : {$inactiveSkipped}\n";
    echo "Token baru             : {$tokensCreated}\n";
    echo "Token aktif digunakan  : {$tokensReused}\n";
    echo "Kesalahan              : {$errors}\n";
    echo "File link login        : {$outputPath}\n";
    if ($appUrl === '') {
        echo "CATATAN: APP_URL belum disetel; kolom login_url berisi path relatif.\n";
        echo "Set APP_URL ke alamat aplikasi, lalu jalankan ulang untuk membuat file link lengkap.\n";
    }
    echo "JANGAN bagikan atau commit file link login; isinya adalah token akses Mitra.\n";
    echo "==============================================\n";
