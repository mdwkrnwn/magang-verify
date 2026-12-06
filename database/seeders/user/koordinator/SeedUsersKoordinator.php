<?php

declare(strict_types=1);

/**
 * Seeder User Koordinator Magang - VerifyMagang
 *
 * Jalankan dari root project:
 * php database/seeders/user/koordinator/SeedUsersKoordinator.php
 *
 * Login ID : koord_magang_001
 * Password : koord_magang_001
 *
 * Koordinator hanya memiliki data di:
 * - users
 * - user_roles
 *
 * Tidak membuat profil_dosen.
 */

require_once __DIR__ . '/../mahasiswa/_SeedHelper.php';

$pdo = seedDb();

$koordinator = [
    [
        'login_id' => 'koord_magang_001',
        'name' => 'KOORDINATOR MAGANG 1',
    ],
];

// Validasi struktur tabel.
$requiredUserColumns = [
    'id',
    'login_id',
    'name',
    'password',
    'role',
    'is_active',
];

$requiredRoleColumns = [
    'user_id',
    'role',
];

$userColumns = seedColumns('users');
$roleColumns = seedColumns('user_roles');

foreach ($requiredUserColumns as $column) {
    if (!isset($userColumns[$column])) {
        throw new RuntimeException(
            "Kolom users.{$column} tidak ditemukan."
        );
    }
}

foreach ($requiredRoleColumns as $column) {
    if (!isset($roleColumns[$column])) {
        throw new RuntimeException(
            "Kolom user_roles.{$column} tidak ditemukan."
        );
    }
}

// Validasi data.
$usedLoginIds = [];

foreach ($koordinator as $index => $data) {
    $loginId = trim($data['login_id']);
    $name = trim($data['name']);

    if ($loginId === '' || $name === '') {
        throw new RuntimeException(
            'Data koordinator nomor ' . ($index + 1) . ' belum lengkap.'
        );
    }

    if (isset($usedLoginIds[$loginId])) {
        throw new RuntimeException(
            "Login ID duplikat: {$loginId}"
        );
    }

    $usedLoginIds[$loginId] = true;
}

// Query.
$checkUser = $pdo->prepare(
    'SELECT id
     FROM public.users
     WHERE login_id = :login_id
     LIMIT 1'
);

$insertUser = $pdo->prepare(
    'INSERT INTO public.users
        (login_id, name, password, role, is_active)
     VALUES
        (:login_id, :name, :password, :role, TRUE)
     RETURNING id'
);

$insertRole = $pdo->prepare(
    'INSERT INTO public.user_roles
        (user_id, role)
     VALUES
        (:user_id, :role)'
);

// Proses insert.
$pdo->beginTransaction();

try {
    foreach ($koordinator as $data) {
        $loginId = trim($data['login_id']);
        $name = trim($data['name']);

        $checkUser->execute([
            'login_id' => $loginId,
        ]);

        if ($checkUser->fetchColumn() !== false) {
            throw new RuntimeException(
                "Login ID {$loginId} sudah digunakan."
            );
        }

        $passwordHash = password_hash(
            $loginId,
            PASSWORD_DEFAULT
        );

        if ($passwordHash === false) {
            throw new RuntimeException(
                "Gagal membuat password untuk {$loginId}."
            );
        }

        $insertUser->execute([
            'login_id' => $loginId,
            'name' => $name,
            'password' => $passwordHash,
            'role' => 'koordinator_magang',
        ]);

        $userId = (int) $insertUser->fetchColumn();

        $insertRole->execute([
            'user_id' => $userId,
            'role' => 'koordinator_magang',
        ]);

        seedLog(
            "{$loginId} | {$name} | user_id={$userId} | berhasil"
        );
    }

    $pdo->commit();

    seedLog('SEEDER KOORDINATOR BERHASIL');

} catch (Throwable $exception) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    throw $exception;
}
