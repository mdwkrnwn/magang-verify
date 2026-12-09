<?php

if (($pages ?? 1) <= 1) {
    return;
}

$showPaginationInfo = $showPaginationInfo ?? true;
$label = $label ?? 'data';

$nums = array_unique(array_filter(
    array_merge(
        [1],
        range($page - 1, $page + 1),
        [$pages]
    ),
    fn($n) => $n >= 1 && $n <= $pages
));

sort($nums);

$btn = 'w-9 h-9 grid place-items-center rounded-lg border text-sm transition ';
$off = 'border-slate-100 text-slate-300 pointer-events-none';
$on  = 'border-slate-200 text-slate-600 hover:bg-blue-50';

?>

<div class="flex flex-wrap items-center justify-between gap-4 mt-6">

    <?php if ($showPaginationInfo): ?>
        <!-- Info -->
        <p class="text-xs text-slate-500">
            Menampilkan
            <span class="font-medium text-slate-700">
                <?= e(min(($page - 1) * $perPage + 1, $total)) ?>
            </span>
            -
            <span class="font-medium text-slate-700">
                <?= e(min($page * $perPage, $total)) ?>
            </span>
            dari
            <span class="font-medium text-slate-700">
                <?= e($total) ?>
            </span>
            <?= e($label) ?>
        </p>
    <?php endif; ?>

    <!-- Pagination -->
    <nav
        class="flex flex-wrap items-center justify-end gap-2 <?= !$showPaginationInfo ? 'w-full' : '' ?>"
        aria-label="Paginasi">

        <!-- Previous -->
        <a
            href="<?= $page > 1 ? e($url($page - 1)) : '#' ?>"
            class="<?= $btn . ($page > 1 ? $on : $off) ?>"
            aria-label="Halaman sebelumnya"
            <?= $page <= 1 ? 'aria-disabled="true"' : '' ?>>
            <?= icon('left', 'w-4 h-4') ?>
        </a>

        <!-- Page Numbers -->
        <?php $prev = 0; ?>

        <?php foreach ($nums as $n): ?>

            <?php if ($n - $prev > 1): ?>
                <span class="px-1 text-slate-400">…</span>
            <?php endif; ?>

            <a
                href="<?= e($url($n)) ?>"
                <?= $n === $page ? 'aria-current="page"' : '' ?>
                class="<?= $btn . ($n === $page
                            ? 'bg-blue-600 border-blue-600 text-white'
                            : $on) ?>">
                <?= e($n) ?>
            </a>

            <?php $prev = $n; ?>

        <?php endforeach; ?>

        <!-- Next -->
        <a
            href="<?= $page < $pages ? e($url($page + 1)) : '#' ?>"
            class="<?= $btn . ($page < $pages ? $on : $off) ?>"
            aria-label="Halaman berikutnya"
            <?= $page >= $pages ? 'aria-disabled="true"' : '' ?>>
            <?= icon('right', 'w-4 h-4') ?>
        </a>

    </nav>

</div>