<?php

declare(strict_types=1);

require_once __DIR__ . '/../../../function/Helpers.php';
require_once __DIR__ . '/../../../middleware/AuthMiddleware.php';
require_once __DIR__ . '/../../../models/PenilaianMagang.php';

class KoordinatorPenilaianController
{
    public function index($params = []): void
    {
        AuthMiddleware::handle('koordinator_magang');
        $model = new PenilaianMagang();
        $error = null;
        $success = ($_GET['success'] ?? '') === '1';
        $allItems = $model->getCoordinatorQueue();
        $search = trim((string)($_GET['q'] ?? ''));
        $statusFilter = trim((string)($_GET['status'] ?? ''));
        $roleFilter = trim((string)($_GET['peran'] ?? ''));
        if (!in_array($statusFilter, ['', 'diajukan', 'perlu_revisi'], true)) $statusFilter = '';
        if (!in_array($roleFilter, ['', 'dosen', 'mitra'], true)) $roleFilter = '';
        $filtered = array_values(array_filter($allItems, static function(array $r) use($search,$statusFilter,$roleFilter): bool {
            $hay = mb_strtolower(implode(' ', [(string)($r['mahasiswa_nama']??''),(string)($r['nim']??''),(string)($r['judul']??''),(string)($r['nama_perusahaan']??''),(string)($r['nama_penilai']??'')]));
            return ($statusFilter==='' || $r['status_penilaian']===$statusFilter)
                && ($roleFilter==='' || $r['peran_penilai']===$roleFilter)
                && ($search==='' || str_contains($hay,mb_strtolower($search)));
        }));
        $perPage=10; $page=max(1,(int)($_GET['page']??1)); $totalItems=count($filtered);
        $totalPages=max(1,(int)ceil($totalItems/$perPage)); $page=min($page,$totalPages);
        $items=array_slice($filtered,($page-1)*$perPage,$perPage);
        $pagination=compact('page','perPage','totalItems','totalPages','search','statusFilter','roleFilter');
        $detailId=(int)($_GET['detail']??0); $detailItem=null;
        if($detailId>0){ foreach($allItems as $candidate){if((int)$candidate['penilaian_id']===$detailId){$detailItem=$candidate;break;}} if(!$detailItem){http_response_code(404);exit('Penilaian tidak ditemukan.');}}
        if($detailItem){ require __DIR__ . '/../../../pages/dashboard/koordinatorMagang/penilaian/review.php'; return; }
        require __DIR__ . '/../../../pages/dashboard/koordinatorMagang/penilaian/index.php';
    }

    public function review($params = []): void
    {
        AuthMiddleware::handle('koordinator_magang');
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            exit('Method Not Allowed');
        }
        if (!verifyCsrfToken()) {
            http_response_code(403);
            exit('Token CSRF tidak valid.');
        }

        $assessmentId = (int) ($params['id'] ?? 0);
        $decision = trim((string) ($_POST['keputusan'] ?? ''));
        $note = trim((string) ($_POST['catatan'] ?? ''));
        $userId = (int) ($_SESSION['user']['id'] ?? 0);
        try {
            if ($assessmentId < 1 || $userId < 1) {
                throw new RuntimeException('Data penilaian tidak valid.');
            }
            (new PenilaianMagang())->reviewByCoordinator($assessmentId, $userId, $decision, $note);
            $_SESSION['flash_success'] = $decision === 'disetujui'
                ? 'Penilaian berhasil disetujui.'
                : 'Penilaian dikembalikan untuk direvisi.';
        } catch (Throwable $e) {
            $_SESSION['flash_error'] = $e->getMessage();
        }
        header('Location: ' . url('/dashboard/koordinator-magang/penilaian'));
        exit;
    }
}
