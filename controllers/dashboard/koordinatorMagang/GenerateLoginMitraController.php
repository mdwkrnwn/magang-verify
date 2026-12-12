<?php

declare(strict_types=1);

require_once __DIR__ . '/../../../function/Helpers.php';
require_once __DIR__ . '/../../../middleware/AuthMiddleware.php';
require_once __DIR__ . '/../../../models/GenerateLoginMitra.php';

final class GenerateLoginMitraController
{
    private function authorize(): void
    {
        AuthMiddleware::handleAny(['tendik', 'koordinator_magang']);
    }


    public function index($params = []): void
    {
        $this->authorize();

        $model = new GenerateLoginMitra();

        // Filter
        $filters = [
            'q' => trim((string) ($_GET['q'] ?? '')),
            'status' => (string) ($_GET['status'] ?? ''),
        ];

        $filters['q'] = mb_substr($filters['q'], 0, 100);
        
        $allowedStatuses = [
            '',
            'belum_dibuat',
            'aktif',
            'dicabut',
        ];

        if (!in_array($filters['status'], $allowedStatuses, true)) {
            $filters['status'] = '';
        }

        // Pagination
        $page = max(1, (int) ($_GET['page'] ?? 1));

        $perPage = (int) ($_GET['per_page'] ?? 10);

        if (!in_array($perPage, [10, 25, 50], true)) {
            $perPage = 10;
        }

        $pagination = $model->getPaginated(
            $filters,
            $page,
            $perPage
        );

        $mitraList = $pagination['items'];

        // Ambil link yang dapat disalin
        foreach ($mitraList as &$mitra) {
            $token = $model->getExistingToken((int) $mitra['id']);

            $mitra['access_link'] = $token
                ? url('/mitra/akses/' . $token)
                : null;
        }

        unset($mitra);

        $error = null;
        $success = null;
        $generatedLink = null;
        $generatedMitraName = null;

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {

            if (!verifyCsrfToken()) {
                http_response_code(403);
                exit('Permintaan tidak valid. Silakan muat ulang halaman.');
            }

            $action = (string) ($_POST['action'] ?? '');

            $mitraId = filter_var(
                $_POST['mitra_id'] ?? null,
                FILTER_VALIDATE_INT
            );

            if (!$mitraId || $mitraId < 1) {
                $error = 'Mitra tidak valid.';
            } else {
                try {
                    if ($action === 'generate') {
                        $userId = (int) ($_SESSION['user']['id'] ?? 0);

                        if ($userId < 1) {
                            throw new RuntimeException(
                                'Sesi pengguna tidak valid.'
                            );
                        }

                        $token = $model->generateToken(
                            (int) $mitraId,
                            $userId
                        );

                        $generatedLink = url('/mitra/akses/' . $token);

                        $mitraData = $model->findMitraById((int) $mitraId);
                        $generatedMitraName = $mitraData['nama_perusahaan'] ?? 'Mitra';

                        $success = 'Link akses permanen berhasil dibuat.';
                    } elseif ($action === 'revoke') {
                        $changed = $model->revokeAccess((int) $mitraId);

                        $success = $changed
                            ? 'Link akses berhasil dicabut.'
                            : 'Tidak ada link aktif yang perlu dicabut.';
                    } else {
                        $error = 'Aksi tidak valid.';
                    }
                } catch (Throwable $e) {
                    error_log(
                        'Generate Login Mitra Error: ' . $e->getMessage()
                    );

                    $error = 'Permintaan belum dapat diproses. Silakan coba kembali.';
                }
            }

            // Refresh data setelah POST
            $pagination = $model->getPaginated(
                $filters,
                $page,
                $perPage
            );

            $mitraList = $pagination['items'];

            foreach ($mitraList as &$mitra) {
                $token = $model->getExistingToken((int) $mitra['id']);

                $mitra['access_link'] = $token
                    ? url('/mitra/akses/' . $token)
                    : null;
            }

            unset($mitra);
        }

        require __DIR__ .
            '/../../../pages/dashboard/koordinatorMagang/generate-login/index.php';
    }
}
