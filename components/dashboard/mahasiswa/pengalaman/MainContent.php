<main
    class="min-h-screen pt-20 bg-slate-50 lg:ml-64">
    <div class="mx-auto max-w-[1600px] px-4 py-6 sm:px-6 sm:py-8 lg:px-8">


        <?php include __DIR__ . '/PageHeader.php'; ?>

        <?php include __DIR__ . '/SearchFilter.php'; ?>

        <?php include __DIR__ . '/PengalamanList.php'; ?>

        <?php
        $label = 'pengalaman';
        $infoType = 'range';
        $perPage = (int) ($pagination['per_page'] ?? 10);

        include dirname(__DIR__, 2) . '/shared/Pagination.php';
        ?>

        <?php include __DIR__ . '/../Footer.php'; ?>

    </div>
</main>