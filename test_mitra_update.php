
<?php

require_once __DIR__ . '/config/database.php';

$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

function testQuery(PDO $pdo, string $label, callable $callback): void
{
    echo "\n=== {$label} ===\n";

    try {
        $callback();
        echo "BERHASIL\n";
    } catch (Throwable $e) {
        echo "GAGAL\n";
        echo "Class: " . get_class($e) . "\n";
        echo "Code: " . $e->getCode() . "\n";
        echo "Message: " . $e->getMessage() . "\n";

        if ($e instanceof PDOException) {
            print_r($e->errorInfo);
        }

        throw $e;
    }
}

try {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    $pdo->beginTransaction();

    testQuery($pdo, 'SELECT 1', function () use ($pdo) {
        $pdo->query('SELECT 1')->fetchColumn();
    });

    testQuery($pdo, 'SELECT MITRA FOR UPDATE', function () use ($pdo) {
        $stmt = $pdo->prepare("
            SELECT id
            FROM mitra
            WHERE id = :id
              AND is_active = TRUE
            FOR UPDATE
        ");

        $stmt->execute([':id' => 400]);

        if (!$stmt->fetch(PDO::FETCH_ASSOC)) {
            throw new RuntimeException('Mitra 400 tidak ditemukan.');
        }
    });

    testQuery($pdo, 'CEK STATUS TRANSAKSI', function () use ($pdo) {
        var_dump($pdo->inTransaction());

        $result = $pdo->query("
            SELECT
                current_database(),
                current_user,
                current_schema(),
                txid_current()
        ")->fetch(PDO::FETCH_ASSOC);

        print_r($result);
    });

    testQuery($pdo, 'UPDATE MITRA ACCESS TOKENS', function () use ($pdo) {
        $stmt = $pdo->prepare("
            UPDATE public.mitra_access_tokens
            SET revoked_at = CURRENT_TIMESTAMP
            WHERE mitra_id = :mitra_id
              AND revoked_at IS NULL
        ");

        $stmt->execute([':mitra_id' => 400]);

        echo 'Affected rows: ' . $stmt->rowCount() . "\n";
    });

    $pdo->rollBack();

    echo "\nSEMUA PENGUJIAN BERHASIL. TRANSAKSI DI-ROLLBACK.\n";

} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    echo "\nTRANSAKSI DI-ROLLBACK.\n";
}
