<?php

declare(strict_types=1);

require_once __DIR__ . '/../../../config/app.php';
require_once __DIR__ . '/../../../config/database.php';
require_once __DIR__ . '/../../../function/Helpers.php';
require_once __DIR__ . '/../../../function/PrivateStorage.php';
require_once __DIR__ . '/../../../middleware/AuthMiddleware.php';

require_once __DIR__ . '/../../../models/LaporanMagang.php';
require_once __DIR__ . '/../../../models/TemplateLaporan.php';
require_once __DIR__ . '/../../../models/LaporanRevisi.php';
require_once __DIR__ . '/../../../models/PemeriksaanLaporan.php';
require_once __DIR__ . '/../../../models/AktivitasPengguna.php';
require_once __DIR__ . '/../../../models/Logbook.php';
require_once __DIR__ . '/../../../helpers/LaporanMingguanDocxGenerator.php';

class LaporanController
{
    private LaporanMagang $laporanModel;
    private TemplateLaporan $templateModel;
    private LaporanRevisi $revisiModel;
    private PemeriksaanLaporan $pemeriksaanModel;
    private AktivitasPengguna $aktivitasModel;
    private Logbook $logbookModel;

    private string $uploadRelativePath = 'storage/laporan';
    private string $uploadDirectory;


    /*
    |--------------------------------------------------------------------------
    | Constructor
    |--------------------------------------------------------------------------
    */

    public function __construct()
    {
        $this->laporanModel = new LaporanMagang();
        $this->templateModel = new TemplateLaporan();
        $this->revisiModel = new LaporanRevisi();
        $this->pemeriksaanModel = new PemeriksaanLaporan();
        $this->aktivitasModel = new AktivitasPengguna();
        $this->logbookModel = new Logbook();

        $this->uploadDirectory =
            dirname(__DIR__, 3) . '/' . $this->uploadRelativePath;
    }


    /*
    |--------------------------------------------------------------------------
    | User ID
    |--------------------------------------------------------------------------
    */

    private function userId(): int
    {
        AuthMiddleware::handle('mahasiswa');

        $id = $_SESSION['user']['id'] ?? null;

        if (!is_numeric($id) || (int) $id < 1) {
            http_response_code(401);
            exit('Sesi pengguna tidak valid.');
        }

        return (int) $id;
    }


    /*
    |--------------------------------------------------------------------------
    | Redirect
    |--------------------------------------------------------------------------
    */

    private function redirect(string $path): never
    {
        header('Location: ' . url($path));
        exit;
    }

    private function applyActiveTemplateOptions(array $options, array $templates): array
    {
        $activeTypes = [];
        foreach ($templates as $template) {
            $type = (string) ($template['jenis_laporan'] ?? '');
            if (in_array($type, [LaporanMagang::WEEKLY, LaporanMagang::FINAL], true)) {
                $activeTypes[] = $type;
            }
        }

        $eligibleTypes = $options['available_types'] ?? [];
        $options['template_unavailable_types'] = array_values(array_diff($eligibleTypes, $activeTypes));
        $options['available_types'] = array_values(array_intersect($eligibleTypes, $activeTypes));
        $options['final_available'] = in_array(
            LaporanMagang::FINAL,
            $options['available_types'],
            true
        );

        return $options;
    }


    /*
    |--------------------------------------------------------------------------
    | Validate POST
    |--------------------------------------------------------------------------
    */

    private function validatePost(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            exit('Method Not Allowed');
        }

        if (!verifyCsrfToken()) {
            http_response_code(403);
            exit('403 - Token CSRF tidak valid.');
        }
    }


    /*
    |--------------------------------------------------------------------------
    | 404
    |--------------------------------------------------------------------------
    */

    private function notFound(): never
    {
        http_response_code(404);

        require __DIR__ . '/../../../pages/errors/404.php';

        exit;
    }


    /*
    |--------------------------------------------------------------------------
    | INDEX
    |--------------------------------------------------------------------------
    */

    public function index($params = []): void
    {
        $userId = $this->userId();

        $requestedPlacement = $_GET['penempatan'] ?? null;
        $placementId = is_string($requestedPlacement) && ctype_digit($requestedPlacement)
            ? (int) $requestedPlacement
            : null;

        $placements = $this->laporanModel->getPlacements($userId);

        $placement = $this->laporanModel->getPlacement(
            $userId,
            $placementId
        );

        $reports = $placement
            ? $this->laporanModel->getByPlacement(
                (int) $placement['id']
            )
            : [];
        $templates = $placement ? $this->templateModel->getAllActive() : [];

        $logbookWeeks = $placement
            ? $this->logbookModel->getWeeks((int) $placement['id'])
            : [];
        $creationOptions = $placement
            ? $this->applyActiveTemplateOptions(
                $this->laporanModel->getCreationOptions($placement, $reports, $logbookWeeks),
                $templates
            )
            : [];

        require __DIR__ . '/../../../pages/dashboard/mahasiswa/laporan/index.php';
    }


    /*
    |--------------------------------------------------------------------------
    | CREATE
    |
    | Membuat draft laporan.
    |
    | Untuk laporan mingguan:
    | laporan mengambil kegiatan dari Logbook berdasarkan minggu.
    |--------------------------------------------------------------------------
    */

    public function create($params = []): void
    {
        $userId = $this->userId();


        /*
        |--------------------------------------------------------------------------
        | Ambil Penempatan
        |--------------------------------------------------------------------------
        */

        $requestedPlacement = $_GET['penempatan'] ?? null;
        $placementId = is_string($requestedPlacement) && ctype_digit($requestedPlacement)
            ? (int) $requestedPlacement
            : null;

        $placement = $this->laporanModel->getPlacement(
            $userId,
            $placementId
        );

        if (!$placement) {
            http_response_code(409);
            exit('Penempatan magang belum tersedia.');
        }


        /*
        |--------------------------------------------------------------------------
        | Data Laporan
        |--------------------------------------------------------------------------
        */

        $reports = $this->laporanModel->getByPlacement(
            (int) $placement['id']
        );

        $templates = $this->templateModel->getAllActive();


        /*
        |--------------------------------------------------------------------------
        | Ambil Logbook Mingguan
        |--------------------------------------------------------------------------
        |
        | Hanya mengambil minggu Logbook dari penempatan yang
        | sedang digunakan.
        |
        */

        $logbookWeeks = $this->logbookModel->getWeeks(
            (int) $placement['id']
        );
        $creationOptions = $this->applyActiveTemplateOptions(
            $this->laporanModel->getCreationOptions(
                $placement,
                $reports,
                $logbookWeeks
            ),
            $templates
        );
        $availableWeekNumbers = $creationOptions['available_week_numbers'];
        $availableTypes = $creationOptions['available_types'];
        $finalAvailable = $creationOptions['final_available'];


        /*
        |--------------------------------------------------------------------------
        | Tentukan Minggu yang Dipilih
        |--------------------------------------------------------------------------
        |
        | Prioritas:
        |
        | 1. POST minggu_ke
        | 2. GET minggu
        | 3. minggu Logbook pertama yang belum dilaporkan
        |
        */

        $requestMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $submittedWeek = is_string($_POST['minggu_ke'] ?? null)
            ? $_POST['minggu_ke']
            : '';
        $requestedWeek = null;
        if (
            $requestMethod === 'POST'
            && ctype_digit($submittedWeek)
        ) {
            $requestedWeek = (int) $submittedWeek;
        } elseif (
            is_string($_GET['minggu'] ?? null)
            && ctype_digit($_GET['minggu'])
        ) {
            $requestedWeek = (int) $_GET['minggu'];
        }

        $selectedWeek = in_array($requestedWeek, $availableWeekNumbers, true)
            ? $requestedWeek
            : ($availableWeekNumbers[0] ?? 0);


        /*
        |--------------------------------------------------------------------------
        | Cari Logbook sesuai minggu
        |--------------------------------------------------------------------------
        */

        $selectedLogbook = null;
        $weeklyActivities = [];

        foreach ($logbookWeeks as $week) {

            if ((int) ($week['minggu_ke'] ?? 0) !== $selectedWeek) {
                continue;
            }

            $selectedLogbook = $week;

            $weeklyActivities =
                $this->logbookModel->getDailyEntries(
                    (int) $week['id']
                );

            break;
        }


        /*
        |--------------------------------------------------------------------------
        | Form
        |--------------------------------------------------------------------------
        */

        $error = null;
        $submittedType = is_string($_POST['jenis_laporan'] ?? null)
            ? $_POST['jenis_laporan']
            : '';
        $submittedTitle = is_string($_POST['judul'] ?? null)
            ? $_POST['judul']
            : '';

        $form = [
            'jenis_laporan' => $requestMethod === 'POST'
                ? $submittedType
                : (string) ($availableTypes[0] ?? ''),

            'minggu_ke' => $requestMethod === 'POST'
                ? $submittedWeek
                : (string) $selectedWeek,

            'judul' => trim($submittedTitle),
        ];


        /*
        |--------------------------------------------------------------------------
        | POST
        |--------------------------------------------------------------------------
        */

        if (
            $requestMethod === 'POST'
        ) {

            $this->validatePost();

            try {

                $jenis = $form['jenis_laporan'];


                /*
                |--------------------------------------------------------------------------
                | Validasi jenis laporan
                |--------------------------------------------------------------------------
                */

                if (
                    !in_array(
                        $jenis,
                        $availableTypes,
                        true
                    )
                ) {
                    if (in_array($jenis, $creationOptions['template_unavailable_types'] ?? [], true)) {
                        throw new RuntimeException(
                            'Template laporan untuk jenis ini belum tersedia.'
                        );
                    }

                    if ($jenis === LaporanMagang::WEEKLY) {
                        $requestedWeek = (int) $form['minggu_ke'];
                        if (isset($creationOptions['weekly_reports_by_week'][$requestedWeek])) {
                            throw new RuntimeException(
                                'Laporan Minggu ke-' . $requestedWeek
                                . ' sudah dibuat. Gunakan halaman detail laporan untuk mengunggah revisi.'
                            );
                        }
                        throw new RuntimeException(
                            'Tidak ada minggu Logbook yang tersedia untuk dibuatkan laporan baru.'
                        );
                    }

                    if ($jenis === LaporanMagang::FINAL) {
                        throw new RuntimeException(
                            'Laporan akhir hanya dapat dibuat setelah seluruh laporan mingguan terverifikasi.'
                        );
                    }

                    throw new InvalidArgumentException('Jenis laporan tidak valid.');
                }


                /*
                |--------------------------------------------------------------------------
                | Minggu Ke
                |--------------------------------------------------------------------------
                */

                $mingguKe =
                    $jenis === LaporanMagang::WEEKLY
                        ? (int) $form['minggu_ke']
                        : null;


                /*
                |--------------------------------------------------------------------------
                | Template
                |--------------------------------------------------------------------------
                */

                $template =
                    $this->templateModel->getActiveByType(
                        $jenis
                    );

                if (!$template) {
                    throw new RuntimeException(
                        'Template laporan untuk jenis ini belum tersedia.'
                    );
                }


                /*
                |--------------------------------------------------------------------------
                | Validasi Laporan Mingguan
                |--------------------------------------------------------------------------
                */

                if (
                    $jenis === LaporanMagang::WEEKLY
                ) {

                    /*
                    |--------------------------------------------------------------------------
                    | Pastikan minggu dipilih
                    |--------------------------------------------------------------------------
                    */

                    if ($mingguKe < 1) {
                        throw new InvalidArgumentException(
                            'Minggu laporan tidak valid.'
                        );
                    }

                    if (!in_array($mingguKe, $availableWeekNumbers, true)) {
                        throw new RuntimeException(
                            'Laporan Minggu ke-' . $mingguKe
                            . ' tidak tersedia atau sudah pernah dibuat untuk penempatan ini.'
                        );
                    }


                    /*
                    |--------------------------------------------------------------------------
                    | Pastikan Logbook minggu tersebut ada
                    |--------------------------------------------------------------------------
                    */

                    if (!$selectedLogbook) {
                        throw new RuntimeException(
                            'Logbook untuk minggu ke-'
                            . $mingguKe
                            . ' belum tersedia.'
                        );
                    }


                    /*
                    |--------------------------------------------------------------------------
                    | Pastikan Logbook memiliki kegiatan
                    |--------------------------------------------------------------------------
                    */

                    if (empty($weeklyActivities)) {
                        throw new RuntimeException(
                            'Logbook minggu ke-'
                            . $mingguKe
                            . ' belum memiliki kegiatan.'
                        );
                    }
                }


                /*
                |--------------------------------------------------------------------------
                | Judul
                |--------------------------------------------------------------------------
                */

                if ($form['judul'] === '') {

                    $form['judul'] =
                        $jenis === LaporanMagang::WEEKLY
                            ? 'Laporan Magang Minggu Ke-' . $mingguKe
                            : 'Laporan Akhir Magang';
                }


                /*
                |--------------------------------------------------------------------------
                | Buat Draft
                |--------------------------------------------------------------------------
                */

                $id = $this->laporanModel->createDraft(
                    (int) $placement['id'],
                    $jenis,
                    $mingguKe,
                    $form['judul'],
                    (int) $template['id']
                );


                /*
                |--------------------------------------------------------------------------
                | Log Aktivitas
                |--------------------------------------------------------------------------
                */

                $this->aktivitasModel->log(
                    $userId,
                    'Membuat draft laporan',
                    'Draft '
                    . (
                        $jenis === LaporanMagang::WEEKLY
                            ? 'laporan mingguan ke-' . $mingguKe
                            : 'laporan akhir'
                    )
                    . ' berhasil dibuat.',
                    'laporan',
                    'laporan_magang',
                    $id
                );


                /*
                |--------------------------------------------------------------------------
                | Redirect Detail
                |--------------------------------------------------------------------------
                */

                $this->redirect(
                    '/dashboard/mahasiswa/laporan/detail/'
                    . $id
                );

            } catch (PDOException $e) {
                error_log('Gagal membuat draft laporan: ' . $e->getMessage());
                $error = 'Draft laporan belum dapat dibuat. Silakan coba lagi.';
            } catch (InvalidArgumentException | RuntimeException $e) {
                $error = $e->getMessage();
            } catch (Throwable $e) {
                error_log('Kesalahan internal saat membuat draft laporan: ' . $e->getMessage());
                $error = 'Draft laporan belum dapat dibuat karena terjadi kesalahan internal.';
            }
        }


        /*
        |--------------------------------------------------------------------------
        | View
        |--------------------------------------------------------------------------
        */

        require __DIR__ . '/../../../pages/dashboard/mahasiswa/laporan/form.php';
    }


    /*
    |--------------------------------------------------------------------------
    | DETAIL
    |--------------------------------------------------------------------------
    */

    public function detail($params = []): void
    {
        $userId = $this->userId();

        $id = (int) ($params['id'] ?? 0);

        $laporan = $this->laporanModel->getById(
            $id,
            $userId
        );

        if (!$laporan) {
            $this->notFound();
        }


        $revisi = $this->revisiModel->getByLaporan($id);

        $pemeriksaan =
            $this->pemeriksaanModel->getByLaporan($id);

        $template =
            $laporan['template_id'] !== null
                ? $this->templateModel->getById(
                    (int) $laporan['template_id']
                )
                : $this->templateModel->getActiveByType(
                    (string) $laporan['jenis_laporan']
                );


        $canUpload = $this->laporanModel->canUploadReport((string) $laporan['status']);

        $error = null;
        $uploadFormValues = [
            'ringkasan' => '',
            'catatan_revisi' => '',
        ];

        $formAction = url(
    '/dashboard/mahasiswa/laporan/detail/' . $id
);

        /*
        |--------------------------------------------------------------------------
        | Upload Laporan
        |--------------------------------------------------------------------------
        */

        if (
            ($_SERVER['REQUEST_METHOD'] ?? 'GET')
            === 'POST'
        ) {

            $this->validatePost();
            $uploadFormValues = [
                'ringkasan' => trim((string) ($_POST['ringkasan'] ?? '')),
                'catatan_revisi' => trim((string) ($_POST['catatan_revisi'] ?? '')),
            ];

            try {

                if (!$canUpload) {
                    throw new RuntimeException(
                        'Laporan belum dapat diunggah pada status saat ini.'
                    );
                }

                if (mb_strlen($uploadFormValues['ringkasan']) > 5000
                    || mb_strlen($uploadFormValues['catatan_revisi']) > 5000) {
                    throw new InvalidArgumentException('Ringkasan dan catatan revisi maksimal 5.000 karakter.');
                }


                /*
                |--------------------------------------------------------------------------
                | Validasi PDF
                |--------------------------------------------------------------------------
                */

                $file = $this->validateUploadedPdf(true);

                $storedPath =
                    $this->storeUploadedPdf($file);


                global $pdo;

                $pdo->beginTransaction();

                try {

                    $version =
                        $this->revisiModel->nextVersion($id);

                    $ringkasan = $uploadFormValues['ringkasan'] ?: null;
                    $catatanRevisi = $uploadFormValues['catatan_revisi'] ?: null;


                    /*
                    |--------------------------------------------------------------------------
                    | Simpan revisi
                    |--------------------------------------------------------------------------
                    */

                    $this->revisiModel->create(
                        $id,
                        $version,
                        $storedPath,
                        $ringkasan,
                        $catatanRevisi,
                        $userId
                    );


                    /*
                    |--------------------------------------------------------------------------
                    | Ketepatan waktu
                    |--------------------------------------------------------------------------
                    |
                    | Belum dihitung karena deadline laporan
                    | belum ditentukan di aturan bisnis.
                    |
                    */

                    $timing = null;


                    /*
                    |--------------------------------------------------------------------------
                    | Submit
                    |--------------------------------------------------------------------------
                    */

                    if (
                        !$this->laporanModel->submit(
                            $id,
                            $userId,
                            $storedPath,
                            $version,
                            $timing
                        )
                    ) {
                        throw new RuntimeException(
                            'Data laporan tidak dapat diperbarui.'
                        );
                    }


                    $pdo->commit();

                } catch (Throwable $e) {

                    if ($pdo->inTransaction()) {
                        $pdo->rollBack();
                    }

                    $this->deleteStoredFile(
                        $storedPath
                    );

                    throw $e;
                }


                /*
                |--------------------------------------------------------------------------
                | Activity Log
                |--------------------------------------------------------------------------
                */

                $this->aktivitasModel->log(
                    $userId,
                    'Laporan magang diunggah',
                    'Laporan "'
                    . (
                        $laporan['judul']
                        ?? 'Laporan'
                    )
                    . '" berhasil diunggah sebagai versi '
                    . $version
                    . '.',
                    'laporan',
                    'laporan_magang',
                    $id
                );


                $this->redirect(
                    '/dashboard/mahasiswa/laporan/detail/'
                    . $id
                );

            } catch (PDOException $e) {
                error_log('Gagal mengunggah laporan: ' . $e->getMessage());
                $error = 'Laporan belum dapat diunggah. Ringkasan dan catatan tetap tersimpan; silakan coba lagi.';
            } catch (InvalidArgumentException | RuntimeException $e) {
                $error = $e->getMessage();
            } catch (Throwable $e) {
                error_log('Kesalahan internal saat mengunggah laporan: ' . $e->getMessage());
                $error = 'Laporan belum dapat diunggah karena terjadi kesalahan internal.';
            }
        }


        require __DIR__ . '/../../../pages/dashboard/mahasiswa/laporan/detail.php';
    }


    /*
    |--------------------------------------------------------------------------
    | DOWNLOAD TEMPLATE
    |--------------------------------------------------------------------------
    */

    public function downloadTemplate($params = []): void
{
    $userId = $this->userId();

    $id = (int) ($params['id'] ?? 0);

    $laporan = $this->laporanModel->getById(
        $id,
        $userId
    );

    if (!$laporan) {
        $this->notFound();
    }

    /*
     * ------------------------------------------------------------
     * Laporan akhir
     * ------------------------------------------------------------
     *
     * Untuk sementara laporan akhir tetap menggunakan
     * template master karena integrasi otomatis Logbook
     * hanya berlaku untuk laporan mingguan.
     */
    if (
        ($laporan['jenis_laporan'] ?? '')
        !== LaporanMagang::WEEKLY
    ) {
        $templatePath = (string) (
            $laporan['file_template'] ?? ''
        );

        $this->downloadPrivateFile(
            $templatePath,
            'template-' .
            $this->slugFileName(
                (string) $laporan['jenis_laporan']
            )
        );
    }

    /*
     * ------------------------------------------------------------
     * Laporan mingguan
     * ------------------------------------------------------------
     */

    $penempatanId = (int) (
        $laporan['penempatan_id'] ?? 0
    );

    $mingguKe = (int) (
        $laporan['minggu_ke'] ?? 0
    );

    if ($penempatanId < 1 || $mingguKe < 1) {
        throw new RuntimeException(
            'Data penempatan atau minggu laporan tidak valid.'
        );
    }

    /*
     * Cari Logbook minggu yang sesuai.
     */
    $logbookWeeks = $this->logbookModel->getWeeks(
        $penempatanId
    );

    $selectedLogbook = null;

    foreach ($logbookWeeks as $week) {
        if (
            (int) ($week['minggu_ke'] ?? 0)
            === $mingguKe
        ) {
            $selectedLogbook = $week;
            break;
        }
    }

    if (!$selectedLogbook) {
        throw new RuntimeException(
            'Logbook untuk minggu ke-' .
            $mingguKe .
            ' belum tersedia.'
        );
    }

    /*
     * Ambil seluruh kegiatan harian.
     */
    $activities = $this->logbookModel->getDailyEntries(
        (int) $selectedLogbook['id']
    );

    if (!$activities) {
        throw new RuntimeException(
            'Logbook minggu ke-' .
            $mingguKe .
            ' belum memiliki kegiatan.'
        );
    }

    /*
     * Template master.
     */
    $templateRelativePath = (string) (
        $laporan['file_template'] ?? ''
    );

    $templatePath = resolvePrivateStorageFile(
        dirname(__DIR__, 3),
        $templateRelativePath,
        ['storage/templates/laporan']
    );

    if ($templatePath === null) {
        throw new RuntimeException(
            'File template laporan mingguan tidak ditemukan.'
        );
    }

   /*
|--------------------------------------------------------------------------
| TEMPORARY FILE UNTUK HASIL GENERATE
|--------------------------------------------------------------------------
*/

$tempFile = tempnam(
    sys_get_temp_dir(),
    'verify_laporan_'
);

if ($tempFile === false) {
    throw new RuntimeException(
        'File sementara laporan tidak dapat dibuat.'
    );
}

// Tambahkan ekstensi DOCX agar dikenali generator.
$outputPath = $tempFile . '.docx';

if (!unlink($tempFile)) {
    throw new RuntimeException(
        'File sementara tidak dapat dipersiapkan.'
    );
}

/*
|--------------------------------------------------------------------------
| GENERATE DOCX
|--------------------------------------------------------------------------
*/

try {
    LaporanMingguanDocxGenerator::generate(
        $templatePath,
        $outputPath,
        $activities,
        [
            'nama_mahasiswa' => (string) ($laporan['nama_mahasiswa'] ?? ''),
            'nim' => (string) ($laporan['nim'] ?? ''),
            'program_studi' => (string) ($laporan['program_studi'] ?? ''),
            'tempat_magang' => (string) ($laporan['nama_perusahaan'] ?? ''),
            'unit_bagian' => (string) ($laporan['posisi_magang'] ?? ''),
            'dosen_pembimbing' => (string) ($laporan['dosen_pembimbing'] ?? ''),
            'periode_magang' =>
                ($laporan['tanggal_mulai'] ?? '') .
                ' s/d ' .
                ($laporan['tanggal_selesai'] ?? ''),
            'minggu_ke' => $mingguKe,
            'periode_minggu' =>
                ($selectedLogbook['tanggal_mulai'] ?? '') .
                ' s/d ' .
                ($selectedLogbook['tanggal_selesai'] ?? ''),
        ]
    );

    /*
    |--------------------------------------------------------------------------
    | DOWNLOAD DAN HAPUS FILE TEMPORARY
    |--------------------------------------------------------------------------
    */

    $this->downloadPrivateFile(
        $outputPath,
        'laporan-mingguan-minggu-' . $mingguKe,
        true
    );

} catch (Throwable $e) {
    if (is_file($outputPath)) {
        unlink($outputPath);
    }

    throw $e;
}
}


    /*
    |--------------------------------------------------------------------------
    | DOWNLOAD LAPORAN
    |--------------------------------------------------------------------------
    */

    public function downloadRevision($params = []): never
    {
        $userId = $this->userId();
        $revisionId = filter_var($params['id'] ?? null, FILTER_VALIDATE_INT);
        if (!$revisionId || $revisionId < 1) {
            $this->notFound();
        }

        $revision = $this->revisiModel->getByIdForOwner((int) $revisionId, $userId);
        if (!$revision) {
            $this->notFound();
        }

        $versionName = 'laporan-' . ($revision['minggu_ke'] !== null
            ? 'minggu-' . (int) $revision['minggu_ke']
            : 'akhir') . '-versi-' . (int) $revision['nomor_versi'];
        $this->downloadPrivateFile((string) $revision['file_path'], $versionName);
    }

    public function download($params = []): void
    {
        $userId = $this->userId();

        $id = (int) ($params['id'] ?? 0);

        $laporan = $this->laporanModel->getById(
            $id,
            $userId
        );

        if (!$laporan) {
            $this->notFound();
        }


        $path =
            (string) (
                $laporan['file_path']
                ?? ''
            );


        if ($path === '') {

            $latest =
                $this->revisiModel->getLatest($id);

            $path =
                (string) (
                    $latest['file_path']
                    ?? ''
                );
        }


        $this->downloadPrivateFile(
            $path,
            'laporan-'
            . (
                $laporan['minggu_ke'] !== null
                    ? 'minggu-' . (int) $laporan['minggu_ke']
                    : 'akhir'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | VALIDATE UPLOADED PDF
    |--------------------------------------------------------------------------
    */

    private function validateUploadedPdf(
        bool $required
    ): array {

        $file =
            $_FILES['file_laporan']
            ?? [];

        $error =
            (int) (
                $file['error']
                ?? UPLOAD_ERR_NO_FILE
            );


        if (
            $error === UPLOAD_ERR_NO_FILE
        ) {

            if ($required) {
                throw new InvalidArgumentException(
                    'File laporan wajib diunggah.'
                );
            }

            return [];
        }


        if ($error !== UPLOAD_ERR_OK) {
            throw new InvalidArgumentException(
                'File laporan gagal diunggah.'
            );
        }


        if (
            (int) (
                $file['size']
                ?? 0
            ) < 1
        ) {
            throw new InvalidArgumentException(
                'File laporan kosong atau tidak valid.'
            );
        }


        if (
            (int) $file['size']
            > 10 * 1024 * 1024
        ) {
            throw new InvalidArgumentException(
                'Ukuran file laporan maksimal 10 MB.'
            );
        }


        $tmp =
            (string) (
                $file['tmp_name']
                ?? ''
            );


        if (
            $tmp === ''
            || !is_uploaded_file($tmp)
        ) {
            throw new InvalidArgumentException(
                'File unggahan tidak valid.'
            );
        }


        $mime =
            (new finfo(FILEINFO_MIME_TYPE))
            ->file($tmp);

        $extension =
            strtolower(
                pathinfo(
                    (string) (
                        $file['name']
                        ?? ''
                    ),
                    PATHINFO_EXTENSION
                )
            );

        $signature =
            file_get_contents(
                $tmp,
                false,
                null,
                0,
                5
            );


        if (
            $mime !== 'application/pdf'
            || $extension !== 'pdf'
            || $signature !== '%PDF-'
        ) {
            throw new InvalidArgumentException(
                'File laporan harus berupa PDF yang valid.'
            );
        }


        return $file;
    }


    /*
    |--------------------------------------------------------------------------
    | STORE UPLOADED PDF
    |--------------------------------------------------------------------------
    */

    private function storeUploadedPdf(
        array $file
    ): string {

        if (
            !is_dir($this->uploadDirectory)
            && !mkdir(
                $this->uploadDirectory,
                0750,
                true
            )
            && !is_dir($this->uploadDirectory)
        ) {
            throw new RuntimeException(
                'Folder penyimpanan laporan tidak dapat dibuat.'
            );
        }


        $filename =
            bin2hex(
                random_bytes(24)
            )
            . '.pdf';


        $destination =
            $this->uploadDirectory
            . '/'
            . $filename;


        if (
            !move_uploaded_file(
                (string) $file['tmp_name'],
                $destination
            )
        ) {
            throw new RuntimeException(
                'File laporan gagal disimpan.'
            );
        }


        return
            $this->uploadRelativePath
            . '/'
            . $filename;
    }


    /*
    |--------------------------------------------------------------------------
    | DELETE STORED FILE
    |--------------------------------------------------------------------------
    */

    private function deleteStoredFile(
        ?string $relativePath
    ): void {

        if (
            !$relativePath
            || !str_starts_with(
                $relativePath,
                $this->uploadRelativePath . '/'
            )
        ) {
            return;
        }


        $base =
            realpath(
                $this->uploadDirectory
            );

        $file =
            realpath(
                dirname(__DIR__, 3)
                . '/'
                . $relativePath
            );


        if (
            $base !== false
            && $file !== false
            && str_starts_with(
                $file,
                $base . DIRECTORY_SEPARATOR
            )
            && is_file($file)
        ) {
            @unlink($file);
        }
    }


    /*
    |--------------------------------------------------------------------------
    | DOWNLOAD PRIVATE FILE
    |--------------------------------------------------------------------------
    */

    private function downloadPrivateFile(
        string $relativePath,
        string $downloadName,
        bool $deleteAfterDownload = false
    ): never {

        if ($deleteAfterDownload) {
            $file = realpath($relativePath);
            $tempDirectory = realpath(sys_get_temp_dir());
        
            if (
                $file === false
                || $tempDirectory === false
                || !is_file($file)
                || !str_starts_with(
                    $file,
                    $tempDirectory . DIRECTORY_SEPARATOR
                )
                || !str_starts_with(
                    basename($file),
                    'verify_laporan_'
                )
            ) {
                $this->notFound();
            }
        } else {
            $file = resolvePrivateStorageFile(
                dirname(__DIR__, 3),
                $relativePath,
                ['storage/laporan', 'storage/templates/laporan']
            );
        
            if ($file === null) {
                $this->notFound();
            }
        }


        $mime =
            (new finfo(FILEINFO_MIME_TYPE))
            ->file($file);


        /*
        |--------------------------------------------------------------------------
        | Template DOCX juga perlu bisa didownload
        |--------------------------------------------------------------------------
        |
        | Sebelumnya method ini hanya menerima PDF.
        | Karena template kita berupa DOCX, kita izinkan PDF dan DOCX.
        |
        */

        $extension =
            strtolower(
                pathinfo(
                    $file,
                    PATHINFO_EXTENSION
                )
            );


        $allowed = [
            'pdf' => 'application/pdf',

            'docx' =>
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ];


        if (
            !isset($allowed[$extension])
            || $mime !== $allowed[$extension]
        ) {
            http_response_code(415);
            exit('File tidak valid.');
        }


        $downloadFilename =
            $this->slugFileName(
                $downloadName
            )
            . '.'
            . $extension;


        header(
            'Content-Type: '
            . $allowed[$extension]
        );

        header(
            'Content-Disposition: attachment; filename="'
            . $downloadFilename
            . '"'
        );

        header(
            'Content-Length: '
            . filesize($file)
        );

        header(
            'X-Content-Type-Options: nosniff'
        );


        readfile($file);

if ($deleteAfterDownload && is_file($file)) {
    unlink($file);
}

exit;
    }


    /*
    |--------------------------------------------------------------------------
    | SLUG FILE NAME
    |--------------------------------------------------------------------------
    */

    private function slugFileName(
        string $value
    ): string {

        $value =
            preg_replace(
                '/[^a-zA-Z0-9\_-]+/',
                '-',
                $value
            )
            ?: 'laporan';


        return trim(
            $value,
            '-_'
        ) ?: 'laporan';
    }
}