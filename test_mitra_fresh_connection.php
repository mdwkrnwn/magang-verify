<?php

require_once __DIR__ . '/config/database.php';

try {
    // Buat koneksi baru tanpa persistent connection.
    $testPdo = new PDO(
        $dsn,
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::ATTR_PERSISTENT => false,
        ]
    );

    echo "Koneksi non-persistent berhasil.\n";

    // Tes 1: SELECT biasa.
    $result = $testPdo->query("
        SELECT current_database(), current_user,
               current_schema(), current_setting('transaction_read_only')
    ")->fetch();

    echo "\nIDENTITAS KONEKSI:\n";
    print_r($result);

    // Tes 2: SELECT mitra tanpa transaksi.
    echo "\n=== SELECT MITRA BIASA ===\n";

    $stmt = $testPdo->prepare("
        SELECT id, is_active
        FROM public.mitra
        WHERE id = :id
    ");

    $stmt->execute([':id' => 400]);
    print_r($stmt->fetch());

    // Tes 3: SELECT FOR UPDATE.
    echo "\n=== SELECT MITRA FOR UPDATE ===\n";

    $testPdo->beginTransaction();

    $stmt = $testPdo->prepare("
        SELECT id, is_active
        FROM public.mitra
        WHERE id = :id
          AND is_active = TRUE
        FOR UPDATE
    ");

    $stmt->execute([':id' => 400]);

    print_r($stmt->fetch());

    $testPdo->rollBack();

    echo "\nPENGUJIAN BERHASIL. TRANSAKSI DI-ROLLBACK.\n";

} catch (Throwable $e) {
    if (isset($testPdo) && $testPdo->inTransaction()) {
        $testPdo->rollBack();
    }

    echo "\nPENGUJIAN GAGAL\n";
    echo "Class: " . get_class($e) . "\n";
    echo "Code: " . $e->getCode() . "\n";
    echo "Message: " . $e->getMessage() . "\n";

    if ($e instanceof PDOException) {
        print_r($e->errorInfo);
    }
}
