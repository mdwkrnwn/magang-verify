<?php

require_once __DIR__ . '/config/database.php';

function connectFresh(): PDO
{
    global $dsn, $username, $password;

    return new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_PERSISTENT => false,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
}

try {
    $db = connectFresh();
    $observer = connectFresh();

    $db->beginTransaction();

    $pid = $db->query('SELECT pg_backend_pid()')->fetchColumn();

    echo "Backend PID: {$pid}\n";

    echo "\n--- Menjalankan SELECT 1 ---\n";
    var_dump($db->query('SELECT 1')->fetchColumn());

    echo "\n--- Memeriksa status dari koneksi kedua ---\n";

    $stmt = $observer->prepare("
        SELECT
            pid,
            state,
            wait_event_type,
            wait_event,
            backend_xid,
            query
        FROM pg_stat_activity
        WHERE pid = :pid
    ");

    $stmt->execute([':pid' => $pid]);

    print_r($stmt->fetch());

    echo "\n--- Menjalankan SELECT FOR UPDATE ---\n";

    $stmt = $db->query("
        SELECT id
        FROM public.mitra
        WHERE id = 400
        FOR UPDATE
    ");

    print_r($stmt->fetch());

    $db->rollBack();

    echo "\nBERHASIL\n";

} catch (Throwable $e) {
    echo "\nGAGAL\n";
    echo "Code: {$e->getCode()}\n";
    echo "Message: {$e->getMessage()}\n";

    if ($e instanceof PDOException) {
        print_r($e->errorInfo);
    }

    if (isset($db) && $db->inTransaction()) {
        $db->rollBack();
    }
}

