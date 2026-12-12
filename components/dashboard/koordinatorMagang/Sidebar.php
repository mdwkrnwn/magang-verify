<?php
$role = $_SESSION['user']['role'] ?? '';

$roleLabels = [
    'dosen' => 'Dosen',
    'koordinator_magang' => 'Koordinator Magang',
];

$roleLabel = $roleLabels[$role] ?? 'Pengguna';

$menuItems = [
    [
        'label' => 'Dashboard',
        'url' => url('/dashboard/koordinator-magang'),
        'key' => 'dashboard',
        'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-4 0h4',
    ],
    [
        'label' => 'Penetapan Dosen Pembimbing',
        'url' => url('/dashboard/koordinator-magang/penetapan-dosen'),
        'key' => 'penetapan-dosen',
        'icon' => 'M12 14a4 4 0 100-8 4 4 0 000 8Zm-7 7a7 7 0 0114 0',
    ],
    [
        'label' => 'Penempatan Magang',
        'url' => url('/dashboard/koordinator-magang/penempatan'),
        'key' => 'penempatan',
        'icon' => 'M3 7h4l2 3h12M5 7v12a1 1 0 001 1h12a1 1 0 001-1V7M9 11h6',
    ],
    [
        'label' => 'Logbook',
        'url' => url('/dashboard/koordinator-magang/logbook'),
        'key' => 'logbook',
        'icon' => 'M7 3h8l4 4v14H7a2 2 0 01-2-2V5a2 2 0 012-2Zm8 0v5h4M9 13h6M9 17h6',
    ],
    [
        'label' => 'Verifikasi Laporan',
        'url' => url('/dashboard/koordinator-magang/verifikasi-laporan'),
        'key' => 'verifikasi-laporan',
        // Icon dokumen dengan garis teks
        'icon' => 'M4 4h16v16H4zM8 15l3-3 2 2 4-5M8 8h3',
    ],
    [
        'label' => 'Verifikasi Penilaian',
        'url' => url('/dashboard/koordinator-magang/penilaian'),
        'key' => 'penilaian',
        // Icon clipboard dengan checklist
        'icon' => 'M9 5H7a2 2 0 00-2 2v13a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 12l2 2 4-4M9 17h6',
    ],
    [
        'label' => 'Data Mitra',
        'url' => url('/dashboard/koordinator-magang/mitra'),
        'key' => 'mitra',
        'icon' => 'M16 11a4 4 0 10-8 0 4 4 0 008 0ZM3 21a7 7 0 0114 0M19 8a4 4 0 010 8m2 5a7 7 0 00-4-5',
    ],
    [
        'label' => 'Lowongan Magang',
        'url' => url('/dashboard/koordinator-magang/lowongan'),
        'key' => 'lowongan',
        'icon' => 'M3 7h18v14H3zM8 7V4h8v3M3 12h18M10 12v2h4v-2',
    ],
    [
        'label' => 'Generate Login Mitra',
        'url' => url('/dashboard/koordinator-magang/generate-login'),
        'key' => 'generate-login',
        'icon' => 'M12 15v2m-6 4h12a2 2 0 002-2v-7a2 2 0 00-2-2H6a2 2 0 00-2 2v7a2 2 0 002 2Zm2-9V7a4 4 0 118 0v3',
    ],
];
?>

<aside
    id="sidebar"
    class="fixed inset-y-0 left-0 z-40 flex w-64 max-w-[85vw] -translate-x-full flex-col overflow-hidden border-r border-gray-200 bg-white transition-all duration-300 ease-in-out lg:translate-x-0">

    <!-- Logo -->
    <div class="flex items-center h-20 px-6 border-b border-gray-100 shrink-0">
        <div id="sidebar-logo" class="flex items-center min-w-0 gap-3">

            <div class="flex items-center justify-center w-10 h-10 overflow-hidden shrink-0">
                <img
                    src="<?= e(url('/assets/images/icon.png')) ?>"
                    alt="VerifyMagang"
                    class="object-contain h-14 w-14">
            </div>

            <div class="min-w-0 sidebar-logo-text">
                <h1 class="text-lg font-bold text-gray-900 whitespace-nowrap">
                    VerifyMagang
                </h1>
                <p class="text-xs text-gray-500 whitespace-nowrap">
                    <?= e($roleLabel) ?>
                </p>
            </div>

        </div>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 min-h-0 px-4 py-6 overflow-x-hidden overflow-y-auto overscroll-contain">

        <p class="px-3 mb-3 text-xs font-semibold tracking-wider text-gray-400 uppercase sidebar-section-label whitespace-nowrap">
            Menu Utama
        </p>

        <div class="space-y-1">

            <?php foreach ($menuItems as $item): ?>
                <?php $isActive = $active === $item['key']; ?>

                <a
                    href="<?= e($item['url']) ?>"
                    title="<?= e($item['label']) ?>"
                    class="sidebar-nav-item flex items-center gap-3 rounded-xl px-4 py-3 transition-colors duration-200
                    <?= $isActive
                        ? 'bg-blue-50 font-semibold text-blue-600'
                        : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' ?>"
                    <?= $isActive ? 'aria-current="page"' : '' ?>>

                    <svg
                        class="w-5 h-5 shrink-0"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                        aria-hidden="true">
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.8"
                            d="<?= e($item['icon']) ?>" />
                    </svg>

                    <span class="flex-1 min-w-0 text-sm leading-5 break-words whitespace-normal sidebar-label">
                        <?= e($item['label']) ?>
                    </span>
                </a>

            <?php endforeach; ?>

        </div>

    </nav>
</aside>

<!-- Overlay (Mobile / Tablet) -->
<div
    id="sidebar-overlay"
    class="fixed inset-0 z-[35] hidden bg-black/50 lg:hidden"></div>