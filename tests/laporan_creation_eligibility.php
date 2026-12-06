<?php

declare(strict_types=1);

require_once __DIR__ . '/../models/LaporanMagang.php';

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function url(string $path = ''): string
{
    return $path;
}

function csrfToken(): string
{
    return 'laporan-eligibility-test-token';
}

function renderReportView(string $path, array $variables): string
{
    extract($variables, EXTR_SKIP);
    ob_start();
    include $path;

    return (string) ob_get_clean();
}

function expectReportCondition(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

$model = new LaporanMagang();
$placement = [
    'id' => 10,
    'tanggal_mulai' => '2026-10-12',
    'tanggal_selesai' => '2026-10-31',
];
$logbookWeeks = [
    ['id' => 21, 'minggu_ke' => 1, 'tanggal_mulai' => '2026-10-12', 'tanggal_selesai' => '2026-10-18', 'hari_terisi' => 5],
    ['id' => 22, 'minggu_ke' => 2, 'tanggal_mulai' => '2026-10-19', 'tanggal_selesai' => '2026-10-25', 'hari_terisi' => 5],
    ['id' => 23, 'minggu_ke' => 3, 'tanggal_mulai' => '2026-10-26', 'tanggal_selesai' => '2026-10-31', 'hari_terisi' => 5],
];

$weeklyReport = static fn(int $id, int $week, string $status, int $placementId = 10): array => [
    'id' => $id,
    'penempatan_id' => $placementId,
    'jenis_laporan' => LaporanMagang::WEEKLY,
    'minggu_ke' => $week,
    'judul' => 'Laporan Minggu ' . $week,
    'versi_terkini' => 1,
    'status' => $status,
];
$finalReport = static fn(int $id, string $status, int $placementId = 10): array => [
    'id' => $id,
    'penempatan_id' => $placementId,
    'jenis_laporan' => LaporanMagang::FINAL,
    'minggu_ke' => null,
    'judul' => 'Laporan Akhir',
    'versi_terkini' => 1,
    'status' => $status,
];

expectReportCondition(
    $model->getRequiredWeeklyNumbers($placement) === [1, 2, 3],
    'The required report weeks must follow the placement period schedule.'
);

$weekOneCreated = $model->getCreationOptions(
    $placement,
    [$weeklyReport(31, 1, LaporanMagang::DRAFT)],
    $logbookWeeks
);
expectReportCondition(
    $weekOneCreated['available_week_numbers'] === [2, 3],
    'A created weekly report must remove only its week from the dropdown.'
);

$weekOneDraft = $model->getCreationOptions(
    $placement,
    [$weeklyReport(32, 1, LaporanMagang::DRAFT)],
    $logbookWeeks
);
expectReportCondition(
    !in_array(1, $weekOneDraft['available_week_numbers'], true),
    'A draft report must prevent a second report for the same week.'
);

$existingStatuses = [
    LaporanMagang::DRAFT,
    LaporanMagang::SUBMITTED,
    LaporanMagang::REVIEWED_BY_LECTURER,
    LaporanMagang::NEEDS_REVISION,
    LaporanMagang::WAITING_VERIFICATION,
    LaporanMagang::VERIFIED,
    LaporanMagang::REJECTED,
];
foreach ($existingStatuses as $status) {
    $statusOptions = $model->getCreationOptions(
        $placement,
        [$weeklyReport(34, 1, $status)],
        $logbookWeeks
    );
    expectReportCondition(
        !in_array(1, $statusOptions['available_week_numbers'], true),
        'An existing report with status ' . $status . ' must block a duplicate week.'
    );
}

$weekOneRejected = $model->getCreationOptions(
    $placement,
    [$weeklyReport(33, 1, LaporanMagang::REJECTED)],
    $logbookWeeks
);
expectReportCondition(
    !in_array(1, $weekOneRejected['available_week_numbers'], true)
        && (int) $weekOneRejected['actionable_reports'][0]['id'] === 33
        && $model->canUploadReport(LaporanMagang::REJECTED),
    'A rejected report must be revised rather than recreated.'
);

$waitingReports = [
    $weeklyReport(41, 1, LaporanMagang::WAITING_VERIFICATION),
    $weeklyReport(42, 2, LaporanMagang::WAITING_VERIFICATION),
    $weeklyReport(43, 3, LaporanMagang::WAITING_VERIFICATION),
];
$waiting = $model->getCreationOptions($placement, $waitingReports, $logbookWeeks);
expectReportCondition(
    !$waiting['final_available'] && !in_array(LaporanMagang::FINAL, $waiting['available_types'], true),
    'The final report must remain unavailable while weekly reports await verification.'
);

$verifiedReports = [
    $weeklyReport(51, 1, LaporanMagang::VERIFIED),
    $weeklyReport(52, 2, LaporanMagang::VERIFIED),
    $weeklyReport(53, 3, LaporanMagang::VERIFIED),
];
$allWeeklyVerified = $model->getCreationOptions($placement, $verifiedReports, $logbookWeeks);
expectReportCondition(
    $allWeeklyVerified['final_available']
        && in_array(LaporanMagang::FINAL, $allWeeklyVerified['available_types'], true),
    'The final report must become available after all required weekly reports are verified.'
);
$futurePlacement = [
    'id' => 10,
    'tanggal_mulai' => '2027-01-04',
    'tanggal_selesai' => '2027-01-10',
];
$futureWeeklyVerified = $model->getCreationOptions(
    $futurePlacement,
    [$weeklyReport(56, 1, LaporanMagang::VERIFIED)],
    [['minggu_ke' => 1, 'hari_terisi' => 1]]
);
expectReportCondition(
    $futureWeeklyVerified['final_available'],
    'Final eligibility must follow weekly completion rather than a separate end-date gate.'
);

$finalAlreadyCreated = $model->getCreationOptions(
    $placement,
    [...$verifiedReports, $finalReport(54, LaporanMagang::DRAFT)],
    $logbookWeeks
);
expectReportCondition(
    !$finalAlreadyCreated['final_available'],
    'An existing final report must block a second final report.'
);

$allReportsVerified = $model->getCreationOptions(
    $placement,
    [...$verifiedReports, $finalReport(55, LaporanMagang::VERIFIED)],
    $logbookWeeks
);
expectReportCondition(
    $allReportsVerified['available_types'] === []
        && $allReportsVerified['actionable_reports'] === [],
    'No create or continuation action should remain after all reports are verified.'
);

$otherPlacementReports = $model->getCreationOptions(
    $placement,
    [$weeklyReport(61, 1, LaporanMagang::DRAFT, 99)],
    $logbookWeeks
);
expectReportCondition(
    $otherPlacementReports['available_week_numbers'] === [1, 2, 3],
    'Reports from another placement must not affect the selected placement.'
);

$weeklyForm = renderReportView(
    __DIR__ . '/../pages/dashboard/mahasiswa/laporan/form.php',
    [
        'placement' => $placement,
        'templates' => [],
        'logbookWeeks' => $logbookWeeks,
        'availableTypes' => [LaporanMagang::WEEKLY],
        'availableWeekNumbers' => [2, 3],
        'creationOptions' => $weekOneCreated,
        'finalAvailable' => false,
        'form' => ['jenis_laporan' => LaporanMagang::WEEKLY, 'minggu_ke' => '2', 'judul' => ''],
        'error' => null,
        'selectedLogbook' => $logbookWeeks[1],
        'selectedWeek' => 2,
        'weeklyActivities' => [['tanggal' => '2026-10-20', 'kegiatan' => 'Aktivitas uji', 'status_kehadiran' => 'hadir']],
    ]
);
preg_match('/<select\s+id="minggu-ke".*?<\/select>/s', $weeklyForm, $weeklySelect);
expectReportCondition(
    isset($weeklySelect[0])
        && str_contains($weeklySelect[0], 'value="2"')
        && str_contains($weeklySelect[0], 'value="3"')
        && !str_contains($weeklySelect[0], 'value="1"'),
    'The weekly form dropdown must show only unreported weeks.'
);
preg_match('/<select[^>]*id="jenis-laporan".*?<\/select>/s', $weeklyForm, $weeklyTypeSelect);
expectReportCondition(
    isset($weeklyTypeSelect[0])
        && str_contains($weeklyTypeSelect[0], 'value="' . LaporanMagang::WEEKLY . '"')
        && !str_contains($weeklyTypeSelect[0], 'value="' . LaporanMagang::FINAL . '"')
        && str_contains($weeklyForm, '?penempatan=10'),
    'The form must show available report types and preserve the selected placement on POST.'
);

$finalForm = renderReportView(
    __DIR__ . '/../pages/dashboard/mahasiswa/laporan/form.php',
    [
        'placement' => $placement,
        'templates' => [],
        'logbookWeeks' => $logbookWeeks,
        'availableTypes' => [LaporanMagang::FINAL],
        'availableWeekNumbers' => [],
        'creationOptions' => $allWeeklyVerified,
        'finalAvailable' => true,
        'form' => ['jenis_laporan' => LaporanMagang::FINAL, 'minggu_ke' => '', 'judul' => ''],
        'error' => null,
        'selectedLogbook' => null,
        'selectedWeek' => 0,
        'weeklyActivities' => [],
    ]
);
preg_match('/<select[^>]*id="jenis-laporan".*?<\/select>/s', $finalForm, $finalTypeSelect);
expectReportCondition(
    isset($finalTypeSelect[0])
        && str_contains($finalTypeSelect[0], 'value="' . LaporanMagang::FINAL . '"')
        && !str_contains($finalTypeSelect[0], 'value="' . LaporanMagang::WEEKLY . '"'),
    'The final report option must be shown only when its requirements are met.'
);

$unavailableForm = renderReportView(
    __DIR__ . '/../pages/dashboard/mahasiswa/laporan/form.php',
    [
        'placement' => $placement,
        'templates' => [],
        'logbookWeeks' => $logbookWeeks,
        'availableTypes' => [],
        'availableWeekNumbers' => [],
        'creationOptions' => $waiting,
        'finalAvailable' => false,
        'form' => ['jenis_laporan' => '', 'minggu_ke' => '', 'judul' => ''],
        'error' => null,
        'selectedLogbook' => null,
        'selectedWeek' => 0,
        'weeklyActivities' => [],
    ]
);
expectReportCondition(
    !str_contains($unavailableForm, 'action="/dashboard/mahasiswa/laporan/tambah?penempatan=10"')
        && str_contains($unavailableForm, 'Tunggu verifikasi laporan mingguan'),
    'The form must explain why no new report can be created.'
);

$indexHtml = renderReportView(
    __DIR__ . '/../components/dashboard/mahasiswa/laporan/MainContent.php',
    [
        'placement' => $placement,
        'reports' => [...$verifiedReports, $finalReport(55, LaporanMagang::VERIFIED)],
        'creationOptions' => $allReportsVerified,
    ]
);
expectReportCondition(
    !str_contains($indexHtml, '+ Buat Laporan'),
    'The index must hide the create button after all reports are verified.'
);

$finalCreationIndex = renderReportView(
    __DIR__ . '/../components/dashboard/mahasiswa/laporan/MainContent.php',
    [
        'placement' => $placement,
        'reports' => $verifiedReports,
        'creationOptions' => $allWeeklyVerified,
    ]
);
expectReportCondition(
    str_contains($finalCreationIndex, '+ Buat Laporan'),
    'The index must offer report creation when the final report is eligible.'
);

$drafts = [
    $weeklyReport(71, 1, LaporanMagang::DRAFT),
    $weeklyReport(72, 2, LaporanMagang::DRAFT),
    $weeklyReport(73, 3, LaporanMagang::DRAFT),
];
$draftOptions = $model->getCreationOptions($placement, $drafts, $logbookWeeks);
$draftIndex = renderReportView(
    __DIR__ . '/../components/dashboard/mahasiswa/laporan/MainContent.php',
    [
        'placement' => $placement,
        'reports' => $drafts,
        'creationOptions' => $draftOptions,
    ]
);
expectReportCondition(
    !str_contains($draftIndex, '+ Buat Laporan')
        && str_contains($draftIndex, 'Lanjutkan Draft'),
    'The index must link to an existing draft instead of offering a duplicate report.'
);

$waitingIndex = renderReportView(
    __DIR__ . '/../components/dashboard/mahasiswa/laporan/MainContent.php',
    [
        'placement' => $placement,
        'reports' => $waitingReports,
        'creationOptions' => $waiting,
    ]
);
expectReportCondition(
    !str_contains($waitingIndex, '+ Buat Laporan')
        && !str_contains($waitingIndex, 'Lanjutkan'),
    'The index must not offer actions when all reports are merely awaiting verification.'
);

fwrite(STDOUT, "Laporan creation eligibility checks passed (scenarios 1-8 and view dropdowns).\n");
