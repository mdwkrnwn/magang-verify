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
    <main class="min-h-screen bg-slate-50 pt-20 lg:ml-64">
        <div class="mx-auto max-w-[1600px] px-4 py-6 sm:px-6 lg:px-8 lg:py-8">
            <div class="mb-7 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="mb-2 text-xs font-semibold uppercase tracking-[0.16em] text-blue-600">Manajemen Mitra</p>
                    <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Data Mitra</h1>
                    <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500">Kelola perusahaan dan instansi yang menjadi mitra penyelenggaraan program magang.</p>
                </div>
                <a href="<?= e(url('/dashboard/koordinator-magang/mitra/tambah')) ?>" class="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-sm shadow-blue-200 transition hover:bg-blue-700">
                    <span aria-hidden="true">+</span> Tambah Mitra
                </a>
            </div>

            <?php if ($successMessage): ?>
                <div role="status" class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3.5 text-sm text-emerald-800"><?= e($successMessage) ?></div>
            <?php elseif ($success === '0'): ?>
                <div role="alert" class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3.5 text-sm text-red-800">Aksi belum berhasil dilakukan. Silakan coba kembali.</div>
            <?php endif; ?>

            <!-- STATISTIK MITRA -->
<div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">

<div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
    <p class="text-sm font-medium text-slate-500">Total Mitra</p>
    <p class="mt-2 text-2xl font-bold text-slate-900">
        <?= number_format($statistics['total']) ?>
    </p>
</div>

<div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
    <p class="text-sm font-medium text-slate-500">Mitra Aktif</p>
    <p class="mt-2 text-2xl font-bold text-emerald-600">
        <?= number_format($statistics['aktif']) ?>
    </p>
</div>

<div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
    <p class="text-sm font-medium text-slate-500">Mitra Nonaktif</p>
    <p class="mt-2 text-2xl font-bold text-amber-600">
        <?= number_format($statistics['nonaktif']) ?>
    </p>
</div>

</div>

            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-5 py-5 sm:px-6">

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

<form
    method="GET"
    action="<?= e(url('/dashboard/koordinator-magang/mitra')) ?>"
    class="grid grid-cols-1 gap-3 md:grid-cols-2 xl:grid-cols-4">

    <!-- PENCARIAN -->
    <div>
        <label for="searchMitra" class="mb-1.5 block text-xs font-semibold text-slate-600">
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
        <label for="filterKategori" class="mb-1.5 block text-xs font-semibold text-slate-600">
            Kategori Mitra
        </label>

        <select
            id="filterKategori"
            name="kategori"
            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm outline-none transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10">

            <option value="">Semua Kategori</option>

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
        <label for="filterStatus" class="mb-1.5 block text-xs font-semibold text-slate-600">
            Status Mitra
        </label>

        <select
            id="filterStatus"
            name="status"
            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm outline-none transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10">

            <option value="">Semua Status</option>
            <option value="aktif" <?= $filters['status'] === 'aktif' ? 'selected' : '' ?>>
                Aktif
            </option>
            <option value="nonaktif" <?= $filters['status'] === 'nonaktif' ? 'selected' : '' ?>>
                Nonaktif
            </option>

        </select>
    </div>

    <!-- TOMBOL -->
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

    <input
        type="hidden"
        name="per_page"
        value="<?= (int) $pagination['per_page'] ?>">

</form>
</div>
                    <?php if ($pagination['total'] > 0): ?>
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[950px] text-left text-sm">
                            <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                                <tr>
                                    <th class="px-6 py-4 font-semibold">Mitra</th>
                                    <th class="px-6 py-4 font-semibold">Kategori</th>
                                    <th class="px-6 py-4 font-semibold">Lokasi</th>
                                    <th class="px-6 py-4 font-semibold">Kontak</th>
                                    <th class="px-6 py-4 text-center font-semibold">Status</th>
                                    <th class="px-6 py-4 text-center font-semibold">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <?php foreach ($mitraList as $mitra): ?>
                                    <tr class="transition hover:bg-slate-50/70">                                        <td class="px-6 py-4">
                                            <div class="font-semibold text-slate-800"><?= e((string) $mitra['nama_perusahaan']) ?></div>
                                            <div class="mt-1 text-xs text-slate-400"><?= e((string) $mitra['kode_perusahaan']) ?></div>
                                        </td>
                                        <td class="px-6 py-4 text-slate-600"><?= e((string) $mitra['kategori']) ?></td>
                                        <td class="px-6 py-4 text-slate-600"><?= e(implode(', ', array_filter([(string) ($mitra['kota'] ?? ''), (string) ($mitra['provinsi'] ?? '')]))) ?: '—' ?></td>
                                        <td class="px-6 py-4 text-slate-600">
                                            <div><?= e((string) ($mitra['email'] ?? '—')) ?></div>
                                            <div class="mt-1 text-xs text-slate-400"><?= e((string) ($mitra['no_telepon'] ?? '')) ?></div>
                                        </td>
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

                <input type="hidden" name="_csrf_token" value="<?= e(csrfToken()) ?>">
                <input type="hidden" name="mitra_id" value="<?= (int) $mitra['id'] ?>">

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

                <input type="hidden" name="_csrf_token" value="<?= e(csrfToken()) ?>">
                <input type="hidden" name="mitra_id" value="<?= (int) $mitra['id'] ?>">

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

                        <?php
$currentPage = (int) ($pagination['page'] ?? 1);
$totalPages = (int) ($pagination['total_pages'] ?? 1);
$totalData = (int) ($pagination['total'] ?? 0);
$perPage = (int) ($pagination['per_page'] ?? 10);
$from = (int) ($pagination['from'] ?? 0);
$to = (int) ($pagination['to'] ?? 0);

$queryParams = [
    'q' => $filters['q'] ?? '',
    'kategori' => $filters['kategori'] ?? '',
    'status' => $filters['status'] ?? '',
    'per_page' => $perPage,
];

$buildPageUrl = static function (int $page) use ($queryParams): string {
    return url('/dashboard/koordinator-magang/mitra?' . http_build_query([
        ...$queryParams,
        'page' => $page,
    ]));
};

$startPage = max(1, $currentPage - 2);
$endPage = min($totalPages, $currentPage + 2);
?>

<?php if ($totalData > 0): ?>
    <div class="flex flex-col gap-4 border-t border-gray-200 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">

        <!-- Informasi jumlah data -->
        <div class="text-sm text-gray-500">
            Menampilkan
            <span class="font-semibold text-gray-900">
                <?= number_format($from) ?>
            </span>
            -
            <span class="font-semibold text-gray-900">
                <?= number_format($to) ?>
            </span>
            dari
            <span class="font-semibold text-gray-900">
                <?= number_format($totalData) ?>
            </span>
            mitra
        </div>

        <div class="flex flex-wrap items-center gap-3">

            <!-- Jumlah data per halaman -->
            <form method="GET"
                  action="<?= htmlspecialchars(url('/dashboard/koordinator-magang/mitra'), ENT_QUOTES, 'UTF-8') ?>"
                  class="flex items-center gap-2">

                <input type="hidden" name="q"
                       value="<?= htmlspecialchars($filters['q'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

                <input type="hidden" name="kategori"
                       value="<?= htmlspecialchars($filters['kategori'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

                <input type="hidden" name="status"
                       value="<?= htmlspecialchars($filters['status'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

                <input type="hidden" name="page" value="1">

                <label for="per_page" class="text-sm text-gray-500">
                    Baris:
                </label>

                <select
                    id="per_page"
                    name="per_page"
                    onchange="this.form.submit()"
                    class="rounded-lg border border-gray-300 px-2 py-1.5 text-sm focus:border-blue-500 focus:outline-none">

                    <?php foreach ([10, 25, 50] as $limit): ?>
                        <option value="<?= $limit ?>"
                            <?= $perPage === $limit ? 'selected' : '' ?>>
                            <?= $limit ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </form>

            <!-- Navigasi pagination -->
            <nav class="flex items-center gap-1" aria-label="Pagination">

                <!-- Tombol sebelumnya -->
                <?php if ($currentPage > 1): ?>
                    <a href="<?= htmlspecialchars($buildPageUrl($currentPage - 1), ENT_QUOTES, 'UTF-8') ?>"
                       class="rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-600 hover:bg-gray-100">
                        Sebelumnya
                    </a>
                <?php else: ?>
                    <span class="cursor-not-allowed rounded-lg border border-gray-200 px-3 py-2 text-sm text-gray-300">
                        Sebelumnya
                    </span>
                <?php endif; ?>

                <!-- Nomor halaman -->
                <?php if ($startPage > 1): ?>
                    <a href="<?= htmlspecialchars($buildPageUrl(1), ENT_QUOTES, 'UTF-8') ?>"
                       class="rounded-lg border border-gray-300 px-3 py-2 text-sm hover:bg-gray-100">
                        1
                    </a>

                    <?php if ($startPage > 2): ?>
                        <span class="px-1 text-gray-400">...</span>
                    <?php endif; ?>
                <?php endif; ?>

                <?php for ($pageNumber = $startPage; $pageNumber <= $endPage; $pageNumber++): ?>
                    <?php if ($pageNumber === $currentPage): ?>
                        <span aria-current="page"
                              class="rounded-lg border border-blue-600 bg-blue-600 px-3 py-2 text-sm font-semibold text-white">
                            <?= $pageNumber ?>
                        </span>
                    <?php else: ?>
                        <a href="<?= htmlspecialchars($buildPageUrl($pageNumber), ENT_QUOTES, 'UTF-8') ?>"
                           class="rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-600 hover:bg-gray-100">
                            <?= $pageNumber ?>
                        </a>
                    <?php endif; ?>
                <?php endfor; ?>

                <?php if ($endPage < $totalPages): ?>
                    <?php if ($endPage < $totalPages - 1): ?>
                        <span class="px-1 text-gray-400">...</span>
                    <?php endif; ?>

                    <a href="<?= htmlspecialchars($buildPageUrl($totalPages), ENT_QUOTES, 'UTF-8') ?>"
                       class="rounded-lg border border-gray-300 px-3 py-2 text-sm hover:bg-gray-100">
                        <?= $totalPages ?>
                    </a>
                <?php endif; ?>

                <!-- Tombol berikutnya -->
                <?php if ($currentPage < $totalPages): ?>
                    <a href="<?= htmlspecialchars($buildPageUrl($currentPage + 1), ENT_QUOTES, 'UTF-8') ?>"
                       class="rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-600 hover:bg-gray-100">
                        Berikutnya
                    </a>
                <?php else: ?>
                    <span class="cursor-not-allowed rounded-lg border border-gray-200 px-3 py-2 text-sm text-gray-300">
                        Berikutnya
                    </span>
                <?php endif; ?>

            </nav>
        </div>
    </div>
<?php endif; ?>

                        <?php else: ?>

<div class="px-5 py-16 text-center">

    <h3 class="font-semibold text-slate-800">
        <?= (
            $filters['q'] !== ''
            || $filters['kategori'] !== ''
            || $filters['status'] !== ''
        )
            ? 'Mitra Tidak Ditemukan'
            : 'Belum Ada Data Mitra' ?>
    </h3>

    <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-500">
        <?= (
            $filters['q'] !== ''
            || $filters['kategori'] !== ''
            || $filters['status'] !== ''
        )
            ? 'Tidak ada mitra yang sesuai dengan pencarian atau filter yang dipilih.'
            : 'Tambahkan mitra baru untuk mulai mengelola perusahaan dan instansi magang.' ?>
    </p>

    <?php if (
        $filters['q'] !== ''
        || $filters['kategori'] !== ''
        || $filters['status'] !== ''
    ): ?>

        <a
            href="<?= e(url('/dashboard/koordinator-magang/mitra')) ?>"
            class="mt-5 inline-flex items-center rounded-xl border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
            Reset Filter
        </a>

    <?php else: ?>

        <a
            href="<?= e(url('/dashboard/koordinator-magang/mitra/tambah')) ?>"
            class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-blue-600 hover:text-blue-700">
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