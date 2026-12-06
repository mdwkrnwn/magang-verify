
<?php
$active = 'monitoring';
$status = (string) ($placement['status_penempatan'] ?? '');
$weeks = is_array($weeks ?? null) ? $weeks : [];
$logbookSummary = $logbookSummary ?? [];
$verificationSummary = $verificationSummary ?? ['sertifikat' => [], 'portofolio' => []];
$assessment = is_array($assessment ?? null) ? $assessment : null;

$assessmentLabels = [
    'draft' => 'Draft',
    'diajukan' => 'Diajukan',
    'disetujui' => 'Disetujui',
    'perlu_revisi' => 'Perlu revisi',
];

$certificateLabels = [
    'belum_terverifikasi' => 'Belum terverifikasi',
    'dalam_peninjauan' => 'Dalam peninjauan',
    'terverifikasi' => 'Terverifikasi',
    'ditolak' => 'Ditolak',
];

$portfolioLabels = [
    'belum_diverifikasi' => 'Belum diverifikasi',
    'terverifikasi' => 'Terverifikasi',
    'ditolak' => 'Ditolak',
    'perlu_perbaikan' => 'Perlu perbaikan',
];

$assessmentStageReached = in_array($status, ['menunggu_penilaian', 'selesai'], true);

$timeline = [
    [
        'title' => 'Penempatan ditetapkan',
        'date' => !empty($placement['tanggal_penetapan'])
            ? date('d M Y', strtotime((string) $placement['tanggal_penetapan']))
            : 'Tanggal penetapan tidak tersedia',
        'done' => true,
    ],
    [
        'title' => 'Periode pelaksanaan',
        'date' => date('d M Y', strtotime((string) $placement['tanggal_mulai'])) . ' – ' . date('d M Y', strtotime((string) $placement['tanggal_selesai'])),
        'done' => in_array($status, ['berlangsung', 'menunggu_penilaian', 'selesai'], true),
    ],
    [
        'title' => 'Tahap penilaian',
        'date' => $assessmentStageReached ? 'Penempatan telah memasuki tahap penilaian' : 'Belum memasuki tahap penilaian',
        'done' => $assessmentStageReached,
    ],
    [
        'title' => 'Penyelesaian magang',
        'date' => $status === 'selesai' ? 'Penempatan berstatus selesai' : 'Belum berstatus selesai',
        'done' => $status === 'selesai',
    ],
];
?>

<!DOCTYPE html>
<html lang="id">

<?php include __DIR__ . '/../../../../components/dashboard/dosen/Head.php'; ?>

<body class="bg-slate-50 font-[Poppins] text-gray-900 overflow-x-hidden">

<?php include __DIR__ . '/../../../../components/dashboard/dosen/Sidebar.php'; ?>
<?php include __DIR__ . '/../../../../components/dashboard/shared/Header.php'; ?>

<main class="min-h-screen pt-20 bg-slate-50 lg:ml-64">
    <div class="px-4 py-6 mx-auto sm:px-6 sm:py-8 lg:px-8 max-w-8xl">

        <!-- Tombol Kembali -->
        <a href="<?= e(url('/dashboard/dosen/monitoring')) ?>"
            class="inline-flex items-center gap-2 mb-5 text-sm font-medium text-blue-700 hover:text-blue-800">

            <svg xmlns="http://www.w3.org/2000/svg"
                class="w-4 h-4 shrink-0"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
                aria-hidden="true">
                <path d="m12 19-7-7 7-7"/>
                <path d="M19 12H5"/>
            </svg>

            Kembali ke monitoring
        </a>

        <!-- Informasi Penempatan -->
        <section class="p-5 mb-5 bg-white border shadow-sm border-slate-100 rounded-2xl sm:p-7">
            <div class="flex flex-col gap-5 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <p class="text-sm font-semibold text-blue-700">Detail Monitoring</p>

                    <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                        <?= e((string) $placement['mahasiswa_nama']) ?>
                    </h1>

                    <p class="mt-2 text-sm text-slate-500">
                        NIM <?= e((string) ($placement['nim'] ?: '-')) ?>
                        ·
                        <?= e((string) ($placement['program_studi'] ?: 'Program studi tidak tersedia')) ?>
                    </p>

                    <p class="mt-3 text-sm font-medium text-slate-700">
                        <?= e((string) $placement['nama_perusahaan']) ?>
                        ·
                        <?= e((string) $placement['judul']) ?>
                    </p>
                </div>

                <div class="flex flex-wrap gap-2">
                    <span class="inline-flex items-center px-3 py-1.5 text-xs font-semibold text-blue-800 bg-blue-50 rounded-full">
                        <?= e((string) $placement['status_label']) ?>
                    </span>
                </div>
            </div>

            <dl class="grid grid-cols-1 gap-4 pt-5 mt-5 border-t border-slate-100 sm:grid-cols-3">
                <div>
                    <dt class="text-xs font-medium text-slate-500">Periode magang</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-800">
                        <?= e(date('d M Y', strtotime((string) $placement['tanggal_mulai']))) ?>
                        –
                        <?= e(date('d M Y', strtotime((string) $placement['tanggal_selesai']))) ?>
                    </dd>
                </div>

                <div>
                    <dt class="text-xs font-medium text-slate-500">Lokasi perusahaan</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-800">
                        <?= e((string) ($placement['lokasi_perusahaan'] ?: 'Tidak tersedia')) ?>
                    </dd>
                </div>

                <div>
                    <dt class="text-xs font-medium text-slate-500">Status penempatan</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-800">
                        <?= e((string) $placement['status_label']) ?>
                    </dd>
                </div>
            </dl>
        </section>

        <!-- Timeline Magang -->
        <section class="p-5 mb-5 bg-white border shadow-sm border-slate-100 rounded-2xl sm:p-6">
            <div>
                <h2 class="text-lg font-semibold text-slate-900">Timeline magang</h2>
                <p class="mt-1 text-sm text-slate-500">
                    Perkembangan berdasarkan tanggal dan status penempatan yang tercatat.
                </p>
            </div>

            <ol class="grid grid-cols-1 gap-4 mt-5 md:grid-cols-4">
                <?php foreach ($timeline as $index => $step): ?>
                    <li class="relative p-4 border rounded-xl <?= $step['done'] ? 'border-blue-100 bg-blue-50/60' : 'border-slate-100 bg-slate-50' ?>">
                        <div class="flex items-center gap-2">
                            <span class="flex items-center justify-center w-6 h-6 text-xs font-bold rounded-full <?= $step['done'] ? 'text-white bg-blue-600' : 'text-slate-500 bg-white border border-slate-200' ?>">
                                <?= e((string) ($index + 1)) ?>
                            </span>

                            <span class="text-sm font-semibold text-slate-800">
                                <?= e($step['title']) ?>
                            </span>
                        </div>

                        <p class="mt-3 text-xs leading-5 text-slate-600">
                            <?= e($step['date']) ?>
                        </p>
                    </li>
                <?php endforeach; ?>
            </ol>
        </section>

        <!-- Ringkasan Logbook -->
        <section class="p-5 mb-5 bg-white border shadow-sm border-slate-100 rounded-2xl sm:p-6">
            <div class="flex flex-col gap-1 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h2 class="text-lg font-semibold text-slate-900">Ringkasan logbook</h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Progres aktivitas mingguan dan status tanda tangan.
                    </p>
                </div>

                <span class="text-sm font-semibold text-slate-700">
                    <?= e((string) $logbookSummary['hari_terisi']) ?>
                    /
                    <?= e((string) $logbookSummary['hari_total']) ?>
                    hari terisi
                </span>
            </div>

            <div class="grid grid-cols-2 gap-3 mt-4 sm:grid-cols-3 xl:grid-cols-6">
                <?php foreach ([
                    'minggu_total' => 'Minggu',
                    'menunggu_dosen' => 'Menunggu dosen',
                    'disetujui' => 'Disetujui',
                    'ttd_mahasiswa' => 'TTD mahasiswa',
                    'ttd_mitra' => 'TTD mitra',
                    'ttd_dosen' => 'TTD dosen',
                ] as $key => $label): ?>

                    <div class="p-3 border border-slate-100 rounded-xl bg-slate-50">
                        <p class="text-xs text-slate-500"><?= e($label) ?></p>
                        <p class="mt-1 text-lg font-bold text-slate-900">
                            <?= e((string) ($logbookSummary[$key] ?? 0)) ?>
                        </p>
                    </div>

                <?php endforeach; ?>
            </div>

            <?php if ($weeks): ?>
                <div class="mt-5 overflow-x-auto">
                    <table class="w-full min-w-[700px] text-sm">
                        <thead class="text-xs text-left text-slate-500 bg-slate-50">
                            <tr>
                                <th class="px-4 py-3 font-semibold">Minggu</th>
                                <th class="px-4 py-3 font-semibold">Periode</th>
                                <th class="px-4 py-3 font-semibold">Hari</th>
                                <th class="px-4 py-3 font-semibold">Status tanda tangan</th>
                                <th class="px-4 py-3 text-right"></th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">
                            <?php foreach ($weeks as $week): ?>

                                <?php
                                $logbookStatusLabels = [
                                    'draft' => 'Draft',
                                    'menunggu_mitra' => 'Menunggu mitra',
                                    'menunggu_dosen' => 'Menunggu dosen',
                                    'disetujui' => 'Disetujui',
                                    'perlu_revisi' => 'Perlu revisi',
                                    'ditolak' => 'Ditolak',
                                ];

                                $weekStatus = (string) $week['status'];
                                ?>

                                <tr>
                                    <td class="px-4 py-3 font-semibold text-slate-800">
                                        Minggu <?= e((string) $week['minggu_ke']) ?>
                                    </td>

                                    <td class="px-4 py-3 whitespace-nowrap text-slate-600">
                                        <?= e(date('d M Y', strtotime((string) $week['tanggal_mulai']))) ?>
                                        –
                                        <?= e(date('d M Y', strtotime((string) $week['tanggal_selesai']))) ?>
                                    </td>

                                    <td class="px-4 py-3 text-slate-600">
                                        <?= e((string) $week['hari_terisi']) ?>
                                        /
                                        <?= e((string) $week['total_hari']) ?>
                                    </td>

                                    <td class="px-4 py-3">
                                        <div class="flex flex-wrap gap-1.5">
                                            <?php foreach (['mahasiswa' => 'Mhs', 'mitra' => 'Mitra', 'dosen' => 'Dosen'] as $stage => $label): ?>

                                                <?php
                                                $signed = filter_var(
                                                    $week['ttd_' . $stage] ?? false,
                                                    FILTER_VALIDATE_BOOLEAN
                                                );
                                                ?>

                                                <span class="inline-flex items-center gap-1 px-2 py-1 text-[11px] font-medium rounded-md <?= $signed ? 'text-emerald-700 bg-emerald-50' : 'text-slate-500 bg-slate-100' ?>">
                                                    <?= e($label) ?>

                                                    <?php if ($signed): ?>
                                                        <svg xmlns="http://www.w3.org/2000/svg"
                                                            class="w-3.5 h-3.5"
                                                            viewBox="0 0 24 24"
                                                            fill="none"
                                                            stroke="currentColor"
                                                            stroke-width="2.5"
                                                            stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            aria-hidden="true">
                                                            <path d="m5 12 4 4L19 6"/>
                                                        </svg>
                                                    <?php else: ?>
                                                        <span aria-hidden="true">—</span>
                                                    <?php endif; ?>
                                                </span>

                                            <?php endforeach; ?>

                                            <span class="px-2 py-1 text-[11px] font-medium text-slate-600 bg-slate-100 rounded-md">
                                                <?= e($logbookStatusLabels[$weekStatus] ?? ucfirst(str_replace('_', ' ', $weekStatus))) ?>
                                            </span>
                                        </div>
                                    </td>

                                    <td class="px-4 py-3 text-right">
                                        <a href="<?= e(url('/dashboard/dosen/logbook/detail/' . (int) $week['id'])) ?>"
                                            class="text-xs font-semibold text-blue-700 hover:underline">
                                            Buka logbook
                                        </a>
                                    </td>
                                </tr>

                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

            <?php else: ?>
                <p class="p-4 mt-5 text-sm border text-slate-600 bg-slate-50 border-slate-100 rounded-xl">
                    Belum ada logbook pada penempatan ini.
                </p>
            <?php endif; ?>
        </section>

        <!-- Verifikasi Dokumen -->
        <section class="grid grid-cols-1 gap-5 mb-5 lg:grid-cols-2">

            <?php foreach (['sertifikat' => ['Sertifikat', $certificateLabels], 'portofolio' => ['Portofolio', $portfolioLabels]] as $key => [$title, $labels]): ?>

                <?php $statuses = $verificationSummary[$key] ?? []; ?>

                <article class="p-5 bg-white border shadow-sm border-slate-100 rounded-2xl sm:p-6">
                    <h2 class="text-lg font-semibold text-slate-900">
                        Verifikasi <?= e($title) ?>
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Status dokumen mahasiswa dari proses verifikasi yang tercatat.
                    </p>

                    <?php if ($statuses): ?>
                        <ul class="mt-4 space-y-2">
                            <?php foreach ($statuses as $documentStatus => $count): ?>

                                <li class="flex items-center justify-between gap-3 p-3 text-sm border rounded-lg border-slate-100 bg-slate-50">
                                    <span class="text-slate-700">
                                        <?= e($labels[$documentStatus] ?? ucfirst(str_replace('_', ' ', $documentStatus))) ?>
                                    </span>

                                    <span class="font-semibold text-slate-900">
                                        <?= e((string) $count) ?>
                                    </span>
                                </li>

                            <?php endforeach; ?>
                        </ul>

                    <?php else: ?>
                        <p class="p-4 mt-4 text-sm border text-slate-600 bg-slate-50 border-slate-100 rounded-xl">
                            Belum ada <?= e(strtolower($title)) ?> yang tercatat.
                        </p>
                    <?php endif; ?>
                </article>

            <?php endforeach; ?>

        </section>

        <!-- Penilaian Akhir -->
        <section class="p-5 bg-white border shadow-sm border-slate-100 rounded-2xl sm:p-6">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <h2 class="text-lg font-semibold text-slate-900">Penilaian akhir</h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Akses mengikuti status penempatan yang diterima oleh alur penilaian dosen.
                    </p>
                </div>

                <?php if ($assessment !== null): ?>
                    <a href="<?= e(url('/dashboard/dosen/penilaian')) ?>"
                        class="inline-flex items-center justify-center px-4 py-2 text-sm font-semibold text-white bg-blue-600 rounded-xl hover:bg-blue-700">
                        <?= in_array(($assessment['status_penilaian'] ?? ''), ['draft', 'perlu_revisi', ''], true) ? 'Lanjutkan penilaian' : 'Buka halaman penilaian' ?>
                    </a>
                <?php endif; ?>
            </div>

            <?php if ($assessment !== null): ?>

                <?php
                $assessmentStatus = (string) ($assessment['status_penilaian'] ?? '');
                $assessmentStatusLabel = $assessmentLabels[$assessmentStatus] ?? ($assessmentStatus === '' ? 'Belum dinilai' : ucfirst(str_replace('_', ' ', $assessmentStatus)));
                ?>

                <dl class="grid grid-cols-1 gap-4 p-4 mt-4 border border-slate-100 rounded-xl bg-slate-50 sm:grid-cols-3">
                    <div>
                        <dt class="text-xs text-slate-500">Status penilaian</dt>
                        <dd class="mt-1 text-sm font-semibold text-slate-800">
                            <?= e($assessmentStatusLabel) ?>
                        </dd>
                    </div>

                    <div>
                        <dt class="text-xs text-slate-500">Nilai akhir</dt>
                        <dd class="mt-1 text-sm font-semibold text-slate-800">
                            <?= e((string) ($assessment['nilai_akhir'] ?? 'Belum diisi')) ?>
                        </dd>
                    </div>

                    <div>
                        <dt class="text-xs text-slate-500">Tanggal penilaian</dt>
                        <dd class="mt-1 text-sm font-semibold text-slate-800">
                            <?= !empty($assessment['dinilai_pada']) ? e(date('d M Y', strtotime((string) $assessment['dinilai_pada']))) : 'Belum diajukan' ?>
                        </dd>
                    </div>
                </dl>

            <?php else: ?>
                <p class="p-4 mt-4 text-sm border text-slate-600 bg-slate-50 border-slate-100 rounded-xl">
                    Penilaian belum tersedia untuk penempatan ini. Akses akan muncul sesuai status penempatan yang diizinkan alur penilaian.
                </p>
            <?php endif; ?>
        </section>

    </div>
</main>

</body>
</html>
