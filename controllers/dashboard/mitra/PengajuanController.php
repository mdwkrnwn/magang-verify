<?php

declare(strict_types=1);

require_once __DIR__ . '/../../../function/Helpers.php';
require_once __DIR__ . '/../../../middleware/MitraAuthMiddleware.php';
require_once __DIR__ . '/../../../function/PrivateStorage.php';
require_once __DIR__ . '/../../../models/PengajuanMitra.php';

class MitraPengajuanController
{
    public function index($params = []): void
    {
        $mitraId = MitraAuthMiddleware::currentMitraId();
        $actorUserId = MitraAuthMiddleware::currentUserId();

        $model = new PengajuanMitra();
        $error = null;
        $formValues = [];
        $success = ($_GET['success'] ?? '') === '1';
        try {
            $items = $model->getApplications($mitraId);
        } catch (PDOException $e) {
            error_log('Gagal memuat antrean pengajuan Mitra: ' . $e->getMessage());
            http_response_code(500);
            $items = [];
            $error = 'Antrean pengajuan belum dapat dimuat. Coba muat ulang halaman.';
        }

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            if (!verifyCsrfToken()) {
                http_response_code(403);
                exit('Permintaan tidak valid. Silakan muat ulang halaman.');
            }
            $id = filter_var($_POST['application_id'] ?? null, FILTER_VALIDATE_INT);
            $decision = (string) ($_POST['decision'] ?? '');
            $note = trim((string) ($_POST['catatan_mitra'] ?? ''));
            if ($id && mb_strlen($note) <= 5000) {
                $formValues[(int) $id] = $note;
            }
            if (!$id || !in_array($decision, ['diterima', 'ditolak', 'seleksi'], true)) {
                $error = 'Data respons pengajuan tidak valid.';
            } elseif (mb_strlen($note) > 5000) {
                $error = 'Catatan respons maksimal 5.000 karakter.';
            } else {
                try {
                    $model->respond($mitraId, $id, $decision, $note, $actorUserId);
                    header('Location: ' . url('/dashboard/mitra/pengajuan?success=1'));
                    exit;
                } catch (PDOException $e) {
                    error_log('Gagal menyimpan respons pengajuan mitra: ' . $e->getMessage());
                    $error = 'Respons belum dapat disimpan. Silakan coba lagi.';
                } catch (Throwable $e) {
                    $error = $e->getMessage();
                }
            }
            try {
                $items = $model->getApplications($mitraId);
            } catch (PDOException $e) {
                error_log('Gagal memuat ulang antrean pengajuan Mitra: ' . $e->getMessage());
                $items = [];
                $error = 'Antrean pengajuan belum dapat dimuat ulang. Muat ulang halaman.';
            }
        }

        require __DIR__ . '/../../../pages/dashboard/mitra/pengajuan/index.php';
    }


    public function applicantProfile($params = []): void
    {
        $mitraId = MitraAuthMiddleware::currentMitraId();

        $applicationId = filter_var(
            $params['id'] ?? null,
            FILTER_VALIDATE_INT
        );

        if (!$applicationId || $applicationId < 1) {
            http_response_code(404);
            exit('Pengajuan tidak ditemukan.');
        }

        $model = new PengajuanMitra();

        try {
            $profile = $model->getApplicantProfile(
                $mitraId,
                $applicationId
            );

            if (!$profile) {
                http_response_code(404);
                exit('Profil pelamar tidak ditemukan.');
            }
        } catch (PDOException $e) {
            error_log('Gagal memuat profil pelamar: ' . $e->getMessage());
            http_response_code(500);
            exit('Profil pelamar belum dapat dimuat.');
        }

        require __DIR__ . '/../../../pages/dashboard/mitra/pengajuan/profil.php';
    }


    public function applicantCv($params = []): void
    {
        $mitraId = MitraAuthMiddleware::currentMitraId();

        $applicationId = filter_var(
            $params['id'] ?? null,
            FILTER_VALIDATE_INT
        );

        if (!$applicationId || $applicationId < 1) {
            http_response_code(404);
            exit('CV tidak ditemukan.');
        }

        $model = new PengajuanMitra();

        try {
            $profile = $model->getApplicantProfile(
                $mitraId,
                $applicationId
            );

            if (
                !$profile ||
                empty($profile['cv_path']) ||
                !str_starts_with(
                    (string) $profile['cv_path'],
                    'uploads/cv/'
                )
            ) {
                http_response_code(404);
                exit('CV mahasiswa belum tersedia.');
            }

            $filePath = resolvePrivateStorageFile(
                dirname(__DIR__, 3),
                (string) $profile['cv_path'],
                ['uploads/cv']
            );

            if ($filePath === null || !is_readable($filePath)) {
                http_response_code(404);
                exit('File CV tidak ditemukan.');
            }

            $finfo = new finfo(FILEINFO_MIME_TYPE);

            if (
                $finfo->file($filePath) !== 'application/pdf' ||
                file_get_contents($filePath, false, null, 0, 5) !== '%PDF-'
            ) {
                http_response_code(415);
                exit('Format CV tidak valid.');
            }

            $namaFile = basename(
                (string) (
                    $profile['cv_nama_asli'] ?: 'CV-Mahasiswa.pdf'
                )
            );

            $namaFile = preg_replace(
                '/[^A-Za-z0-9._-]+/',
                '_',
                $namaFile
            ) ?: 'CV-Mahasiswa.pdf';

            $download = ($_GET['download'] ?? '') === '1';

            header('Content-Type: application/pdf');
            header('Content-Length: ' . filesize($filePath));
            header('X-Content-Type-Options: nosniff');
            header(
                'Content-Disposition: ' .
                    ($download ? 'attachment' : 'inline') .
                    '; filename="' . $namaFile . '"'
            );

            readfile($filePath);
            exit;
        } catch (PDOException $e) {
            error_log('Gagal mengambil CV pelamar: ' . $e->getMessage());
            http_response_code(500);
            exit('CV belum dapat dibuka.');
        }
    }
    public function applicantPhoto($params = []): never
    {
        $applicationId = (int) ($params['id'] ?? 0);

        if ($applicationId <= 0) {
            http_response_code(404);
            exit('Foto mahasiswa tidak ditemukan.');
        }

        $mitraId = MitraAuthMiddleware::currentMitraId();

        $pengajuanModel = new PengajuanMitra();

        $profile = $pengajuanModel->getApplicantProfile(
            $mitraId,
            $applicationId
        );

        if (!$profile || empty($profile['foto_path'])) {
            http_response_code(404);
            exit('Foto mahasiswa tidak ditemukan.');
        }

        $fotoPath = (string) $profile['foto_path'];

        if (
            !preg_match(
                '#^uploads/profil/([a-f0-9]{32}\.(?:jpg|png|webp))$#',
                $fotoPath,
                $matches
            )
        ) {
            http_response_code(404);
            exit('Foto mahasiswa tidak ditemukan.');
        }

        $filePath = resolvePrivateStorageFile(
            dirname(__DIR__, 3),
            $fotoPath,
            ['uploads/profil']
        );

        if ($filePath === null || !is_readable($filePath)) {
            http_response_code(404);
            exit('Foto mahasiswa tidak ditemukan.');
        }

        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($filePath);

        $expectedMime = match ($matches[1] ? pathinfo($matches[1], PATHINFO_EXTENSION) : '') {
            'jpg' => 'image/jpeg',
            'png' => 'image/png',
            'webp' => 'image/webp',
            default => null,
        };

        if (
            $expectedMime === null ||
            $mime !== $expectedMime ||
            @getimagesize($filePath) === false
        ) {
            http_response_code(415);
            exit('Foto mahasiswa tidak valid.');
        }

        while (ob_get_level() > 0) {
            ob_end_clean();
        }

        header('Content-Type: ' . $mime);
        header('Content-Length: ' . (string) filesize($filePath));
        header('Cache-Control: private, no-store');
        header('X-Content-Type-Options: nosniff');

        readfile($filePath);
        exit;
    }
}
