<section class="overflow-hidden bg-white border shadow-sm border-slate-100 rounded-2xl">
    <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100">
        <div>
            <h2 class="font-semibold text-slate-900">Logbook Mahasiswa Bimbingan</h2>
            <p class="mt-1 text-xs text-slate-500">Status berdasarkan tahapan tanda tangan logbook.</p>
        </div>
        <span class="hidden px-3 py-1 text-xs font-medium text-blue-600 rounded-full bg-blue-50 sm:inline-flex">
            <?= e($total ?? 0) ?> Menunggu
        </span>
    </div>

    <div class="divide-y divide-slate-100">
        <?php foreach (($items ?? []) as $item): ?>
            <?php
            $studentName = (string) ($item['mahasiswa_nama'] ?? 'Mahasiswa');
            $initials = function_exists('initials') ? initials($studentName) : strtoupper(mb_substr($studentName, 0, 2));
            $status = (string) ($item['status'] ?? 'draft');
            $startDate = strtotime((string) ($item['tanggal_mulai'] ?? ''));
            $endDate = strtotime((string) ($item['tanggal_selesai'] ?? ''));
            $dateRange = $startDate && $endDate ? date('d M Y', $startDate) . ' – ' . date('d M Y', $endDate) : '-';
            ?>

            <article
                data-logbook-row
                data-search="<?= e($studentName . ' ' . ($item['nim'] ?? '') . ' ' . ($item['nama_perusahaan'] ?? '') . ' Minggu ' . ($item['minggu_ke'] ?? '')) ?>"
                data-status="<?= e($status) ?>"
                class="p-5 transition hover:bg-slate-50/70">
                <div class="flex flex-col gap-5 xl:flex-row xl:items-center xl:justify-between">
                    <div class="flex items-start min-w-0 gap-4">
                        <div class="flex items-center justify-center flex-shrink-0 font-semibold text-blue-700 w-11 h-11 bg-blue-50 rounded-xl">
                            <?= e($initials) ?>
                        </div>

                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="font-semibold text-slate-900"><?= e($studentName) ?></h3>
                                <span class="text-xs text-slate-400">Minggu <?= e((string) ($item['minggu_ke'] ?? '')) ?></span>
                            </div>

                            <p class="mt-1 text-sm text-slate-500">
                                <?= e((string) ($item['nama_perusahaan'] ?? '-')) ?>
                            </p>

                            <p class="mt-2 text-xs text-slate-400">
                                <?= e($dateRange) ?>
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <span class="inline-flex px-3 py-1.5 text-xs font-medium text-amber-700 bg-amber-50 rounded-full">
                            Menunggu tanda tangan Anda
                        </span>

                        <a href="<?= e(url('/dashboard/dosen/logbook/detail/' . (int) ($item['id'] ?? 0))) ?>"
                            class="inline-flex items-center gap-1.5 px-3 py-2 text-sm font-medium text-white transition bg-blue-600 rounded-xl hover:bg-blue-700">
                            Review &amp; Tanda Tangan

                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="w-4 h-4 shrink-0"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true">
                                <path d="M5 12h14" />
                                <path d="m12 5 7 7-7 7" />
                            </svg>
                        </a>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>

        <div id="emptyLogbookState" class="<?= !empty($items) ? 'hidden' : '' ?> px-5 py-12 text-center">
            <div class="flex items-center justify-center w-12 h-12 mx-auto mb-4 rounded-full text-slate-400 bg-slate-100">
                <svg xmlns="http://www.w3.org/2000/svg"
                    class="w-5 h-5"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true">
                    <circle cx="11" cy="11" r="8" />
                    <path d="m21 21-4.35-4.35" />
                </svg>
            </div>

            <h3 class="font-semibold text-slate-700">
                Belum ada logbook yang menunggu tindakan
            </h3>

            <p class="mt-1 text-sm text-slate-400">
                Logbook akan muncul setelah mahasiswa dan mitra menyelesaikan tanda tangan.
            </p>
        </div>
    </div>

    <?php
    $label = 'logbook';
    $showPaginationInfo = true;

    $url = static function ($n) {
        $query = $_GET;
        $query['page'] = $n;

        return url('/dashboard/dosen/logbook')
            . '?' . http_build_query($query);
    };

    include dirname(__DIR__, 2) . '/shared/Pagination.php';
    ?>
</section>