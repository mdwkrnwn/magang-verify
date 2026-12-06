<?php

require_once __DIR__ . '/config/database.php';

function reportError(string $stage, Throwable $e): void
{
    echo "\nGAGAL PADA: {$stage}\n";
    echo "Code: {$e->getCode()}\n";
    echo "Message: {$e->getMessage()}\n";

    if ($e instanceof PDOException) {
        print_r($e->errorInfo);
    }
}

function newConnection(): PDO
{
    global $dsn, $username, $password;

    return new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
        PDO::ATTR_PERSISTENT => false,
    ]);
}

// TEST A: FOR UPDATE tanpa transaksi eksplisit.
echo "\n========== TEST A ==========\n";

try {
    $db = newConnection();

    $stmt = $db->query("
        SELECT id
        FROM public.mitra
        WHERE id = 400
        FOR UPDATE
    ");

    print_r($stmt->fetch());
    echo "TEST A BERHASIL\n";

} catch (Throwable $e) {
    reportError('TEST A', $e);
}

// TEST B: FOR UPDATE dalam transaksi eksplisit.
echo "\n========== TEST B ==========\n";

try {
    $db = newConnection();

    $db->beginTransaction();

    echo "Transaksi aktif: ";
    var_dump($db->inTransaction());

    echo "SELECT 1 dalam transaksi: ";
    var_dump($db->query('SELECT 1')->fetchColumn());

    echo "Status transaksi setelah SELECT 1: ";
    var_dump($db->inTransaction());

    $stmt = $db->query("
        SELECT id
        FROM public.mitra
        WHERE id = 400
        FOR UPDATE
    ");

    print_r($stmt->fetch());

    echo "TEST B BERHASIL\n";

    $db->rollBack();

} catch (Throwable $e) {
    reportError('TEST B', $e);

    if (isset($db) && $db->inTransaction()) {
        $db->rollBack();
    }
}

echo "\nSELESAI\n";
