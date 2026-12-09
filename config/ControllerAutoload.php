<?php

/**
 * ============================================================
 * CONTROLLER AUTOLOADER
 * ============================================================
 * Memuat controller hanya ketika class benar-benar digunakan.
 */

$controllerPath = dirname(__DIR__) . '/controllers';
$middlewarePath = dirname(__DIR__) . '/middleware';

$middlewareMap = [
    'MitraAuthMiddleware' =>
    $middlewarePath . '/MitraAuthMiddleware.php',
];

spl_autoload_register(function (string $class) use ($middlewareMap): void {

    if (!isset($middlewareMap[$class])) {
        return;
    }

    $file = $middlewareMap[$class];

    if (is_file($file)) {
        error_log("[AUTOLOAD] Loading middleware: {$class}");
        require_once $file;
    } else {
        error_log("[AUTOLOAD ERROR] Middleware not found: {$file}");
    }
});
$controllerMap = [

    /*
    |--------------------------------------------------------------------------
    | ROOT CONTROLLERS
    |--------------------------------------------------------------------------
    */

    'Controller' => $controllerPath . '/Controller.php',
    'LandingPageController' => $controllerPath . '/LandingPageController.php',
    'MahasiswaController' => $controllerPath . '/MahasiswaController.php',
    'MahasiswaProfilController' => $controllerPath . '/MahasiswaProfilController.php',
    'MitraController' => $controllerPath . '/MitraController.php',
    'MitraProfilController' => $controllerPath . '/MitraProfilController.php',
    'TentangController' => $controllerPath . '/TentangController.php',
    'PrivasiController' => $controllerPath . '/PrivasiController.php',
    'SyaratKetentuanController' => $controllerPath . '/SyaratKetentuanController.php',
    'LoginController' => $controllerPath . '/LoginController.php',
    'ForgotPasswordController' => $controllerPath . '/ForgotPasswordController.php',
    'LogoutController' => $controllerPath . '/LogoutController.php',

    'ErrorTestController' => $controllerPath . '/ErrorTestController.php',
    //
    'ForgotPasswordController' => $controllerPath . '/ForgotPasswordController.php',

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD MAHASISWA
    |--------------------------------------------------------------------------
    */

    'DashboardController' =>
    $controllerPath . '/dashboard/mahasiswa/DashboardController.php',

    'ProfilController' =>
    $controllerPath . '/dashboard/mahasiswa/ProfilController.php',

    'PortofolioController' =>
    $controllerPath . '/dashboard/mahasiswa/PortofolioController.php',

    'SertifikatController' =>
    $controllerPath . '/dashboard/mahasiswa/SertifikatController.php',

    'PengalamanController' =>
    $controllerPath . '/dashboard/mahasiswa/PengalamanController.php',

    'FormasiMagangController' =>
    $controllerPath . '/dashboard/mahasiswa/FormasiMagangController.php',

    'PengajuanController' =>
    $controllerPath . '/dashboard/mahasiswa/PengajuanController.php',

    'LogbookController' =>
    $controllerPath . '/dashboard/mahasiswa/LogbookController.php',

    'LamarController' =>
    $controllerPath . '/dashboard/mahasiswa/LamarController.php',

    'MahasiswaPengaturanController' =>
    $controllerPath . '/dashboard/mahasiswa/PengaturanController.php',

    'LaporanController' =>
    $controllerPath . '/dashboard/mahasiswa/LaporanController.php',

    'MahasiswaPermintaanPembimbingController' =>
    $controllerPath . '/dashboard/mahasiswa/PermintaanPembimbingController.php',

    /*
|--------------------------------------------------------------------------
| DASHBOARD DOSEN
|--------------------------------------------------------------------------
*/

    'DosenDashboardController' =>
    $controllerPath . '/dashboard/dosen/DosenDashboardController.php',

    'MahasiswaBimbinganController' =>
    $controllerPath . '/dashboard/dosen/MahasiswaBimbinganController.php',

    'VerifikasiLaporanController' =>
    $controllerPath . '/dashboard/dosen/VerifikasiLaporanController.php',

    'PengajuanMagangController' =>
    $controllerPath . '/dashboard/dosen/PengajuanMagangController.php',

    'DosenLogbookController' =>
    $controllerPath . '/dashboard/dosen/LogbookController.php',

    'DosenMonitoringController' =>
    $controllerPath . '/dashboard/dosen/DosenMonitoringController.php',

    'PenilaianController' =>
    $controllerPath . '/dashboard/PenilaianController.php',

    'DosenPermintaanPembimbingController' =>
    $controllerPath . '/dashboard/dosen/PermintaanPembimbingController.php',

    'DosenPengaturanController' =>
    $controllerPath . '/dashboard/dosen/PengaturanController.php',

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD TENDIK
    |--------------------------------------------------------------------------
    */

    'TendikDashboardController' =>
    $controllerPath . '/dashboard/tendik/TendikDashboardController.php',

    'TendikLogbookController' =>
    $controllerPath . '/dashboard/tendik/LogbookController.php',

    'TendikUserController' =>
    $controllerPath . '/dashboard/tendik/UserController.php',

    'TendikVerifikasiDokumenController' =>
    $controllerPath . '/dashboard/tendik/VerifikasiDokumenController.php',

    'TendikPenetapanDosenController' =>
    $controllerPath . '/dashboard/tendik/PenetapanDosenController.php',

    'TendikPengaturanController' =>
    $controllerPath . '/dashboard/tendik/PengaturanController.php',

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD KOORDINATOR MAGANG
    |--------------------------------------------------------------------------
    */

    'KoordinatorMagangDashboardController' =>
    $controllerPath . '/dashboard/koordinatorMagang/KoordinatorMagangDashboardController.php',

    'KoordinatorMagangLogbookController' =>
    $controllerPath . '/dashboard/koordinatorMagang/LogbookController.php',

    'KoordinatorPenempatanController' =>
    $controllerPath . '/dashboard/koordinatorMagang/PenempatanController.php',

    'KoordinatorPenetapanDosenController' =>
    $controllerPath . '/dashboard/koordinatorMagang/PenetapanDosenController.php',

    'KoordinatorVerifikasiLaporanController' =>
    $controllerPath . '/dashboard/koordinatorMagang/KoordinatorVerifikasiLaporanController.php',

    'KoordinatorPenilaianController' =>
    $controllerPath . '/dashboard/koordinatorMagang/KoordinatorPenilaianController.php',
    
    'KoordinatorMitraController' =>
    $controllerPath . '/dashboard/koordinatorMagang/KoordinatorMitraController.php',

    'KoordinatorLowonganController' =>
    $controllerPath . '/dashboard/koordinatorMagang/KoordinatorLowonganController.php',
    'KoordinatorMagangPengaturanController' =>
    $controllerPath . '/dashboard/koordinatorMagang/PengaturanController.php',

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD MITRA
    |--------------------------------------------------------------------------
    */

    'MitraDashboardController' =>
    $controllerPath . '/dashboard/mitra/MitraDashboardController.php',

    'MitraLogbookController' =>
    $controllerPath . '/dashboard/mitra/LogbookController.php',

    'MitraPengajuanController' =>
    $controllerPath . '/dashboard/mitra/PengajuanController.php',

    'MitraFormasiController' =>
    $controllerPath . '/dashboard/mitra/FormasiController.php',

    'MitraPengaturanController' =>
    $controllerPath . '/dashboard/mitra/PengaturanController.php',

    'GenerateLoginMitraController' =>
    $controllerPath . '/dashboard/koordinatorMagang/GenerateLoginMitraController.php',
    /*
    |--------------------------------------------------------------------------
    | SHARED CONTROLLERS
    |--------------------------------------------------------------------------
    */


    /**
     * PENGATURAN BASE CONTROLLER
     */

    'PengaturanBaseController' =>
    $controllerPath . '/dashboard/shared/PengaturanBaseController.php',


    'LogbookFileController' =>
    $controllerPath . '/dashboard/LogbookFileController.php',

    'NotifikasiController' =>
    $controllerPath . '/dashboard/NotifikasiController.php',
];


/*
|--------------------------------------------------------------------------
| REGISTER AUTOLOADER
|--------------------------------------------------------------------------
*/

spl_autoload_register(function (string $class) use ($controllerMap): void {

    // Abaikan class yang tidak terdaftar
    if (!isset($controllerMap[$class])) {
        return;
    }

    $file = $controllerMap[$class];

    // Pastikan file controller tersedia
    if (is_file($file)) {

        // LOG: controller mulai dimuat
        error_log("[AUTOLOAD] Loading: {$class}");

        require_once $file;

        // LOG: controller berhasil dimuat
        error_log("[AUTOLOAD] Successfully loaded: {$class}");

        return;
    }

    // LOG: file controller tidak ditemukan
    error_log("[AUTOLOAD ERROR] Controller file not found: {$file}");
});
