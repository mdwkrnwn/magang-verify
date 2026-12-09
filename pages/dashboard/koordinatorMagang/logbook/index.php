<?php
$base = url('/');
$active = 'logbook';
?>

<!DOCTYPE html>
<html lang="id">

<?php include __DIR__ . '/../../../../components/dashboard/koordinatorMagang/Head.php'; ?>

<body class="overflow-x-hidden bg-slate-50 font-[Poppins] text-gray-900">

    <?php include __DIR__ . '/../../../../components/dashboard/koordinatorMagang/Sidebar.php'; ?>
    <?php include __DIR__ . '/../../../../components/dashboard/shared/Header.php'; ?>

    <main class="min-h-screen pt-20 bg-slate-50 lg:ml-64">
        <div class="mx-auto max-w-[1600px] px-4 py-6 sm:px-6 sm:py-8 lg:px-8">

            <!-- Page Header -->
            <div class="mb-7">
                <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                    Validasi Logbook
                </h1>

                <p class="max-w-3xl mt-2 text-sm leading-6 text-slate-500 sm:text-base">
                    Tinjau pengajuan ketidakhadiran mahasiswa selama pelaksanaan magang
                    dan lakukan validasi berdasarkan alasan serta bukti yang diberikan.
                </p>
            </div>

            <!-- Rekap Antrean per Penempatan -->
            <section class="overflow-hidden bg-white border shadow-sm mb-7 rounded-xl border-slate-200">

                <div class="px-5 py-5 border-b border-slate-100 sm:px-6">
                    <h2 class="font-semibold text-slate-900">
                        Rekap Antrean per Penempatan
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Jumlah hari ketidakhadiran yang masih menunggu validasi.
                    </p>
                </div>

                <?php if (!empty($summaryItems)): ?>

                    <div class="divide-y divide-slate-100">
                        <?php foreach ($summaryItems as $summary): ?>

                            <div class="flex flex-col gap-4 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">

                                <div class="min-w-0">
                                    <h3 class="font-semibold text-slate-900">
                                        <?= e((string) $summary['mahasiswa_nama']) ?>
                                    </h3>

                                    <p class="mt-1 text-sm text-slate-500">
                                        NIM: <?= e((string) $summary['nim']) ?>

                                        <span class="mx-1 text-slate-300">|</span>

                                        <?= e((string) $summary['judul']) ?>

                                        <span class="mx-1 text-slate-300">|</span>

                                        <?= e((string) $summary['nama_perusahaan']) ?>
                                    </p>

                                    <p class="mt-1 text-xs text-slate-400">
                                        Penempatan #<?= e((string) $summary['penempatan_id']) ?>

                                        <span class="mx-1">|</span>

                                        <?= e(ucfirst(str_replace('_', ' ', (string) $summary['status_penempatan']))) ?>
                                    </p>
                                </div>

                                <div class="flex flex-col gap-2 shrink-0 sm:items-end">

                                    <span class="font-semibold text-amber-700">
                                        <?= e((string) $summary['total_hari_menunggu']) ?> hari menunggu
                                    </span>

                                    <div class="flex flex-wrap gap-2 sm:justify-end">
                                        <?php foreach ($summary['minggu_menunggu'] as $week): ?>

                                            <a
                                                href="<?= e(url('/dashboard/koordinator-magang/logbook/detail/' . (int) $week['week_id'])) ?>"
                                                class="inline-flex items-center rounded-md border border-blue-200 px-3 py-1.5 text-xs font-medium text-blue-700 transition hover:bg-blue-50">
                                                Buka Minggu <?= e((string) $week['minggu_ke']) ?>
                                            </a>

                                        <?php endforeach; ?>
                                    </div>

                                </div>
                            </div>

                        <?php endforeach; ?>
                    </div>

                <?php else: ?>

                    <p class="px-5 py-6 text-sm text-slate-500 sm:px-6">
                        Tidak ada penempatan dengan ketidakhadiran yang menunggu validasi.
                    </p>

                <?php endif; ?>

                <!-- Pagination Rekap Antrean -->
                <?php
                $page = $summaryPagination['page'];
                $pages = $summaryPagination['pages'];
                $perPage = $summaryPagination['perPage'];
                $total = $summaryPagination['total'];
                $url = $summaryPagination['url'];

                $label = 'penempatan';
                $showPaginationInfo = true;

                include __DIR__ . '/../../../../components/dashboard/shared/Pagination.php';
                ?>

            </section>


            <!-- Antrean Verifikasi Mingguan -->
            <section class="overflow-hidden bg-white border shadow-sm mb-7 rounded-xl border-slate-200">

                <div class="flex flex-col gap-3 px-5 py-5 border-b border-slate-100 sm:flex-row sm:items-center sm:justify-between sm:px-6">

                    <div class="flex items-start gap-3">

                        <div class="flex items-center justify-center w-10 h-10 rounded-lg shrink-0 bg-emerald-50 text-emerald-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="1.8"
                                    d="m5 12 4 4L19 6" />
                            </svg>
                        </div>

                        <div>
                            <h2 class="font-semibold text-slate-900">
                                Antrean Verifikasi Mingguan
                            </h2>

                            <p class="mt-1 text-sm text-slate-500">
                                Logbook yang telah ditandatangani mahasiswa, mitra, dan dosen pembimbing.
                            </p>
                        </div>

                    </div>

                    <?php if ($verificationPagination['total'] > 0): ?>

                        <span class="inline-flex w-fit items-center rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-medium text-emerald-700">
                            <?= e((string) $verificationPagination['total']) ?> logbook menunggu
                        </span>

                    <?php endif; ?>

                </div>

                <?php if (!empty($verificationItems)): ?>

                    <div class="divide-y divide-slate-100">

                        <?php foreach ($verificationItems as $item): ?>

                            <a
                                href="<?= e(url('/dashboard/koordinator-magang/logbook/detail/' . (int) $item['id'])) ?>"
                                class="block p-5 transition-colors group hover:bg-slate-50/70 sm:px-6">

                                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">

                                    <div class="flex items-start min-w-0 gap-3">

                                        <div class="flex items-center justify-center text-sm font-semibold rounded-full h-11 w-11 shrink-0 bg-emerald-50 text-emerald-700">
                                            <?= e(strtoupper(substr((string) $item['mahasiswa_nama'], 0, 1))) ?>
                                        </div>

                                        <div class="min-w-0">

                                            <h3 class="font-semibold transition text-slate-900 group-hover:text-emerald-600">
                                                <?= e((string) $item['mahasiswa_nama']) ?>
                                            </h3>

                                            <p class="mt-1 text-sm text-slate-500">
                                                NIM: <?= e((string) $item['nim']) ?>
                                            </p>

                                            <div class="flex flex-wrap items-center mt-2 text-xs gap-x-2 gap-y-1 text-slate-500">

                                                <span>
                                                    <?= e((string) $item['nama_perusahaan']) ?>
                                                </span>

                                                <span class="text-slate-300">•</span>

                                                <span>
                                                    <?= e((string) $item['judul']) ?>
                                                </span>

                                                <span class="text-slate-300">•</span>

                                                <span>
                                                    Minggu <?= e((string) $item['minggu_ke']) ?>
                                                </span>

                                            </div>

                                            <p class="mt-1 text-xs text-slate-400">
                                                <?= e(date('d M Y', strtotime((string) $item['tanggal_mulai']))) ?>

                                                –

                                                <?= e(date('d M Y', strtotime((string) $item['tanggal_selesai']))) ?>

                                                <span class="mx-1">|</span>

                                                Revisi ke-<?= e((string) $item['versi_terkini']) ?>
                                            </p>

                                        </div>
                                    </div>

                                    <div class="flex flex-wrap items-center justify-between gap-3 pl-14 lg:justify-end lg:pl-0">

                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-3 py-1.5 text-xs font-medium text-amber-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                            Menunggu verifikasi
                                        </span>

                                        <span class="inline-flex items-center gap-2 text-sm font-medium transition text-emerald-600 group-hover:text-emerald-700">
                                            Periksa Logbook

                                            <svg
                                                class="w-4 h-4 transition-transform group-hover:translate-x-1"
                                                fill="none"
                                                stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="2"
                                                    d="M5 12h14m-6-6 6 6-6 6" />
                                            </svg>
                                        </span>

                                    </div>

                                </div>

                            </a>

                        <?php endforeach; ?>

                    </div>

                <?php else: ?>

                    <div class="px-5 py-16 text-center">

                        <div class="flex items-center justify-center w-12 h-12 mx-auto rounded-full bg-slate-100 text-slate-400">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="1.7"
                                    d="m5 12 4 4L19 6" />
                            </svg>
                        </div>

                        <h3 class="mt-4 text-sm font-semibold text-slate-800">
                            Tidak Ada Logbook Menunggu Verifikasi
                        </h3>

                        <p class="max-w-md mx-auto mt-1 text-sm text-slate-500">
                            Logbook mingguan akan muncul di sini setelah mahasiswa,
                            mitra, dan dosen pembimbing menyelesaikan tanda tangan.
                        </p>

                    </div>

                <?php endif; ?>

                <!-- Pagination Antrean Verifikasi Mingguan -->
                <?php
                $page = $verificationPagination['page'];
                $pages = $verificationPagination['pages'];
                $perPage = $verificationPagination['perPage'];
                $total = $verificationPagination['total'];
                $url = $verificationPagination['url'];

                $label = 'logbook';
                $showPaginationInfo = true;

                include __DIR__ . '/../../../../components/dashboard/shared/Pagination.php';
                ?>

            </section>


            <!-- Antrean Validasi -->
            <section class="overflow-hidden bg-white border shadow-sm rounded-xl border-slate-200">

                <!-- Section Header -->
                <div class="flex flex-col gap-3 px-5 py-5 border-b border-slate-100 sm:flex-row sm:items-center sm:justify-between sm:px-6">

                    <div class="flex items-start gap-3">

                        <div class="flex items-center justify-center w-10 h-10 text-blue-600 rounded-lg shrink-0 bg-blue-50">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="1.8"
                                    d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14H4V6a1 1 0 011-1Z" />
                            </svg>
                        </div>

                        <div>
                            <h2 class="font-semibold text-slate-900">
                                Antrean Validasi
                            </h2>

                            <p class="mt-1 text-sm text-slate-500">
                                Daftar logbook mahasiswa yang memiliki pengajuan ketidakhadiran.
                            </p>
                        </div>

                    </div>

                    <?php if ($validationPagination['total'] > 0): ?>

                        <span class="inline-flex w-fit items-center rounded-full bg-amber-50 px-3 py-1.5 text-xs font-medium text-amber-700">
                            <?= e((string) $validationPagination['total']) ?> mahasiswa
                        </span>

                    <?php endif; ?>

                </div>

                <?php if (!empty($items)): ?>

                    <!-- Queue List -->
                    <div class="divide-y divide-slate-100">

                        <?php foreach ($items as $item): ?>

                            <a
                                href="<?= e(url('/dashboard/koordinator-magang/logbook/detail/' . (int) $item['id'])) ?>"
                                class="block p-5 transition-colors group hover:bg-slate-50/70 sm:px-6">

                                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">

                                    <!-- Student Information -->
                                    <div class="flex items-start min-w-0 gap-3">

                                        <div class="flex items-center justify-center text-sm font-semibold text-blue-700 rounded-full h-11 w-11 shrink-0 bg-blue-50">
                                            <?= e(strtoupper(substr((string) $item['mahasiswa_nama'], 0, 1))) ?>
                                        </div>

                                        <div class="min-w-0">

                                            <h3 class="font-semibold transition text-slate-900 group-hover:text-blue-600">
                                                <?= e((string) $item['mahasiswa_nama']) ?>
                                            </h3>

                                            <p class="mt-1 text-sm text-slate-500">
                                                NIM: <?= e((string) $item['nim']) ?>
                                            </p>

                                            <div class="flex flex-wrap items-center mt-2 text-xs gap-x-2 gap-y-1 text-slate-500">

                                                <span class="inline-flex items-center gap-1.5">
                                                    <svg class="h-3.5 w-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path
                                                            stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            stroke-width="1.8"
                                                            d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14H4V6a1 1 0 011-1Z" />
                                                    </svg>

                                                    Minggu <?= e((string) $item['minggu_ke']) ?>
                                                </span>

                                                <span class="text-slate-300">•</span>

                                                <span>
                                                    <?= e(date('d M Y', strtotime((string) $item['tanggal_mulai']))) ?>

                                                    –

                                                    <?= e(date('d M Y', strtotime((string) $item['tanggal_selesai']))) ?>
                                                </span>

                                            </div>

                                        </div>

                                    </div>

                                    <!-- Validation Status and Action -->
                                    <div class="flex flex-wrap items-center justify-between gap-3 pl-14 lg:justify-end lg:pl-0">

                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-3 py-1.5 text-xs font-medium text-amber-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                            <?= e((string) $item['validasi_menunggu']) ?> hari menunggu
                                        </span>

                                        <span class="inline-flex items-center gap-2 text-sm font-medium text-blue-600 transition group-hover:text-blue-700">
                                            Periksa Pengajuan

                                            <svg
                                                class="w-4 h-4 transition-transform group-hover:translate-x-1"
                                                fill="none"
                                                stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="2"
                                                    d="M5 12h14m-6-6 6 6-6 6" />
                                            </svg>
                                        </span>

                                    </div>

                                </div>

                            </a>

                        <?php endforeach; ?>

                    </div>

                <?php else: ?>

                    <!-- Empty State -->
                    <div class="px-5 py-16 text-center">

                        <div class="flex items-center justify-center w-12 h-12 mx-auto rounded-full bg-slate-100 text-slate-400">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="1.7"
                                    d="m5 12 4 4L19 6" />
                            </svg>
                        </div>

                        <h3 class="mt-4 text-sm font-semibold text-slate-800">
                            Tidak Ada Pengajuan Menunggu Validasi
                        </h3>

                        <p class="max-w-md mx-auto mt-1 text-sm text-slate-500">
                            Saat ini tidak ada ketidakhadiran mahasiswa yang perlu ditinjau.
                            Pengajuan baru akan muncul di sini setelah mahasiswa mengirimkannya.
                        </p>

                    </div>

                <?php endif; ?>

                <!-- Pagination Antrean Validasi -->
                <?php
                $page = $validationPagination['page'];
                $pages = $validationPagination['pages'];
                $perPage = $validationPagination['perPage'];
                $total = $validationPagination['total'];
                $url = $validationPagination['url'];

                $label = 'antrean validasi';
                $showPaginationInfo = true;

                include __DIR__ . '/../../../../components/dashboard/shared/Pagination.php';
                ?>

            </section>

            <?php include __DIR__ . '/../../../../components/dashboard/koordinatorMagang/Footer.php'; ?>

        </div>
    </main>

    <?php include __DIR__ . '/../../../../components/dashboard/koordinatorMagang/Script.php'; ?>

</body>

</html>