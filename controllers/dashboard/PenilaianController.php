
<?php


require_once __DIR__ . '/../../function/Helpers.php';
require_once __DIR__ . '/../../middleware/AuthMiddleware.php';
require_once __DIR__ . '/../../middleware/MitraAuthMiddleware.php';
require_once __DIR__ . '/../../models/PenilaianMagang.php';

class PenilaianController
{
    public function index($params = []): void
    {
        global $pdo;

        /*
         * =========================================================
         * IDENTIFIKASI ROLE DAN USER
         * =========================================================
         */

        $role = '';
        $identityId = 0;
        $actorUserId = null;

        // =========================================================
        // DOSEN: Tetap menggunakan autentikasi normal
        // =========================================================
        if (($_SESSION['user']['role'] ?? '') === 'dosen') {

            $role = 'dosen';

            AuthMiddleware::handle('dosen');

            $identityId = (int) ($_SESSION['user']['id'] ?? 0);
            $actorUserId = $identityId;

            // =========================================================
            // MITRA: Menggunakan session login melalui access link
            // =========================================================
        } elseif (isset($_SESSION['mitra']['id'])) {

            $role = 'mitra';
            $identityId = MitraAuthMiddleware::currentMitraId();
            $actorUserId = MitraAuthMiddleware::currentUserId();
        } else {

            http_response_code(403);
            exit('Role tidak memiliki akses ke penilaian magang.');
        }

        // =========================================================
        // VALIDASI USER ID
        // =========================================================
        if ($identityId < 1) {
            http_response_code(401);
            exit('Sesi pengguna tidak valid.');
        }

        /*
         * =========================================================
         * LOAD DATA PENILAIAN
         * =========================================================
         */

        $model = new PenilaianMagang();
        $allItems = $model->getAssignments($identityId, $role, $actorUserId);
        $search = trim((string) ($_GET['q'] ?? ''));
        $filterStatus = trim((string) ($_GET['status'] ?? ''));
        $allowedStatuses = ['', 'belum', 'draft', 'diajukan', 'disetujui', 'perlu_revisi'];
        if (!in_array($filterStatus, $allowedStatuses, true)) $filterStatus = '';
        $filtered = array_values(array_filter($allItems, static function (array $row) use ($search, $filterStatus): bool {
            $status = (string) ($row['status_penilaian'] ?? '');
            $statusMatch = $filterStatus === ''
                || ($filterStatus === 'belum' && $status === '')
                || ($filterStatus !== 'belum' && $status === $filterStatus);
            $haystack = mb_strtolower(implode(' ', [(string)($row['mahasiswa_nama'] ?? ''), (string)($row['nim'] ?? ''), (string)($row['judul'] ?? ''), (string)($row['nama_perusahaan'] ?? '')]));
            return $statusMatch && ($search === '' || str_contains($haystack, mb_strtolower($search)));
        }));
        $perPage = 10;
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $totalItems = count($filtered);
        $totalPages = max(1, (int) ceil($totalItems / $perPage));
        $page = min($page, $totalPages);
        $items = array_slice($filtered, ($page - 1) * $perPage, $perPage);
        $pagination = compact('page', 'perPage', 'totalItems', 'totalPages', 'search', 'filterStatus');

        // Halaman form terpisah dibuka melalui action Nilai pada tabel.
        $formPlacementId = (int) ($_GET['nilai'] ?? 0);
        $formItem = null;
        if ($formPlacementId > 0) {
            foreach ($allItems as $candidate) {
                if ((int) $candidate['penempatan_id'] === $formPlacementId) { $formItem = $candidate; break; }
            }
            if (!$formItem) { http_response_code(404); exit('Penempatan tidak ditemukan atau bukan kewenangan Anda.'); }
        }

        $error = null;
        $success = ($_GET['success'] ?? '') === '1';

        /*
         * =========================================================
         * PROSES POST
         * =========================================================
         */

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {

            if (!verifyCsrfToken()) {
                http_response_code(403);
                exit('Permintaan tidak valid. Silakan muat ulang halaman.');
            }

            $placementId = filter_var(
                $_POST['penempatan_id'] ?? null,
                FILTER_VALIDATE_INT
            );

            $action = (string) ($_POST['action'] ?? '');

            if (
                !$placementId ||
                !in_array($action, ['draft', 'submit'], true)
            ) {
                $error = 'Data penilaian tidak valid.';
            } else {

                try {

                    $model->save(
                        $identityId,
                        $role,
                        $placementId,
                        $_POST,
                        $action === 'submit',
                        $actorUserId
                    );

                    header(
                        'Location: ' . url(
                            (
                                $role === 'dosen'
                                ? '/dashboard/dosen/penilaian'
                                : '/dashboard/mitra/penilaian'
                            ) . '?success=1'
                        )
                    );

                    exit;
                } catch (PDOException $e) {

                    error_log(
                        'Gagal menyimpan penilaian magang: ' .
                            $e->getMessage()
                    );

                    $error = 'Penilaian belum dapat disimpan. Silakan coba lagi.';
                } catch (Throwable $e) {

                    $error = $e->getMessage();
                }

                $items = $model->getAssignments($identityId, $role, $actorUserId);
            }
        }

        /*
         * =========================================================
         * TAMPILAN BERDASARKAN ROLE
         * =========================================================
         */

        $formData = $formItem;

        if ($role === 'dosen') {

            $active = 'penilaian';

            if ($formPlacementId > 0) {
                require __DIR__ . '/../../pages/dashboard/penilaian/form.php';
            } else {
                require __DIR__ . '/../../pages/dashboard/dosen/penilaian/index.php';
            }
        } else {

            $active = 'penilaian';

            if ($formPlacementId > 0) {
                require __DIR__ . '/../../pages/dashboard/penilaian/form.php';
            } else {
                require __DIR__ . '/../../pages/dashboard/mitra/penilaian/index.php';
            }
        }
    }
}
