<?php

declare(strict_types=1);

/**
 * Seeder User Dosen - VerifyMagang
 *
 * Jalankan dari root project:
 * php database/seeders/user/dosen/SeedUsersDosen.php
 *
 * Login ID = NIDN
 * Password = NIDN
 */

require_once __DIR__ . '/../mahasiswa/_SeedHelper.php';

$pdo = seedDb();

$dosen = [
    // Format: [NIDN, NAMA, EMAIL, NO_TELEPON]

    ['0000000001', 'DOSEN PENGUJI 1', 'dosen1@example.test', null],
    ['0000000002', 'DOSEN PENGUJI 2', 'dosen2@example.test', null],
];

// ============================================
// VALIDASI DATA
// ============================================

$usedNidn = [];

foreach ($dosen as $index => $data) {
    [$nidn, $name, $email, $phone] = $data;

    if (trim($nidn) === '') {
        throw new RuntimeException(
            'NIDN dosen nomor ' . ($index + 1) . ' belum diisi.'
        );
    }

    if (isset($usedNidn[$nidn])) {
        throw new RuntimeException("NIDN duplikat: {$nidn}");
    }

    $usedNidn[$nidn] = true;
}

// ============================================
// PERSIAPAN QUERY
// ============================================

$checkUser = $pdo->prepare(
    'SELECT id FROM public.users WHERE login_id = :login_id'
);

$checkProfile = $pdo->prepare(
    'SELECT id FROM public.profil_dosen WHERE nidn = :nidn'
);

$insertUser = $pdo->prepare(
    "INSERT INTO public.users
        (login_id, name, password, role, is_active)
     VALUES
        (:login_id, :name, :password, 'dosen', TRUE)
     RETURNING id"
);

$insertProfile = $pdo->prepare(
    'INSERT INTO public.profil_dosen
        (user_id, nidn, email, no_telepon)
     VALUES
        (:user_id, :nidn, :email, :no_telepon)'
);

$insertRole = $pdo->prepare(
    'INSERT INTO public.user_roles (user_id, role)
     VALUES (:user_id, :role)'
);

// ============================================
// INSERT DATA
// ============================================

$pdo->beginTransaction();

try {
    foreach ($dosen as [$nidn, $name, $email, $phone]) {

        $checkUser->execute(['login_id' => $nidn]);

        if ($checkUser->fetchColumn() !== false) {
            throw new RuntimeException(
                "Login ID {$nidn} sudah digunakan."
            );
        }

        $checkProfile->execute(['nidn' => $nidn]);

        if ($checkProfile->fetchColumn() !== false) {
            throw new RuntimeException(
                "NIDN {$nidn} sudah terdaftar."
            );
        }

        $passwordHash = password_hash($nidn, PASSWORD_DEFAULT);

        $insertUser->execute([
            'login_id' => $nidn,
            'name' => $name,
            'password' => $passwordHash,
        ]);

        $userId = (int) $insertUser->fetchColumn();

        $insertProfile->execute([
            'user_id' => $userId,
            'nidn' => $nidn,
            'email' => $email,
            'no_telepon' => $phone,
        ]);

        $insertRole->execute([
            'user_id' => $userId,
            'role' => 'dosen',
        ]);

        printf(
            "[SEED] %s | %s | user_id=%d | berhasil\n",
            $nidn,
            $name,
            $userId
        );
    }

    $pdo->commit();

    echo PHP_EOL;
    echo "====================================" . PHP_EOL;
    echo "SEEDER DOSEN BERHASIL" . PHP_EOL;
    echo "Total dosen: " . count($dosen) . PHP_EOL;
    echo "====================================" . PHP_EOL;

} catch (Throwable $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    throw $e;
}
