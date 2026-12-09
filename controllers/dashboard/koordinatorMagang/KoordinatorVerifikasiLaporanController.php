
<?php
require_once __DIR__ . '/../../../config/app.php';
require_once __DIR__ . '/../../../config/database.php';
require_once __DIR__ . '/../../../function/Helpers.php';
require_once __DIR__ . '/../../../middleware/AuthMiddleware.php';

require_once __DIR__ . '/../../../models/LaporanMagang.php';
require_once __DIR__ . '/../../../models/PemeriksaanLaporan.php';

class KoordinatorVerifikasiLaporanController
{
    /**
     * Antrean laporan yang sudah diperiksa Dosen Pembimbing.
     */

    /**
     * Antrean laporan yang sudah diperiksa Dosen Pembimbing.
     */
    public function index($params = []): void
    {
        AuthMiddleware::handle('koordinator_magang');

        $laporanModel = new LaporanMagang();

        // Ambil seluruh laporan yang menunggu verifikasi Koordinator.
        $allItems = $laporanModel->getQueueForKoordinator();

        // Total seluruh laporan sebelum pagination.
        $total = count($allItems);

        // Konfigurasi pagination.
        $perPage = 10;
        $pages = max(1, (int) ceil($total / $perPage));

        $page = min(
            $pages,
            max(1, (int) ($_GET['page'] ?? 1))
        );

        // Ambil data sesuai halaman aktif.
        $items = array_slice(
            $allItems,
            ($page - 1) * $perPage,
            $perPage
        );

        // URL pagination dengan mempertahankan parameter GET lainnya.
        $url = static function (int $n): string {
            $query = $_GET;
            $query['page'] = $n;

            return url('/dashboard/koordinator-magang/verifikasi-laporan')
                . '?' . http_build_query($query);
        };

        require __DIR__ . '/../../../pages/dashboard/koordinatorMagang/verifikasi-laporan/index.php';
    }


    /**
     * Detail laporan.
     */
    public function detail($params = []): void
    {
        AuthMiddleware::handle('koordinator_magang');

        $laporanId = (int) ($params['id'] ?? 0);

        if ($laporanId < 1) {
            http_response_code(404);
            exit('Laporan tidak ditemukan.');
        }

        $laporanModel = new LaporanMagang();
        $laporan = $laporanModel->getDetailForKoordinator($laporanId);

        if (!$laporan) {
            http_response_code(404);
            require __DIR__ . '/../../../pages/errors/404.php';
            exit;
        }

        $base = url('/');
        $active = 'verifikasi-laporan';

        require __DIR__ . '/../../../pages/dashboard/koordinatorMagang/verifikasi-laporan/detail.php';
    }

    /**
     * Pratinjau PDF laporan.
     */
    public function previewFile($params = []): void
    {
        AuthMiddleware::handle('koordinator_magang');

        $laporanId = (int) ($params['id'] ?? 0);

        if ($laporanId < 1) {
            http_response_code(404);
            exit('File tidak ditemukan.');
        }

        $laporanModel = new LaporanMagang();
        $laporan = $laporanModel->getDetailForKoordinator($laporanId);

        if (!$laporan || empty($laporan['file_path'])) {
            http_response_code(404);
            exit('File laporan tidak ditemukan.');
        }

        $relativePath = str_replace(
            '\\',
            '/',
            (string) $laporan['file_path']
        );

        if (
            !str_starts_with($relativePath, 'storage/laporan/')
            || str_contains($relativePath, "\0")
        ) {
            http_response_code(403);
            exit('Akses file tidak diizinkan.');
        }

        $projectRoot = realpath(dirname(__DIR__, 3));
        $storageRoot = realpath(
            $projectRoot . DIRECTORY_SEPARATOR . 'storage/laporan'
        );

        $filePath = realpath(
            $projectRoot . DIRECTORY_SEPARATOR
                . str_replace('/', DIRECTORY_SEPARATOR, $relativePath)
        );

        if (
            !$projectRoot
            || !$storageRoot
            || !$filePath
            || !is_file($filePath)
            || !str_starts_with(
                $filePath,
                $storageRoot . DIRECTORY_SEPARATOR
            )
        ) {
            http_response_code(404);
            exit('File laporan tidak ditemukan.');
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($filePath);

        if ($mimeType !== 'application/pdf') {
            http_response_code(415);
            exit('Format file bukan PDF.');
        }

        header('Content-Type: application/pdf');
        header('Content-Length: ' . filesize($filePath));
        header('Content-Disposition: inline; filename="laporan-magang.pdf"');
        header('X-Content-Type-Options: nosniff');
        header('Cache-Control: private, no-store, max-age=0');

        readfile($filePath);
        exit;
    }

    /**
     * Menyimpan keputusan pemeriksaan Koordinator Magang.
     */
    public function prosesVerifikasi($params = []): void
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

        $userId = (int) ($_SESSION['user']['id'] ?? 0);
        $laporanId = (int) ($params['id'] ?? 0);

        $keputusan = trim((string) ($_POST['keputusan'] ?? ''));
        $catatan = trim((string) ($_POST['catatan'] ?? ''));

        $detailUrl = url(
            '/dashboard/koordinator-magang/verifikasi-laporan/detail/' . $laporanId
        );

        if ($userId < 1 || $laporanId < 1) {
            http_response_code(404);
            exit('Laporan tidak ditemukan.');
        }

        $statusPemeriksaan = match ($keputusan) {
            'diterima' => PemeriksaanLaporan::DISETUJUI,
            'revisi' => PemeriksaanLaporan::PERLU_REVISI,
            'ditolak' => PemeriksaanLaporan::DITOLAK,
            default => null,
        };

        if ($statusPemeriksaan === null) {
            $_SESSION['flash_error'] = 'Pilihan keputusan tidak valid.';
            header('Location: ' . $detailUrl);
            exit;
        }

        if (
            in_array($keputusan, ['revisi', 'ditolak'], true)
            && $catatan === ''
        ) {
            $_SESSION['flash_error'] =
                'Catatan wajib diisi untuk revisi atau penolakan.';

            header('Location: ' . $detailUrl);
            exit;
        }

        if (mb_strlen($catatan) > 5000) {
            $_SESSION['flash_error'] = 'Catatan maksimal 5.000 karakter.';
            header('Location: ' . $detailUrl);
            exit;
        }

        global $pdo;

        $laporanModel = new LaporanMagang();
        $pemeriksaanModel = new PemeriksaanLaporan();

        try {
            $pdo->beginTransaction();

            // Pastikan laporan masih berada dalam antrean Koordinator.
            $laporan = $laporanModel->getDetailForKoordinator($laporanId);

            if (!$laporan) {
                throw new RuntimeException(
                    'Laporan tidak ditemukan atau sudah diproses.'
                );
            }

            // Ambil pemeriksaan Koordinator terbaru.
            $pemeriksaan = $pemeriksaanModel->getLatestByStage(
                $laporanId,
                PemeriksaanLaporan::KOORDINATOR
            );

            if (
                $pemeriksaan
                && $pemeriksaan['status'] === PemeriksaanLaporan::MENUNGGU
            ) {
                // Pemeriksaan pending tidak boleh diduplikasi.
                // Hanya pemeriksa yang memiliki pemeriksaan tersebut
                // yang dapat menyelesaikannya.
                if ((int) $pemeriksaan['pemeriksa_id'] !== $userId) {
                    throw new RuntimeException(
                        'Laporan sedang diperiksa oleh Koordinator lain.'
                    );
                }

                $pemeriksaanId = (int) $pemeriksaan['id'];
            } else {
                // Buat pemeriksaan baru jika belum ada
                // atau pemeriksaan sebelumnya sudah selesai.
                $pemeriksaanId = $pemeriksaanModel->createPending(
                    $laporanId,
                    $userId,
                    PemeriksaanLaporan::KOORDINATOR
                );
            }

            // Simpan keputusan Koordinator.
            $berhasil = $pemeriksaanModel->decide(
                $pemeriksaanId,
                $userId,
                $statusPemeriksaan,
                $catatan !== '' ? $catatan : null
            );

            if (!$berhasil) {
                throw new RuntimeException(
                    'Pemeriksaan gagal disimpan. Silakan coba kembali.'
                );
            }

            // Petakan keputusan ke status utama laporan.
            $statusLaporan = match ($keputusan) {
                'diterima' => LaporanMagang::VERIFIED,
                'revisi' => LaporanMagang::NEEDS_REVISION,
                'ditolak' => LaporanMagang::REJECTED,
            };

            $berhasilUpdate = $laporanModel->updateStatusByKoordinator(
                $laporanId,
                $statusLaporan
            );

            if (!$berhasilUpdate) {
                throw new RuntimeException(
                    'Status laporan gagal diperbarui.'
                );
            }

            $pdo->commit();

            $_SESSION['flash_success'] = match ($keputusan) {
                'diterima' => 'Laporan berhasil diverifikasi oleh Koordinator Magang.',
                'revisi' => 'Laporan dikembalikan kepada mahasiswa untuk diperbaiki.',
                'ditolak' => 'Laporan berhasil ditolak.',
            };

            header('Location: ' . url('/dashboard/koordinator-magang/verifikasi-laporan'));
            exit;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            error_log(
                'Gagal memproses verifikasi laporan Koordinator Magang: '
                    . $e->getMessage()
            );

            $_SESSION['flash_error'] = $e instanceof RuntimeException
                ? $e->getMessage()
                : 'Terjadi kesalahan saat menyimpan pemeriksaan laporan.';

            header('Location: ' . $detailUrl);
            exit;
        }
    }
}
