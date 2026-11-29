<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../middleware/AuthMiddleware.php';
require_once __DIR__ . '/../../middleware/MitraAuthMiddleware.php';
require_once __DIR__ . '/../../function/Helpers.php';
require_once __DIR__ . '/../../models/Logbook.php';

class LogbookFileController
{
    public function signature($params = []): void
    {
        $this->serve('signature', (int) ($params['id'] ?? 0));
    }

    public function evidence($params = []): void
    {
        $this->serve('evidence', (int) ($params['id'] ?? 0));
    }



    private function serve(string $type, int $id): void
    {
        // Validasi ID dan tipe file.
        if (
            $id <= 0 ||
            !in_array($type, ['signature', 'evidence'], true)
        ) {
            http_response_code(404);
            exit('File tidak ditemukan.');
        }

        // Pastikan session aktif.
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        // Identifikasi aktor.
        $isMitraSession = isset($_SESSION['mitra']['id']);

        $role = $isMitraSession
            ? 'mitra'
            : (string) ($_SESSION['user']['role'] ?? '');

        if (!in_array(
            $role,
            ['mahasiswa', 'mitra', 'dosen', 'tendik', 'koordinator_magang'],
            true
        )) {
            http_response_code(403);
            exit('Akses ditolak.');
        }

        // Validasi autentikasi dan ambil identitas aktor.
        if ($isMitraSession) {
            MitraAuthMiddleware::check();
            $identityId = MitraAuthMiddleware::currentMitraId();
        } else {
            AuthMiddleware::handle($role);
            $identityId = (int) ($_SESSION['user']['id'] ?? 0);
        }

        if ($identityId <= 0) {
            http_response_code(403);
            exit('Identitas pengguna tidak valid.');
        }

        // Ambil data file berdasarkan jenisnya.
        $model = new Logbook();

        if ($type === 'signature') {
            $row = $model->getSignatureForUser(
                $id,
                $identityId,
                $role
            );

            $path = ($row && !empty($row['signature_path']))
                ? $model->getSignatureAbsolutePath(
                    (string) $row['signature_path']
                )
                : null;
        } else {
            $row = $model->getEvidenceForUser(
                $id,
                $identityId,
                $role
            );

            $path = ($row && !empty($row['bukti_path']))
                ? $model->getEvidenceAbsolutePath(
                    (string) $row['bukti_path']
                )
                : null;
        }

        // Pastikan data dan file tersedia.
        if (!$row || !$path || !is_file($path) || !is_readable($path)) {
            http_response_code(404);
            exit('File tidak ditemukan.');
        }

        // Periksa MIME file.
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($path)
            ?: 'application/octet-stream';

        $extension = match ($mime) {
            'application/pdf' => 'pdf',
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            default => 'bin',
        };

        // Bersihkan seluruh output buffer sebelum mengirim file.
        while (ob_get_level() > 0) {
            ob_end_clean();
        }

        // Pastikan header belum terkirim.
        if (headers_sent($sentFile, $sentLine)) {
            http_response_code(500);
            exit('Tidak dapat mengirim file.');
        }

        // Kirim file privat secara inline.
        header('Content-Type: ' . $mime);
        header('Content-Length: ' . (string) filesize($path));
        header(
            'Content-Disposition: inline; filename="logbook-'
                . $id . '.' . $extension . '"'
        );
        header('Cache-Control: private, no-store, max-age=0');
        header('Pragma: no-cache');
        header('X-Content-Type-Options: nosniff');

        readfile($path);
        exit;
    }
}
