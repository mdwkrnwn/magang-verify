<?php

require_once __DIR__ . '/config/database.php';

try {
    $db = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_PERSISTENT => false,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    echo "[1] Koneksi berhasil\n";

    echo "[2] Memulai transaksi\n";
    $db->beginTransaction();

    echo "[3] Menjalankan SELECT pg_backend_pid()\n";
    $stmt = $db->query('SELECT pg_backend_pid()');
    $pid = $stmt->fetchColumn();
    $stmt->closeCursor();

    echo "Backend PID: {$pid}\n";

    echo "[4] Menjalankan SELECT 1\n";
    $stmt = $db->query('SELECT 1');
    $value = $stmt->fetchColumn();
    $stmt->closeCursor();

    echo "Hasil SELECT 1: {$value}\n";

    echo "[5] Menjalankan SELECT FOR UPDATE\n";
    $stmt = $db->query("
        SELECT id
        FROM public.mitra
        WHERE id = 400
        FOR UPDATE
    ");

    print_r($stmt->fetch());
    $stmt->closeCursor();

    echo "[6] Rollback\n";
    $db->rollBack();

    echo "SEMUA BERHASIL\n";

} catch (Throwable $e) {
    echo "\nPENGUJIAN GAGAL\n";
    echo "Tahap terakhir: " . ($stage ?? 'Tidak diketahui') . "\n";
    echo "Lokasi: {$e->getFile()}:{$e->getLine()}\n";
    echo "Code: {$e->getCode()}\n";
    echo "Pesan: {$e->getMessage()}\n";

    if ($e instanceof PDOException) {
        print_r($e->errorInfo);
    }

    if (isset($db) && $db->inTransaction()) {
        $db->rollBack();
        echo "Transaksi di-rollback.\n";
    }
}
