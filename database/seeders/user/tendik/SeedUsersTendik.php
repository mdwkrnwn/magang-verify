<?php

declare(strict_types=1);

/**
 * Seeder User Tendik - VerifyMagang
 *
 * Jalankan dari root project:
 * php database/seeders/user/tendik/SeedUsersTendik.php
 *
 * Login ID = NIP
 * Password = NIP
 */

require_once __DIR__ . '/../mahasiswa/_SeedHelper.php';

$pdo = seedDb();

$tendik = [
    // Format: [NIP, NAMA, EMAIL, NO_TELEPON]

    ['199001012020011001', 'TENAGA KEPENDIDIKAN 1', 'tendik1@example.test', null],
];

// ============================================
// VALIDASI DATA
// ============================================

$usedNips = [];

foreach ($tendik as $index => $data) {
    [$nip, $name, $email, $phone] = $data;

    if (trim($nip) === '') {
        throw new RuntimeException(
            'NIP tendik nomor ' . ($index + 1) . ' belum diisi.'
        );
    }

    if (isset($usedNips[$nip])) {
        throw new RuntimeException("NIP duplikat: {$nip}");
    }

    $usedNips[$nip] = true;
}

// ============================================
// PERSIAPAN QUERY
// ============================================

$checkUser = $pdo->prepare(
    'SELECT id FROM public.users WHERE login_id = :login_id'
);

$checkProfile = $pdo->prepare(
    'SELECT id FROM public.profil_tendik WHERE nip = :nip'
);

$insertUser = $pdo->prepare(
    "INSERT INTO public.users
        (login_id, name, password, role, is_active)
     VALUES
        (:login_id, :name, :password, 'tendik', TRUE)
     RETURNING id"
);

$insertProfile = $pdo->prepare(
    'INSERT INTO public.profil_tendik
        (user_id, nip, email, no_telepon)
     VALUES
        (:user_id, :nip, :email, :no_telepon)'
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
    foreach ($tendik as [$nip, $name, $email, $phone]) {

        $checkUser->execute(['login_id' => $nip]);

        if ($checkUser->fetchColumn() !== false) {
            throw new RuntimeException(
                "Login ID {$nip} sudah digunakan."
            );
        }

        $checkProfile->execute(['nip' => $nip]);

        if ($checkProfile->fetchColumn() !== false) {
            throw new RuntimeException(
                "NIP {$nip} sudah terdaftar."
            );
        }

        $passwordHash = password_hash($nip, PASSWORD_DEFAULT);

        $insertUser->execute([
            'login_id' => $nip,
            'name' => $name,
            'password' => $passwordHash,
        ]);

        $userId = (int) $insertUser->fetchColumn();

        $insertProfile->execute([
            'user_id' => $userId,
            'nip' => $nip,
            'email' => $email,
            'no_telepon' => $phone,
        ]);

        $insertRole->execute([
            'user_id' => $userId,
            'role' => 'tendik',
        ]);

        printf(
            "[SEED] %s | %s | user_id=%d | berhasil\n",
            $nip,
            $name,
            $userId
        );
    }

    $pdo->commit();

    echo PHP_EOL;
    echo "====================================" . PHP_EOL;
    echo "SEEDER TENDIK BERHASIL" . PHP_EOL;
    echo "Total tendik: " . count($tendik) . PHP_EOL;
    echo "====================================" . PHP_EOL;

} catch (Throwable $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    throw $e;
}
