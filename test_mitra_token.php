
<?php

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/GenerateLoginMitra.php';

// Ganti dengan ID Mitra yang sudah ada.
$mitraId = 400;

// Pastikan ID 131 adalah Tendik aktif.
$createdBy = 131;

try {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $generator = new GenerateLoginMitra();

    echo "Menguji pembuatan token...\n";
    echo "Mitra ID: {$mitraId}\n";

    $token = $generator->generateToken($mitraId, $createdBy);

    echo "BERHASIL!\n";
    echo "Token: {$token}\n";

} catch (Throwable $e) {
    echo "GAGAL!\n";
    echo "Tipe: " . get_class($e) . "\n";
    echo "Code: " . $e->getCode() . "\n";
    echo "Pesan: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . "\n";
    echo "Baris: " . $e->getLine() . "\n";

    if ($e instanceof PDOException && isset($e->errorInfo)) {
        print_r($e->errorInfo);
    }
}
