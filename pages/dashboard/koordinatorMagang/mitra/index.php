<?php

$active = 'mitra';

$successMessages = [
    'created' => 'Data mitra berhasil ditambahkan.',
    'updated' => 'Data mitra berhasil diperbarui.',
    'activated' => 'Mitra berhasil diaktifkan kembali.',
    'deactivated' => 'Mitra berhasil dinonaktifkan. Data dan riwayatnya tetap tersimpan.',
];

$successMessage = $successMessages[$success] ?? null;

?>

<!DOCTYPE html>
<html lang="id">

<?php include __DIR__ . '/../../../../components/dashboard/koordinatorMagang/Head.php'; ?>

<body class="overflow-x-hidden bg-slate-50 font-[Poppins] text-slate-900 antialiased">

    <?php include __DIR__ . '/../../../../components/dashboard/koordinatorMagang/Sidebar.php'; ?>
    <?php include __DIR__ . '/../../../../components/dashboard/shared/Header.php'; ?>

    <main class="min-h-screen pt-20 bg-slate-50 lg:ml-64">

        <div class="mx-auto max-w-[1600px] px-4 py-6 sm:px-6 lg:px-8 lg:py-8">

            <!-- PAGE HEADER -->
            <div class="flex flex-col gap-4 mb-7 sm:flex-row sm:items-end sm:justify-between">

                <div>
                    <p class="mb-2 text-xs font-semibold uppercase tracking-[0.16em] text-blue-600">
                        Manajemen Mitra
                    </p>

                    <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                        Data Mitra
                    </h1>

                    <p class="max-w-2xl mt-2 text-sm leading-6 text-slate-500">
                        Kelola perusahaan dan instansi yang menjadi mitra penyelenggaraan program magang.
                    </p>
                </div>

                <a
                    href="<?= e(url('/dashboard/koordinator-magang/mitra/tambah')) ?>"
                    class="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-sm shadow-blue-200 transition hover:bg-blue-700">
                    <span aria-hidden="true">+</span>
                    Tambah Mitra
                </a>

            </div>


            <!-- FLASH MESSAGE -->
            <?php if ($successMessage): ?>

                <div
                    role="status"
                    class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3.5 text-sm text-emerald-800">
                    <?= e($successMessage) ?>
                </div>

            <?php elseif ($success === '0'): ?>

                <div
                    role="alert"
                    class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3.5 text-sm text-red-800">
                    Aksi belum berhasil dilakukan. Silakan coba kembali.
                </div>

            <?php endif; ?>


            <!-- STATISTIK MITRA -->
            <div class="grid grid-cols-1 gap-4 mb-6 sm:grid-cols-3">

                <div class="p-5 bg-white border shadow-sm rounded-2xl border-slate-200">
                    <p class="text-sm font-medium text-slate-500">
                        Total Mitra
                    </p>

                    <p class="mt-2 text-2xl font-bold text-slate-900">
                        <?= number_format($statistics['total']) ?>
                    </p>
                </div>

                <div class="p-5 bg-white border shadow-sm rounded-2xl border-slate-200">
                    <p class="text-sm font-medium text-slate-500">
                        Mitra Aktif
                    </p>

                    <p class="mt-2 text-2xl font-bold text-emerald-600">
                        <?= number_format($statistics['aktif']) ?>
                    </p>
                </div>

                <div class="p-5 bg-white border shadow-sm rounded-2xl border-slate-200">
                    <p class="text-sm font-medium text-slate-500">
                        Mitra Nonaktif
                    </p>

                    <p class="mt-2 text-2xl font-bold text-amber-600">
                        <?= number_format($statistics['nonaktif']) ?>
                    </p>
                </div>

            </div>


            <!-- DAFTAR MITRA -->
            <section class="bg-white border shadow-sm rounded-2xl border-slate-200">

                <!-- SECTION HEADER & FILTER -->
                <div class="px-5 py-5 border-b border-slate-100 sm:px-6">

                    <div class="mb-4">

                        <div class="flex items-center gap-2">

                            <h2 class="font-semibold text-slate-900">
                                Daftar Perusahaan / Instansi
                            </h2>

                            <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600">
                                <?= number_format($pagination['total']) ?> data
                            </span>

                        </div>

                        <p class="mt-1 text-sm text-slate-500">
                            Kelola informasi dan status mitra magang.
                        </p>

                    </div>


                    <!-- FILTER FORM -->
                    <form
                        method="GET"
                        action="<?= e(url('/dashboard/koordinator-magang/mitra')) ?>"
                        class="grid grid-cols-1 gap-3 md:grid-cols-2 xl:grid-cols-4">

                        <!-- PENCARIAN -->
                        <div>

                            <label
                                for="searchMitra"
                                class="mb-1.5 block text-xs font-semibold text-slate-600">
                                Cari Mitra
                            </label>

                            <input
                                id="searchMitra"
                                type="search"
                                name="q"
                                value="<?= e($filters['q']) ?>"
                                placeholder="Nama, kode, email, kota..."
                                class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm outline-none transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10">

                        </div>


                        <!-- FILTER KATEGORI -->
                        <div>

                            <label
                                for="filterKategori"
                                class="mb-1.5 block text-xs font-semibold text-slate-600">
                                Kategori Mitra
                            </label>

                            <select
                                id="filterKategori"
                                name="kategori"
                                class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm outline-none transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10">

                                <option value="">
                                    Semua Kategori
                                </option>

                                <?php foreach ($categories as $category): ?>

                                    <option
                                        value="<?= e($category) ?>"
                                        <?= $filters['kategori'] === $category ? 'selected' : '' ?>>
                                        <?= e($category) ?>
                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>


                        <!-- FILTER STATUS -->
                        <div>

                            <label
                                for="filterStatus"
                                class="mb-1.5 block text-xs font-semibold text-slate-600">
                                Status Mitra
                            </label>

                            <select
                                id="filterStatus"
                                name="status"
                                class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm outline-none transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10">

                                <option value="">
                                    Semua Status
                                </option>

                                <option
                                    value="aktif"
                                    <?= $filters['status'] === 'aktif' ? 'selected' : '' ?>>
                                    Aktif
                                </option>

                                <option
                                    value="nonaktif"
                                    <?= $filters['status'] === 'nonaktif' ? 'selected' : '' ?>>
                                    Nonaktif
                                </option>

                            </select>

                        </div>


                        <!-- TOMBOL FILTER -->
                        <div class="flex items-end gap-2">

                            <button
                                type="submit"
                                class="inline-flex min-h-[42px] flex-1 items-center justify-center rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">
                                Terapkan
                            </button>

                            <a
                                href="<?= e(url('/dashboard/koordinator-magang/mitra')) ?>"
                                class="inline-flex min-h-[42px] items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                                Reset
                            </a>

                        </div>


                        <!-- PER PAGE -->
                        <input
                            type="hidden"
                            name="per_page"
                            value="<?= (int) $pagination['per_page'] ?>">

                    </form>

                </div>


                <!-- DATA MITRA -->
                <?php if ($pagination['total'] > 0): ?>

                    <!-- TABLE CONTAINER -->
                    <div class="overflow-x-auto">

                        <table class="w-full min-w-[950px] text-left text-sm">

                            <thead class="text-xs tracking-wide uppercase bg-slate-50 text-slate-500">

                                <tr>
                                    <th class="px-6 py-4 font-semibold">
                                        Mitra
                                    </th>

                                    <th class="px-6 py-4 font-semibold">
                                        Kategori
                                    </th>

                                    <th class="px-6 py-4 font-semibold">
                                        Lokasi
                                    </th>

                                    <th class="px-6 py-4 font-semibold">
                                        Kontak
                                    </th>

                                    <th class="px-6 py-4 font-semibold text-center">
                                        Status
                                    </th>

                                    <th class="px-6 py-4 font-semibold text-center">
                                        Aksi
                                    </th>
                                </tr>

                            </thead>


                            <tbody class="divide-y divide-slate-100">

                                <?php foreach ($mitraList as $mitra): ?>

                                    <tr class="transition hover:bg-slate-50/70">

                                        <!-- MITRA -->
                                        <td class="px-6 py-4">

                                            <div class="font-semibold text-slate-800">
                                                <?= e((string) $mitra['nama_perusahaan']) ?>
                                            </div>

                                            <div class="mt-1 text-xs text-slate-400">
                                                <?= e((string) $mitra['kode_perusahaan']) ?>
                                            </div>

                                        </td>


                                        <!-- KATEGORI -->
                                        <td class="px-6 py-4 text-slate-600">
                                            <?= e((string) $mitra['kategori']) ?>
                                        </td>


                                        <!-- LOKASI -->
                                        <td class="px-6 py-4 text-slate-600">
                                            <?= e(
                                                implode(
                                                    ', ',
                                                    array_filter([
                                                        (string) ($mitra['kota'] ?? ''),
                                                        (string) ($mitra['provinsi'] ?? '')
                                                    ])
                                                )
                                            ) ?: '—' ?>
                                        </td>


                                        <!-- KONTAK -->
                                        <td class="px-6 py-4 text-slate-600">

                                            <div>
                                                <?= e((string) ($mitra['email'] ?? '—')) ?>
                                            </div>

                                            <div class="mt-1 text-xs text-slate-400">
                                                <?= e((string) ($mitra['no_telepon'] ?? '')) ?>
                                            </div>

                                        </td>


                                        <!-- STATUS -->
                                        <td class="px-6 py-4 text-center">

                                            <?php if ($mitra['is_active']): ?>

                                                <span class="inline-flex rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">
                                                    Aktif
                                                </span>

                                            <?php else: ?>

                                                <span class="inline-flex rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700">
                                                    Nonaktif
                                                </span>

                                            <?php endif; ?>

                                        </td>


                                        <!-- AKSI -->
                                        <td class="px-6 py-4">

                                            <div class="flex items-center justify-end gap-2">

                                                <?php if ($mitra['is_active']): ?>

                                                    <a
                                                        href="<?= e(url('/dashboard/koordinator-magang/mitra/edit/' . (int) $mitra['id'])) ?>"
                                                        class="inline-flex items-center gap-1.5 rounded-lg border border-blue-200 bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-700 transition hover:bg-blue-100">
                                                        Edit
                                                    </a>


                                                    <form
                                                        method="POST"
                                                        action="<?= e(url('/dashboard/koordinator-magang/mitra/nonaktifkan')) ?>"
                                                        onsubmit="return confirm('Nonaktifkan mitra ini? Data dan riwayatnya tetap tersimpan.');">

                                                        <input
                                                            type="hidden"
                                                            name="_csrf_token"
                                                            value="<?= e(csrfToken()) ?>">

                                                        <input
                                                            type="hidden"
                                                            name="mitra_id"
                                                            value="<?= (int) $mitra['id'] ?>">

                                                        <button
                                                            type="submit"
                                                            class="inline-flex items-center gap-1.5 rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-xs font-semibold text-amber-700 transition hover:bg-amber-100">
                                                            Nonaktifkan
                                                        </button>

                                                    </form>

                                                <?php else: ?>

                                                    <form
                                                        method="POST"
                                                        action="<?= e(url('/dashboard/koordinator-magang/mitra/aktifkan')) ?>"
                                                        onsubmit="return confirm('Aktifkan kembali mitra ini?');">

                                                        <input
                                                            type="hidden"
                                                            name="_csrf_token"
                                                            value="<?= e(csrfToken()) ?>">

                                                        <input
                                                            type="hidden"
                                                            name="mitra_id"
                                                            value="<?= (int) $mitra['id'] ?>">

                                                        <button
                                                            type="submit"
                                                            class="inline-flex items-center gap-1.5 rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-2 text-xs font-semibold text-emerald-700 transition hover:bg-emerald-100">
                                                            Aktifkan
                                                        </button>

                                                    </form>

                                                <?php endif; ?>

                                            </div>

                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            </tbody>

                        </table>

                    </div>
                    <!-- END TABLE CONTAINER -->


                    <?php
                    // DATA PAGINATION
                    $currentPage = (int) ($pagination['page'] ?? 1);
                    $totalPages = (int) ($pagination['total_pages'] ?? 1);
                    $totalData = (int) ($pagination['total'] ?? 0);
                    $perPage = (int) ($pagination['per_page'] ?? 10);
                    ?>


                    <?php if ($totalData > 0): ?>

                        <!-- PENGATURAN JUMLAH BARIS -->
                        <div class="flex justify-end px-5 py-4 border-t border-slate-100 sm:px-6">

                            <form
                                method="GET"
                                action="<?= e(url('/dashboard/koordinator-magang/mitra')) ?>"
                                class="flex items-center gap-2">

                                <input
                                    type="hidden"
                                    name="q"
                                    value="<?= e($filters['q'] ?? '') ?>">

                                <input
                                    type="hidden"
                                    name="kategori"
                                    value="<?= e($filters['kategori'] ?? '') ?>">

                                <input
                                    type="hidden"
                                    name="status"
                                    value="<?= e($filters['status'] ?? '') ?>">

                                <input
                                    type="hidden"
                                    name="page"
                                    value="1">

                                <label
                                    for="per_page"
                                    class="text-sm text-slate-500">
                                    Baris:
                                </label>

                                <select
                                    id="per_page"
                                    name="per_page"
                                    onchange="this.form.submit()"
                                    class="px-3 py-2 text-sm border rounded-lg border-slate-200 text-slate-700 focus:border-blue-500 focus:outline-none">

                                    <?php foreach ([10, 25, 50] as $limit): ?>

                                        <option
                                            value="<?= $limit ?>"
                                            <?= $perPage === $limit ? 'selected' : '' ?>>
                                            <?= $limit ?>
                                        </option>

                                    <?php endforeach; ?>

                                </select>

                            </form>

                        </div>


                        <!-- SHARED PAGINATION -->
                        <div class="mb-5 ml-5 mr-5 -mt-5">
                            <?php
                            $page = $currentPage;
                            $pages = $totalPages;
                            $total = $totalData;

                            $url = static function (int $n): string {
                                $query = $_GET;
                                $query['page'] = $n;

                                return url('/dashboard/koordinator-magang/mitra')
                                    . '?' . http_build_query($query);
                            };

                            $label = 'mitra';
                            $showPaginationInfo = true;

                            include __DIR__ . '/../../../../components/dashboard/shared/Pagination.php';
                            ?>
                        </div>


                    <?php endif; ?>


                <?php else: ?>

                    <!-- EMPTY STATE -->
                    <div class="px-5 py-16 text-center">

                        <h3 class="font-semibold text-slate-800">

                            <?= (
                                $filters['q'] !== ''
                                || $filters['kategori'] !== ''
                                || $filters['status'] !== ''
                            )
                                ? 'Mitra Tidak Ditemukan'
                                : 'Belum Ada Data Mitra'
                            ?>

                        </h3>


                        <p class="max-w-md mx-auto mt-2 text-sm leading-6 text-slate-500">

                            <?= (
                                $filters['q'] !== ''
                                || $filters['kategori'] !== ''
                                || $filters['status'] !== ''
                            )
                                ? 'Tidak ada mitra yang sesuai dengan pencarian atau filter yang dipilih.'
                                : 'Tambahkan mitra baru untuk mulai mengelola perusahaan dan instansi magang.'
                            ?>

                        </p>


                        <?php if (
                            $filters['q'] !== ''
                            || $filters['kategori'] !== ''
                            || $filters['status'] !== ''
                        ): ?>

                            <a
                                href="<?= e(url('/dashboard/koordinator-magang/mitra')) ?>"
                                class="inline-flex items-center px-5 py-3 mt-5 text-sm font-semibold transition border rounded-xl border-slate-200 text-slate-600 hover:bg-slate-50">
                                Reset Filter
                            </a>

                        <?php else: ?>

                            <a
                                href="<?= e(url('/dashboard/koordinator-magang/mitra/tambah')) ?>"
                                class="inline-flex items-center gap-2 mt-5 text-sm font-semibold text-blue-600 hover:text-blue-700">
                                Tambah mitra pertama →
                            </a>

                        <?php endif; ?>

                    </div>

                <?php endif; ?>

            </section>

        </div>

    </main>

</body>

</html>