<?php if (!$tampil): ?>

<div class="px-6 py-16 text-sm text-center border border-dashed rounded-2xl border-slate-200 text-slate-500">
    Tidak ada mitra yang cocok dengan filter ini.
    <a href="<?= url('/mitra') ?>" class="font-medium text-blue-600 hover:underline">
        Reset filter
    </a>
</div>

<?php else: ?>

<div class="grid gap-4 sm:gap-5 sm:grid-cols-2 xl:grid-cols-3">

<?php foreach ($tampil as $m): ?>
    <?php
    $inisial = strtoupper(substr(preg_replace('/^(PT|CV)\.?\s+/i', '', $m['nama']), 0, 2));
    ?>

    <article class="relative flex flex-col p-4 transition-all duration-200 ease-out bg-white border shadow-sm rounded-2xl border-slate-100 hover:-translate-y-1 hover:border-blue-200 hover:bg-blue-50/20 hover:shadow-lg sm:p-5">
     
    

        <!-- Logo -->
        <div class="flex items-center justify-center my-4 h-28">
            <?php if (!empty($m['logo'])): ?>
                <img
                    src="<?= url('/assets/images/mitra/' . e($m['logo'])) ?>"
                    alt="Logo <?= e($m['nama']) ?>"
                    class="max-h-16 max-w-[70%] w-auto object-contain"
                >
            <?php else: ?>
                <span class="grid w-20 h-20 text-2xl font-bold text-blue-600 rounded-2xl bg-blue-50 place-items-center">
                    <?= e($inisial) ?>
                </span>
            <?php endif; ?>
        </div>

        <!-- Identitas -->
        <h3 class="text-sm font-semibold text-slate-900">
            <a
                href="<?= url('/mitra/detail/' . e($m['slug'])) ?>"
                class="after:absolute after:inset-0 after:rounded-2xl focus:outline-none focus-visible:after:ring-2 focus-visible:after:ring-blue-500"
            >
                <?= e($m['nama']) ?>
            </a>
        </h3>

        <p class="mt-1 text-sm leading-relaxed text-slate-500 line-clamp-3">
            <?= e($m['deskripsi']) ?>
        </p>

        <!-- Bidang -->
        <div class="flex flex-wrap gap-2 mt-3">
            <?php foreach ($m['bidang'] as $b): ?>
                <span class="px-3 py-1 text-xs rounded-full bg-slate-100 text-slate-600">
                    <?= e($b) ?>
                </span>
            <?php endforeach; ?>
        </div>

        <div class="flex-1"></div>

        <!-- Info -->
        <div class="flex items-center justify-between gap-3 pt-4 mt-4 text-xs border-t border-slate-100 text-slate-600">

            <span class="inline-flex items-center gap-1.5 min-w-0">
                <span class="text-blue-600 shrink-0"><?= icon('pin', 'w-4 h-4') ?></span>
                <span class="truncate"><?= e($m['lokasi']) ?></span>
            </span>

            <span class="inline-flex items-center gap-1.5 shrink-0">
                <span class="text-blue-600"><?= icon('briefcase', 'w-4 h-4') ?></span>
                <?= (int)$m['posisi'] ?> posisi dibuka
            </span>

        </div>

    </article>

<?php endforeach; ?>

</div>

<?php endif; ?>