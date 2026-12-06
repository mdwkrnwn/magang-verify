<?php

declare(strict_types=1);

require_once __DIR__ . '/../models/Logbook.php';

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
    return 'logbook-period-test-token';
}

function renderLogbookView(string $path, array $variables): string
{
    extract($variables, EXTR_SKIP);
    ob_start();
    include $path;

    return (string) ob_get_clean();
}

$logbook = new Logbook();
$cases = [
    ['label' => '2/2', 'start' => '2020-11-14', 'days' => 2, 'filled' => 2, 'show' => false],
    ['label' => '7/7', 'start' => '2020-11-16', 'days' => 7, 'filled' => 7, 'show' => false],
    ['label' => '6/6', 'start' => '2020-11-23', 'days' => 6, 'filled' => 6, 'show' => false],
    ['label' => '5/6', 'start' => '2020-11-23', 'days' => 6, 'filled' => 5, 'show' => true],
];

foreach ($cases as $case) {
    $start = new DateTimeImmutable($case['start']);
    $end = $start->modify('+' . ($case['days'] - 1) . ' days');
    $daily = [];
    for ($i = 0; $i < $case['filled']; $i++) {
        $daily[] = [
            'tanggal' => $start->modify('+' . $i . ' days')->format('Y-m-d'),
            'status_validasi' => 'valid',
        ];
    }

    $completeness = $logbook->getCompleteness([
        'tanggal_mulai' => $start->format('Y-m-d'),
        'tanggal_selesai' => $end->format('Y-m-d'),
        'daily' => $daily,
    ]);

    $indexHtml = renderLogbookView(
        __DIR__ . '/../components/dashboard/mahasiswa/logbook/LogbookContent.php',
        [
            'placement' => [
                'id' => 1,
                'status' => 'berlangsung',
                'nama_perusahaan' => 'Perusahaan Uji',
                'judul' => 'Magang',
                'tanggal_mulai' => $start->format('Y-m-d'),
                'tanggal_selesai' => $end->format('Y-m-d'),
            ],
            'placements' => [],
            'weeks' => [[
                'id' => 1,
                'minggu_ke' => 1,
                'status' => 'draft',
                'tanggal_mulai' => $start->format('Y-m-d'),
                'tanggal_selesai' => $end->format('Y-m-d'),
                'hari_terisi' => $completeness['filled'],
                'total_hari' => $completeness['expected'],
                'validasi_menunggu' => 0,
                'validasi_ditolak' => 0,
            ]],
            'nextWeek' => null,
            'summary' => ['total' => 1, 'disetujui' => 0, 'menunggu' => 0, 'revisi' => 0],
        ]
    );
    $detailHtml = renderLogbookView(
        __DIR__ . '/../pages/dashboard/mahasiswa/logbook/detail.php',
        [
            'week' => [
                'id' => 1,
                'minggu_ke' => 1,
                'status' => 'draft',
                'tanggal_mulai' => $start->format('Y-m-d'),
                'tanggal_selesai' => $end->format('Y-m-d'),
                'nama_perusahaan' => 'Perusahaan Uji',
                'status_label' => 'Draft',
                'completeness' => $completeness,
                'signatures' => [],
                'daily' => [],
                'had_previous_signature' => false,
            ],
            'filledDays' => $completeness['filled'],
        ]
    );

    $indexShowsButton = str_contains($indexHtml, 'Tambah hari');
    $detailShowsButton = str_contains($detailHtml, 'Tambah Hari');
    if (
        $completeness['expected'] !== $case['days']
        || $completeness['filled'] !== $case['filled']
        || $indexShowsButton !== $case['show']
        || $detailShowsButton !== $case['show']
    ) {
        throw new RuntimeException(
            'Logbook period limit failed for ' . $case['label']
            . ' (index: ' . ($indexShowsButton ? 'show' : 'hide')
            . ', detail: ' . ($detailShowsButton ? 'show' : 'hide') . ').'
        );
    }

    fwrite(STDOUT, 'PASS ' . $case['label'] . ': index and detail buttons '
        . ($case['show'] ? 'shown' : 'hidden') . PHP_EOL);
}
