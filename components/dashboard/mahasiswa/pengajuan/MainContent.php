<main class="min-h-screen pt-20 bg-slate-50 lg:ml-64">

    <div class="px-4 py-6 mx-auto sm:px-6 sm:py-8 lg:px-8 max-w-[1600px]">

        <?php include __DIR__ . '/PageHeader.php'; ?>

        <?php include __DIR__ . '/Filter.php'; ?>

        <?php include __DIR__ . '/PengajuanList.php'; ?>

        <!-- Shared Pagination -->
        <?php
        $label = 'pengajuan';
        $infoType = 'range';

        include dirname(__DIR__, 2) . '/shared/Pagination.php';
        ?>

        <?php include __DIR__ . '/../Footer.php'; ?>

    </div>

</main>