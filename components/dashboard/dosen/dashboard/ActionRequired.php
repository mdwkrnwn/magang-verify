<div class="p-5 bg-white border border-gray-100 shadow-sm sm:p-7 rounded-2xl">
    <div class="flex flex-wrap items-start justify-between gap-3 mb-6">
        <div>
            <h2 class="text-lg font-semibold text-gray-900">Perlu Tindakan</h2>
            <p class="mt-1 text-sm text-gray-500">Logbook yang membutuhkan tanda tangan dosen pembimbing.</p>
        </div>
        <span class="px-3 py-1 text-xs font-medium text-orange-700 rounded-full bg-orange-50">
            <?= e((string) count($pendingLogbooks ?? [])) ?> Logbook
        </span>
    </div>

    <?php if (!empty($pendingLogbooks)): ?>
        <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
            <?php foreach (array_slice($pendingLogbooks, 0, 4) as $item): ?>
                <div class="p-4 border border-gray-100 rounded-xl">
                    <p class="text-xs font-medium tracking-wide text-blue-600 uppercase">Logbook</p>
                    <h3 class="mt-1 text-sm font-semibold text-gray-900"><?= e((string) ($item['mahasiswa_nama'] ?? 'Mahasiswa')) ?></h3>
                    <p class="mt-1 text-sm text-gray-500"><?= e((string) ($item['nama_perusahaan'] ?? '-')) ?></p>
                    <p class="mt-2 text-xs text-gray-400">Minggu ke-<?= e((string) ($item['minggu_ke'] ?? '')) ?></p>
                    <a href="<?= e(url('/dashboard/dosen/logbook/detail/' . (int) $item['id'])) ?>" class="inline-flex items-center mt-4 text-sm font-medium text-blue-600 hover:text-blue-700">
                        Review &amp; tanda tangan
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="w-4 h-4 ml-1"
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
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="px-4 py-8 text-center border border-gray-200 border-dashed rounded-xl">
            <div class="flex items-center justify-center mx-auto text-gray-400 bg-gray-100 w-14 h-14 rounded-2xl">
                <svg xmlns="http://www.w3.org/2000/svg"
                    class="w-7 h-7"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true">
                    <rect x="3" y="4" width="18" height="17" rx="2" />
                    <path d="M16 2v4M8 2v4M3 10h18" />
                    <path d="m9 16 2 2 4-4" />
                </svg>
            </div>

            <p class="mt-4 text-sm font-semibold text-gray-800">
                Tidak ada logbook yang menunggu tindakan.
            </p>
            <p class="mt-1 text-xs text-gray-500">
                Logbook akan tampil setelah mahasiswa dan mitra menandatangani versi yang sama.
            </p>
        </div>
    <?php endif; ?>

    <div class="mt-5 text-center">
        <a href="<?= e(url('/dashboard/dosen/logbook')) ?>" class="inline-flex items-center justify-center w-full px-4 py-3 text-sm font-medium text-blue-600 border border-blue-100 rounded-xl hover:bg-blue-50">
            Lihat Antrean Logbook
        </a>
    </div>
</div>