<?php

require_once __DIR__ . '/config/database.php';

function test(PDO $pdo, string $name, bool $withSelectOne): void
{
    echo "\n=== {$name} ===\n";

    try {
        $pdo->beginTransaction();

        if ($withSelectOne) {
            echo "Menjalankan SELECT 1...\n";
            var_dump($pdo->query('SELECT 1')->fetchColumn());
        }

        echo "Menjalankan SELECT FOR UPDATE...\n";

        $stmt = $pdo->query("
            SELECT id
            FROM public.mitra
            WHERE id = 400
            FOR UPDATE
        ");

        print_r($stmt->fetch());

        $pdo->rollBack();

        echo "BERHASIL\n";

    } catch (Throwable $e) {
        echo "GAGAL\n";
        echo "Code: {$e->getCode()}\n";
        echo "Message: {$e->getMessage()}\n";

        if ($e instanceof PDOException) {
            print_r($e->errorInfo);
        }

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
    }
}

// Koneksi pertama: langsung FOR UPDATE.
$pdo1 = new PDO($dsn, $username, $password, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_PERSISTENT => false,
    PDO::ATTR_EMULATE_PREPARES => false,
]);

test($pdo1, 'TANPA SELECT 1', false);

// Koneksi kedua: SELECT 1 dahulu.
$pdo2 = new PDO($dsn, $username, $password, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_PERSISTENT => false,
    PDO::ATTR_EMULATE_PREPARES => false,
]);

test($pdo2, 'DENGAN SELECT 1', true);
