<?php
$base = url('/');
$active = 'verifikasi';

$portfolioItems = $portfolios['items'] ?? [];
$certificateItems = $certificates['items'] ?? [];

// Parameter navigasi
$successType = $_GET['success'] ?? '';

$jenis = $_GET['jenis'] ?? $successType;

// Breadcrumb berdasarkan jenis verifikasi
$breadcrumbType = match ($jenis) {
    'sertifikat' => 'Verifikasi Sertifikat',
    'portofolio' => 'Verifikasi Portofolio',
    default => 'Verifikasi Dokumen',
};

// URL breadcrumb berdasarkan jenis verifikasi
$breadcrumbUrl = match ($jenis) {
    'sertifikat' => url('/dashboard/tendik/verifikasi/sertifikat'),
    'portofolio' => url('/dashboard/tendik/verifikasi/portofolio'),
    default => url('/dashboard/tendik/verifikasi'),
};

// Notifikasi berdasarkan hasil verifikasi
$successDocument = match ($successType) {
    'sertifikat' => 'Sertifikat',
    'portofolio' => 'Portofolio',
    default => null,
};

// Status filter dari controller
$portfolioStatus = $portfolioStatus ?? 'belum_diverifikasi';
$certificateStatus = $certificateStatus ?? 'belum_terverifikasi';
?>

<!DOCTYPE html>
<html lang="id">

<?php include __DIR__ . '/../../../../components/dashboard/tendik/Head.php'; ?>

<body class="bg-slate-50 font-[Poppins] text-gray-900 overflow-x-hidden">

    <?php include __DIR__ . '/../../../../components/dashboard/tendik/Sidebar.php'; ?>
    <?php include __DIR__ . '/../../../../components/dashboard/shared/Header.php'; ?>

    <main class="min-h-screen pt-20 bg-slate-50 lg:ml-64">
        <div class="px-4 mx-auto py-7 max-w-8xl sm:px-6 lg:px-8">
            <!-- PAGE HEADER -->
            <div class="mb-7">
                <!-- BREADCRUMB -->
                <!-- BREADCRUMB -->
                <div class="flex items-center gap-2 mb-2 text-xs text-gray-400">

                    <a href="<?= e(url('/dashboard/tendik')) ?>"
                        class="transition-colors hover:text-blue-600">
                        Dashboard
                    </a>

                    <svg class="w-3 h-3" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="2" d="m9 18 6-6-6-6" />
                    </svg>

                    <a href="<?= e($breadcrumbUrl) ?>"
                        class="transition-colors hover:text-blue-600">
                        <?= e($breadcrumbType) ?>
                    </a>

                    <svg class="w-3 h-3" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="2" d="m9 18 6-6-6-6" />
                    </svg>

                    <span class="font-medium text-blue-600">
                        Daftar Verifikasi
                    </span>

                </div>

                <!-- TITLE -->
                <div>
                    <h1 class="text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">
                        Verifikasi Dokumen
                    </h1>

                    <p class="max-w-2xl mt-2 text-sm leading-relaxed text-gray-500">
                        Periksa kelengkapan dan validitas portofolio serta sertifikat mahasiswa.
                    </p>
                </div>
            </div>


            <!-- SUCCESS NOTIFICATION -->
            <?php if ($successDocument !== null): ?>
                <div class="flex items-start gap-3 p-4 mb-6 border border-emerald-200 bg-emerald-50 rounded-xl">
                    <div class="flex items-center justify-center rounded-lg w-9 h-9 text-emerald-600 bg-emerald-100 shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="2" d="m5 13 4 4L19 7" />
                        </svg>
                    </div>

                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-emerald-800">
                            Verifikasi <?= e($successDocument) ?> berhasil disimpan
                        </p>

                        <p class="mt-1 text-xs leading-relaxed text-emerald-700">
                            Keputusan pemeriksaan <?= strtolower(e($successDocument)) ?>
                            berhasil diperbarui. Anda dapat melanjutkan pemeriksaan
                            dokumen lainnya.
                        </p>
                    </div>
                </div>
            <?php endif; ?>


            <!-- MAIN CONTENT -->
            <div class="space-y-6">

                <!-- ==========================================
                     VERIFIKASI PORTOFOLIO
                =========================================== -->
                <section class="overflow-hidden bg-white border border-gray-200 shadow-sm rounded-2xl">
                    <!-- SECTION HEADER -->
                    <div class="flex flex-col gap-4 px-5 py-5 border-b border-gray-100 sm:px-6 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex items-center gap-3">
                            <div class="flex items-center justify-center w-10 h-10 text-blue-600 bg-blue-50 rounded-xl shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="1.8"
                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5l7 7v9a2 2 0 01-2 2z" />
                                </svg>
                            </div>

                            <div>
                                <h2 class="text-base font-semibold text-gray-900">
                                    Verifikasi Portofolio
                                </h2>

                                <p class="mt-0.5 text-xs text-gray-500">
                                    Pemeriksaan dokumen dan hasil karya mahasiswa.
                                </p>
                            </div>
                        </div>

                        <!-- PORTFOLIO FILTER -->
                        <form method="GET" class="flex items-center gap-2">
                            <input type="hidden" name="jenis"
                                value="<?= e($jenis) ?>">

                            <select name="portfolio_status"
                                class="min-w-0 px-3 py-2.5 text-xs sm:text-sm text-gray-700 bg-white border border-gray-200 rounded-lg outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

                                <option value="belum_diverifikasi"
                                    <?= $portfolioStatus === 'belum_diverifikasi' ? 'selected' : '' ?>>
                                    Belum diverifikasi
                                </option>

                                <option value="perlu_perbaikan"
                                    <?= $portfolioStatus === 'perlu_perbaikan' ? 'selected' : '' ?>>
                                    Perlu perbaikan
                                </option>
                            </select>

                            <input type="hidden" name="certificate_status"
                                value="<?= e($certificateStatus) ?>">

                            <button type="submit"
                                class="inline-flex items-center justify-center gap-2 px-3.5 py-2.5 text-xs sm:text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-lg transition-colors shrink-0">

                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="1.8" d="M3 4h18M6 8h12M10 12h4" />
                                </svg>
                                Filter
                            </button>
                        </form>
                    </div>


                    <!-- PORTFOLIO TABLE -->
                    <?php if (!empty($portfolioItems)): ?>
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm text-left">
                                <thead>
                                    <tr class="text-xs font-semibold text-gray-500 bg-slate-50">
                                        <th class="px-5 py-3.5 sm:px-6">Mahasiswa</th>
                                        <th class="px-5 py-3.5">Judul Portofolio</th>
                                        <th class="px-5 py-3.5">Tanggal Dibuat</th>
                                        <th class="px-5 py-3.5 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    <?php foreach ($portfolioItems as $item): ?>
                                        <tr class="transition-colors hover:bg-slate-50/70">
                                            <td class="px-5 py-4 sm:px-6">
                                                <p class="font-medium text-gray-800">
                                                    <?= e((string) $item['mahasiswa_nama']) ?>
                                                </p>

                                                <p class="mt-1 text-xs text-gray-400">
                                                    NIM: <?= e((string) $item['nim']) ?>
                                                </p>
                                            </td>

                                            <td class="px-5 py-4">
                                                <span class="font-medium text-gray-700">
                                                    <?= e((string) $item['judul']) ?>
                                                </span>
                                            </td>

                                            <td class="px-5 py-4 text-gray-500 whitespace-nowrap">
                                                <?= e((string) $item['created_at']) ?>
                                            </td>

                                            <td class="px-5 py-4 text-right">
                                                <a href="<?= e(url('/dashboard/tendik/verifikasi/portofolio/' . (int) $item['id'])) ?>"
                                                    class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-semibold text-blue-600 hover:text-blue-700 hover:bg-blue-50 rounded-lg transition-colors">

                                                    Periksa

                                                    <svg class="w-3.5 h-3.5" fill="none"
                                                        stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round"
                                                            stroke-linejoin="round" stroke-width="2"
                                                            d="m9 5 7 7-7 7" />
                                                    </svg>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <!-- EMPTY STATE PORTFOLIO -->
                        <div class="flex flex-col items-center justify-center px-5 py-12 text-center">
                            <div class="flex items-center justify-center w-12 h-12 text-gray-400 bg-slate-100 rounded-xl">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="1.7"
                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5l7 7v9a2 2 0 01-2 2z" />
                                </svg>
                            </div>

                            <p class="mt-3 text-sm font-semibold text-gray-800">
                                Tidak ada portofolio
                            </p>

                            <p class="max-w-sm mt-1 text-xs text-gray-500">
                                Tidak ada dokumen portofolio yang sesuai dengan status filter saat ini.
                            </p>
                        </div>
                    <?php endif; ?>
                </section>


                <!-- ==========================================
                     VERIFIKASI SERTIFIKAT
                =========================================== -->
                <section class="overflow-hidden bg-white border border-gray-200 shadow-sm rounded-2xl">
                    <!-- SECTION HEADER -->
                    <div class="flex flex-col gap-4 px-5 py-5 border-b border-gray-100 sm:px-6 sm:flex-row sm:items-center sm:justify-between">

                        <div class="flex items-center gap-3">

                            <div class="flex items-center justify-center w-10 h-10 text-indigo-600 bg-indigo-50 rounded-xl shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="1.8"
                                        d="M12 15l-2 2-2-2-2 1V5a2 2 0 012-2h8a2 2 0 012 2v11l-2-1-2 2-2-2z" />
                                </svg>
                            </div>

                            <div>
                                <h2 class="text-base font-semibold text-gray-900">
                                    Verifikasi Sertifikat
                                </h2>

                                <p class="mt-0.5 text-xs text-gray-500">
                                    Pemeriksaan keabsahan sertifikat mahasiswa.
                                </p>
                            </div>
                        </div>
                        <!-- CERTIFICATE FILTER -->
                        <form method="GET" class="flex items-center gap-2">
                            <input type="hidden" name="jenis"
                                value="<?= e($jenis) ?>">

                            <select name="certificate_status"
                                class="min-w-0 px-3 py-2.5 text-xs sm:text-sm text-gray-700 bg-white border border-gray-200 rounded-lg outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

                                <option value="belum_terverifikasi"
                                    <?= $certificateStatus === 'belum_terverifikasi' ? 'selected' : '' ?>>
                                    Belum terverifikasi
                                </option>

                                <option value="dalam_peninjauan"
                                    <?= $certificateStatus === 'dalam_peninjauan' ? 'selected' : '' ?>>
                                    Dalam peninjauan
                                </option>

                            </select>

                            <input type="hidden" name="portfolio_status"
                                value="<?= e($portfolioStatus) ?>">

                            <button type="submit"
                                class="inline-flex items-center justify-center gap-2 px-3.5 py-2.5 text-xs sm:text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-lg transition-colors shrink-0">

                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="1.8" d="M3 4h18M6 8h12M10 12h4" />
                                </svg>
                                Filter
                            </button>
                        </form>
                    </div>

                    <!-- CERTIFICATE TABLE -->
                    <?php if (!empty($certificateItems)): ?>
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm text-left">
                                <thead>
                                    <tr class="text-xs font-semibold text-gray-500 bg-slate-50">
                                        <th class="px-5 py-3.5 sm:px-6">Mahasiswa</th>
                                        <th class="px-5 py-3.5">Nama Sertifikat</th>
                                        <th class="px-5 py-3.5">Penerbit</th>
                                        <th class="px-5 py-3.5 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    <?php foreach ($certificateItems as $item): ?>
                                        <tr class="transition-colors hover:bg-slate-50/70">

                                            <td class="px-5 py-4 sm:px-6">
                                                <p class="font-medium text-gray-800">
                                                    <?= e((string) $item['mahasiswa_nama']) ?>
                                                </p>

                                                <p class="mt-1 text-xs text-gray-400">
                                                    NIM: <?= e((string) ($item['nim'] ?? '-')) ?>
                                                </p>
                                            </td>

                                            <td class="px-5 py-4">
                                                <span class="font-medium text-gray-700">
                                                    <?= e((string) $item['nama']) ?>
                                                </span>
                                            </td>

                                            <td class="px-5 py-4 text-gray-500">
                                                <?= e((string) $item['penerbit']) ?>
                                            </td>

                                            <td class="px-5 py-4 text-right">
                                                <a href="<?= e(url('/dashboard/tendik/verifikasi/sertifikat/' . (int) $item['id'])) ?>"
                                                    class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-semibold text-blue-600 hover:text-blue-700 hover:bg-blue-50 rounded-lg transition-colors">

                                                    Periksa

                                                    <svg class="w-3.5 h-3.5" fill="none"
                                                        stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round"
                                                            stroke-linejoin="round" stroke-width="2"
                                                            d="m9 5 7 7-7 7" />
                                                    </svg>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <!-- EMPTY STATE CERTIFICATE -->
                        <div class="flex flex-col items-center justify-center px-5 py-12 text-center">

                            <div class="flex items-center justify-center w-12 h-12 text-gray-400 bg-slate-100 rounded-xl">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="1.7"
                                        d="M12 15l-2 2-2-2-2 1V5a2 2 0 012-2h8a2 2 0 012 2v11l-2-1-2 2-2-2z" />
                                </svg>
                            </div>

                            <p class="mt-3 text-sm font-semibold text-gray-800">
                                Tidak ada sertifikat
                            </p>

                            <p class="max-w-sm mt-1 text-xs text-gray-500">
                                Tidak ada sertifikat yang sesuai dengan status filter saat ini.
                            </p>
                        </div>
                    <?php endif; ?>
                </section>
            </div>
            <!-- FOOTER -->
            <?php include __DIR__ . '/../../../../components/dashboard/tendik/Footer.php'; ?>
        </div>
    </main>
</body>

</html>