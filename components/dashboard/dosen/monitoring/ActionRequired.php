<?php
$pendingLogbooks = is_array($pendingLogbooks ?? null) ? $pendingLogbooks : [];
$assessmentItems = array_values(array_filter(
    is_array($monitoringData ?? null) ? $monitoringData : [],
    static fn(array $item): bool => !empty($item['assessment_available'])
));
$hasAttention = $pendingLogbooks !== [] || $assessmentItems !== [];
?>
<section class="p-5 mb-6 bg-white border border-amber-100 shadow-sm rounded-2xl" aria-labelledby="monitoring-attention-title">
    <div class="flex flex-col gap-1 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-xs font-semibold tracking-wide text-amber-700 uppercase">Tindak lanjut</p>
            <h2 id="monitoring-attention-title" class="mt-1 text-lg font-semibold text-slate-900">Perlu perhatian</h2>
        </div>
        <p class="text-xs text-slate-500">Hanya aktivitas yang membutuhkan tindakan berdasarkan data saat ini.</p>
    </div>

    <?php if (!$hasAttention): ?>
        <p class="mt-4 p-4 text-sm text-slate-600 bg-slate-50 border border-slate-100 rounded-xl">Tidak ada aktivitas yang memerlukan tindak lanjut saat ini.</p>
    <?php else: ?>
        <div class="grid grid-cols-1 gap-3 mt-4 lg:grid-cols-2">
            <?php foreach ($pendingLogbooks as $item): ?>
                <a href="<?= e(url('/dashboard/dosen/logbook/detail/' . (int) $item['id'])) ?>" class="flex items-start justify-between gap-4 p-4 border border-amber-100 rounded-xl bg-amber-50/60 hover:bg-amber-50">
                    <span class="min-w-0">
                        <span class="block text-sm font-semibold text-slate-900">Logbook menunggu tanda tangan dosen</span>
                        <span class="block mt-1 text-xs text-slate-600"><?= e((string) $item['mahasiswa_nama']) ?> · Minggu <?= e((string) $item['minggu_ke']) ?></span>
                        <span class="block mt-1 text-xs text-slate-500"><?= e((string) $item['nama_perusahaan']) ?></span>
                    </span>
                    <span class="shrink-0 text-xs font-semibold text-blue-700">Tinjau →</span>
                </a>
            <?php endforeach; ?>

            <?php foreach ($assessmentItems as $item): ?>
                <a href="<?= e(url('/dashboard/dosen/penilaian')) ?>" class="flex items-start justify-between gap-4 p-4 border border-blue-100 rounded-xl bg-blue-50/60 hover:bg-blue-50">
                    <span class="min-w-0">
                        <span class="block text-sm font-semibold text-slate-900">Penilaian dosen memerlukan tindak lanjut</span>
                        <span class="block mt-1 text-xs text-slate-600"><?= e((string) $item['nama']) ?> · <?= e((string) $item['mitra']) ?></span>
                    </span>
                    <span class="shrink-0 text-xs font-semibold text-blue-700">Buka penilaian →</span>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
