<?php

require_once __DIR__ . '/config/database.php';

try {
    $db = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_PERSISTENT => false,
        PDO::ATTR_EMULATE_PREPARES => true,
    ]);

    echo "Emulated prepares: ";
    var_dump($db->getAttribute(PDO::ATTR_EMULATE_PREPARES));

    echo "\n1. Memulai transaksi\n";
    $db->beginTransaction();

    echo "2. SELECT 1\n";
    var_dump($db->query('SELECT 1')->fetchColumn());

    echo "3. SELECT FOR UPDATE\n";

    $stmt = $db->prepare("
        SELECT id
        FROM public.mitra
        WHERE id = :id
        FOR UPDATE
    ");

    $stmt->execute([':id' => 400]);

    print_r($stmt->fetch());

    $stmt->closeCursor();

    echo "\n4. UPDATE token (tanpa menyimpan perubahan)\n";

    $stmt = $db->prepare("
        UPDATE public.mitra_access_tokens
        SET revoked_at = CURRENT_TIMESTAMP
        WHERE mitra_id = :mitra_id
          AND revoked_at IS NULL
    ");

    $stmt->execute([':mitra_id' => 400]);

    echo "Affected rows: " . $stmt->rowCount() . "\n";

    $db->rollBack();

    echo "\nSEMUA BERHASIL. TRANSAKSI DI-ROLLBACK.\n";

} catch (Throwable $e) {
    echo "\nPENGUJIAN GAGAL\n";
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
