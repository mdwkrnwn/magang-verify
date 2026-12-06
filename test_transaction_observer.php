<?php

require_once __DIR__ . '/config/database.php';

function connectNew(): PDO
{
    global $dsn, $username, $password;

    return new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_PERSISTENT => false,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
}

$db = connectNew();
$observer = connectNew();

try {
    echo "1. Memulai transaksi...\n";
    $db->beginTransaction();

    echo "2. Menjalankan SELECT 1...\n";
    $stmt = $db->query('SELECT 1');
    echo "Hasil: " . $stmt->fetchColumn() . "\n";
    $stmt->closeCursor();

    echo "3. Mengambil backend PID...\n";
    $stmt = $db->query('SELECT pg_backend_pid()');
    $pid = $stmt->fetchColumn();
    $stmt->closeCursor();

    echo "PID: {$pid}\n";

    echo "\n4. Memeriksa status transaksi dari koneksi kedua...\n";

    $stmt = $observer->prepare("
        SELECT
            pid,
            state,
            wait_event_type,
            wait_event,
            backend_xid,
            xact_start,
            query
        FROM pg_stat_activity
        WHERE pid = :pid
    ");

    $stmt->execute([':pid' => $pid]);
    print_r($stmt->fetch());
    $stmt->closeCursor();

    echo "\n5. Menguji FOR UPDATE...\n";

    $stmt = $db->query("
        SELECT id
        FROM public.mitra
        WHERE id = 400
        FOR UPDATE
    ");

    print_r($stmt->fetch());
    $stmt->closeCursor();

    echo "\nBERHASIL\n";

} catch (Throwable $e) {
    echo "\nGAGAL\n";
    echo "Lokasi: {$e->getFile()}:{$e->getLine()}\n";
    echo "Code: {$e->getCode()}\n";
    echo "Pesan: {$e->getMessage()}\n";

    if ($e instanceof PDOException) {
        print_r($e->errorInfo);
    }

} finally {
    if ($db->inTransaction()) {
        $db->rollBack();
        echo "\nTransaksi di-rollback.\n";
    }
}
