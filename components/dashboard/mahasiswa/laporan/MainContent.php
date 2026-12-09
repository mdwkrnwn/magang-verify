<main class="lg:ml-64 pt-20 min-h-screen">
    <?php
    $creationOptions = is_array($creationOptions ?? null) ? $creationOptions : [];
    $availableTypes = $creationOptions['available_types'] ?? [];
    $actionableReports = $creationOptions['actionable_reports'] ?? [];
    $reportStatusLabels = [
        'draft' => 'Draft',
        'diajukan' => 'Menunggu Pemeriksaan Dosen',
        'diperiksa_dosen' => 'Menunggu Verifikasi Koordinator',
        'perlu_revisi' => 'Perlu Revisi',
        'menunggu_verifikasi' => 'Menunggu Verifikasi',
        'terverifikasi' => 'Terverifikasi',
        'ditolak' => 'Ditolak',
    ];
    ?>
    <div class="max-w-8xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between mb-8">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Laporan Magang</h1>
                <p class="mt-1 text-sm text-gray-500">Kelola laporan mingguan dan laporan akhir magang.</p>
            </div>
            <?php if ($placement && $availableTypes): ?>
                <a href="<?= url('/dashboard/mahasiswa/laporan/tambah?penempatan=' . (int) $placement['id']) ?>"
                    class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
                    + Buat Laporan
                </a>
            <?php elseif ($placement && $actionableReports): ?>
                <?php
                $actionableReport = $actionableReports[0];
                $actionLabel = match ($actionableReport['status'] ?? '') {
                    'draft' => 'Lanjutkan Draft',
                    'perlu_revisi', 'ditolak' => 'Lanjutkan Revisi',
                    default => 'Lanjutkan Laporan',
                };
                ?>
                <a href="<?= url('/dashboard/mahasiswa/laporan/detail/' . (int) $actionableReport['id']) ?>"
                    class="inline-flex items-center justify-center rounded-xl border border-blue-200 bg-white px-4 py-2.5 text-sm font-semibold text-blue-700 hover:bg-blue-50">
                    <?= e($actionLabel) ?>
                </a>
            <?php endif; ?>
        </div>

        <?php if (!$placement): ?>
            <div class="rounded-2xl border border-dashed border-gray-300 bg-white p-8 text-center shadow-sm">

                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                    <svg
                        class="h-7 w-7"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                        aria-hidden="true">
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.8"
                            d="M3 7.5A2.5 2.5 0 015.5 5h3l2 2h8A2.5 2.5 0 0121 9.5v8a2.5 2.5 0 01-2.5 2.5h-13A2.5 2.5 0 013 17.5v-10z" />
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.8"
                            d="M8 13h8m-4-4v8" />
                    </svg>
                </div>

                <h2 class="mt-4 font-semibold text-gray-900">
                    Belum ada penempatan magang
                </h2>

                <p class="mt-2 text-sm text-gray-500">
                    Laporan magang akan tersedia setelah kamu memiliki penempatan magang.
                </p>
            </div>
        <?php else: ?>
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm mb-6">
                <div class="flex flex-col gap-2 sm:flex-row sm:it       ms-center sm:justify-between">
                    <div>
                        <p class="text-xs uppercase tracking-wide text-gray-400">Penempatan</p>
                        <h2 class="mt-1 font-semibold text-gray-900"><?= e($placement['judul'] ?? '-') ?></h2>
                        <p class="text-sm text-gray-500"><?= e($placement['nama_perusahaan'] ?? '-') ?></p>
                    </div>
                    <div class="text-sm text-gray-500">
                        <?= e($placement['tanggal_mulai'] ?? '-') ?> — <?= e($placement['tanggal_selesai'] ?? '-') ?>
                    </div>
                </div>
            </div>

            <?php
            $requiredWeeks = $creationOptions['required_week_numbers'] ?? [];
            $missingWeeks = $creationOptions['weekly_missing_numbers'] ?? [];
            $unverifiedWeeks = $creationOptions['weekly_unverified_numbers'] ?? [];
            $finalReport = $creationOptions['final_report'] ?? null;
            $templateUnavailableTypes = $creationOptions['template_unavailable_types'] ?? [];
            ?>
            <section class="mb-6 grid gap-4 sm:grid-cols-2">
                <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">Progres Laporan Mingguan</p>
                    <p class="mt-2 text-lg font-bold text-gray-900">
                        <?= (int) ($creationOptions['weekly_verified_count'] ?? 0) ?>/<?= count($requiredWeeks) ?> terverifikasi
                    </p>
                    <?php if ($missingWeeks): ?>
                        <p class="mt-2 text-xs leading-5 text-amber-700">
                            Belum dibuat: Minggu ke-<?= e(implode(', Minggu ke-', $missingWeeks)) ?>.
                        </p>
                    <?php endif; ?>
                    <?php if ($unverifiedWeeks): ?>
                        <p class="mt-1 text-xs leading-5 text-amber-700">
                            Belum terverifikasi: Minggu ke-<?= e(implode(', Minggu ke-', $unverifiedWeeks)) ?>.
                        </p>
                    <?php endif; ?>
                    <?php if (!$requiredWeeks): ?>
                        <p class="mt-2 text-xs text-gray-500">Jadwal laporan mingguan belum dapat ditentukan dari periode penempatan.</p>
                    <?php endif; ?>
                </div>
                <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">Progres Laporan Akhir</p>
                    <?php if ($finalReport): ?>
                        <p class="mt-2 text-lg font-bold text-gray-900">
                            <?= e($reportStatusLabels[$finalReport['status'] ?? ''] ?? 'Status tidak diketahui') ?>
                        </p>
                    <?php else: ?>
                        <p class="mt-2 text-lg font-bold text-gray-900">Belum dibuat</p>
                        <?php if (in_array(LaporanMagang::FINAL, $templateUnavailableTypes, true)): ?>
                            <p class="mt-2 text-xs leading-5 text-amber-700">Template laporan akhir belum tersedia.</p>
                        <?php elseif (empty($creationOptions['final_available'])): ?>
                            <p class="mt-2 text-xs leading-5 text-gray-500">
                                Laporan akhir tersedia setelah semua laporan mingguan terverifikasi.
                            </p>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </section>

            <?php if (!$reports): ?>
                <div class="rounded-2xl border border-dashed border-gray-300 bg-white p-8 text-center shadow-sm">
                    <h2 class="font-semibold text-gray-900">Belum ada laporan</h2>
                    <p class="mt-2 text-sm text-gray-500">
                        <?php if (in_array(LaporanMagang::WEEKLY, $availableTypes, true)): ?>
                            Buat laporan mingguan dari Logbook yang tersedia. Laporan akhir dapat dibuat setelah seluruh minggu terverifikasi.
                        <?php elseif (in_array(LaporanMagang::FINAL, $templateUnavailableTypes, true)): ?>
                            Seluruh laporan mingguan siap, tetapi template laporan akhir belum tersedia.
                        <?php elseif ($templateUnavailableTypes): ?>
                            Template laporan mingguan untuk penempatan ini belum tersedia.
                        <?php elseif (!empty($creationOptions['final_available'])): ?>
                            Seluruh laporan mingguan telah terverifikasi. Laporan akhir dapat dibuat menggunakan template yang tersedia.
                        <?php else: ?>
                            Belum ada laporan yang dapat dibuat untuk penempatan ini. Lengkapi Logbook mingguan sesuai jadwal magang.
                        <?php endif; ?>
                    </p>
                </div>
            <?php else: ?>
                <div class="space-y-4">
                    <?php foreach ($reports as $report): ?>
                        <?php
                        $isWeekly = ($report['jenis_laporan'] ?? '') === 'laporan_mingguan';
                        $status = (string) ($report['status'] ?? 'draft');
                        $statusLabel = $reportStatusLabels[$status] ?? ucfirst(str_replace('_', ' ', $status));
                        ?>
                        <a href="<?= url('/dashboard/mahasiswa/laporan/detail/' . (int) $report['id']) ?>"
                            class="block rounded-2xl border border-gray-200 bg-white p-5 shadow-sm hover:border-blue-300 hover:shadow-md transition">
                            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                                <div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="rounded-full bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-600">
                                            <?= $isWeekly ? 'Laporan Mingguan' : 'Laporan Akhir' ?>
                                        </span>
                                        <?php if ($isWeekly): ?>
                                            <span class="text-xs text-gray-500">Minggu ke-<?= (int) $report['minggu_ke'] ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <h3 class="mt-2 font-semibold text-gray-900"><?= e($report['judul']) ?></h3>
                                    <p class="mt-1 text-xs text-gray-500">Versi <?= (int) $report['versi_terkini'] ?></p>
                                </div>
                                <span class="inline-flex w-fit rounded-full bg-gray-100 px-3 py-1.5 text-xs font-semibold text-gray-700">
                                    <?= e($statusLabel) ?>
                                </span>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</main>