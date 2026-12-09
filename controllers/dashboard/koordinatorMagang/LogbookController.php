<?php

declare(strict_types=1);

require_once __DIR__ . '/../../../config/app.php';
require_once __DIR__ . '/../../../function/Helpers.php';
require_once __DIR__ . '/../../../middleware/AuthMiddleware.php';
require_once __DIR__ . '/../../../models/Logbook.php';

class KoordinatorMagangLogbookController
{
    private Logbook $model;

    public function __construct()
    {
        $this->model = new Logbook();
    }

    private function userId(): int
    {
        AuthMiddleware::handle('koordinator_magang');
        $id = (int) ($_SESSION['user']['id'] ?? 0);
        if ($id <= 0) {
            http_response_code(401);
            exit('Sesi pengguna tidak valid.');
        }
        return $id;
    }

    private function validatePost(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST' || !verifyCsrfToken()) {
            http_response_code(403);
            exit('Permintaan tidak valid.');
        }
    }

    public function index(): void
    {
        $userId = $this->userId();

        // Ambil seluruh data dari model.
        $allSummaryItems = $this->model->getPendingAbsenceSummary();

        $allItems = $this->model->getReviewQueue(
            $userId,
            'koordinator_magang'
        );

        $allVerificationItems = $this->model->getWeeklyVerificationQueue();

        // Helper pagination untuk masing-masing antrean.
        $paginate = static function (
            array $data,
            string $pageParam,
            int $perPage = 10
        ): array {
            $total = count($data);
            $pages = max(1, (int) ceil($total / $perPage));

            $page = min(
                $pages,
                max(1, (int) ($_GET[$pageParam] ?? 1))
            );

            $items = array_slice(
                $data,
                ($page - 1) * $perPage,
                $perPage
            );

            $url = static function (int $n) use ($pageParam): string {
                $query = $_GET;
                $query[$pageParam] = $n;

                return url('/dashboard/koordinator-magang/logbook')
                    . '?' . http_build_query($query);
            };

            return [
                'items' => $items,
                'total' => $total,
                'page' => $page,
                'pages' => $pages,
                'perPage' => $perPage,
                'url' => $url,
            ];
        };

        // Pagination rekap antrean per penempatan.
        $summaryPagination = $paginate(
            $allSummaryItems,
            'summary_page'
        );

        $summaryItems = $summaryPagination['items'];

        // Pagination antrean verifikasi mingguan.
        $verificationPagination = $paginate(
            $allVerificationItems,
            'verification_page'
        );

        $verificationItems = $verificationPagination['items'];

        // Pagination antrean validasi harian.
        $validationPagination = $paginate(
            $allItems,
            'validation_page'
        );

        $items = $validationPagination['items'];

        require __DIR__ . '/../../../pages/dashboard/koordinatorMagang/logbook/index.php';
    }

    public function detail($params = []): void
    {
        $userId = $this->userId();
        $week = $this->model->getWeekForRole((int) ($params['id'] ?? 0), $userId, 'koordinator_magang');
        if (!$week) {
            http_response_code(404);
            exit('Logbook tidak ditemukan.');
        }
        require __DIR__ . '/../../../pages/dashboard/koordinatorMagang/logbook/detail.php';
    }

    public function validate($params = []): void
    {
        $userId = $this->userId();
        $this->validatePost();
        try {
            $decision = (string) ($_POST['decision'] ?? '');
            $note = trim((string) ($_POST['catatan'] ?? ''));
            $this->model->validateDaily((int) ($params['id'] ?? 0), $userId, 'koordinator_magang', $decision, $note !== '' ? $note : null);
            header('Location: ' . url('/dashboard/koordinator-magang/logbook/detail/' . (int) ($_POST['week_id'] ?? 0)));
            exit;
        } catch (Throwable $e) {
            http_response_code(422);
            exit(e($e->getMessage()));
        }
    }

    public function verifyWeek($params = []): void
    {
        $userId = $this->userId();
        $this->validatePost();

        $weekId = (int) ($params['id'] ?? 0);

        if ($weekId <= 0) {
            http_response_code(400);
            exit('ID logbook tidak valid.');
        }

        try {
            $decision = trim((string) ($_POST['decision'] ?? ''));
            $note = trim((string) ($_POST['catatan'] ?? ''));

            if (!in_array($decision, ['disetujui', 'perlu_revisi'], true)) {
                throw new RuntimeException('Keputusan verifikasi tidak valid.');
            }

            if ($decision === 'perlu_revisi' && $note === '') {
                throw new RuntimeException('Catatan revisi wajib diisi.');
            }

            $this->model->decideWeeklyVerification(
                $weekId,
                $userId,
                $decision,
                $note !== '' ? $note : null
            );

            header(
                'Location: ' . url(
                    '/dashboard/koordinator-magang/logbook/detail/' . $weekId
                )
            );
            exit;
        } catch (Throwable $e) {
            http_response_code(422);
            exit(e($e->getMessage()));
        }
    }
}
