<?php


$active = 'generate-login';

require_once __DIR__ . '/../../../../function/Helpers.php';

$base = url('/');
?>

<?php include __DIR__ . '/../../../../components/dashboard/koordinatorMagang/Head.php'; ?>

<body class="bg-slate-50 font-[Poppins] text-slate-800 overflow-x-hidden">

    <?php include __DIR__ . '/../../../../components/dashboard/koordinatorMagang/Sidebar.php'; ?>

    <!-- MAIN CONTENT -->
    <main class="min-h-screen pt-20 lg:ml-64">

        <!-- CONTENT WRAPPER -->
        <div class="px-4 py-8 mx-auto max-w-8xl sm:px-6 lg:px-8">

            <?php include __DIR__ . '/../../../../components/dashboard/shared/Header.php'; ?>


            <div class="space-y-6">

                <!-- PAGE HEADER -->
                <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">

                    <div>
                        <p class="mb-1 text-sm font-medium text-blue-600">
                            Manajemen Mitra
                        </p>

                        <h1 class="text-2xl font-bold md:text-3xl text-slate-800">
                            Generate Login Mitra
                        </h1>

                        <p class="max-w-2xl mt-2 text-sm text-slate-500">
                            Buat link akses sementara agar mitra dapat masuk ke dashboard
                            tanpa menggunakan username dan password.
                        </p>
                    </div>

                    <!-- DURASI LINK -->
                    <!-- <div class="flex items-center gap-2 px-4 py-3 bg-white border shadow-sm border-slate-200 rounded-xl shrink-0">

                        <div class="flex items-center justify-center w-10 h-10 text-blue-600 bg-blue-100 rounded-xl">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="w-5 h-5"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M12 15v2m-7-3V7a7 7 0 1 1 14 0v7m-14 0h14a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2z" />
                            </svg>
                        </div>

                        <div>
                            <p class="text-xs text-slate-500">
                                Masa berlaku link
                            </p>
                            <p class="font-semibold text-slate-800">
                                15 menit
                            </p>
                        </div>

                    </div> -->

                </div>

                <!-- ALERT ERROR -->
                <?php if (!empty($error)): ?>
                    <div class="flex items-start gap-3 p-4 text-red-700 border border-red-200 rounded-xl bg-red-50">

                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="w-5 h-5 mt-0.5 shrink-0"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M12 8v4m0 4h.01M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0z" />
                        </svg>

                        <p class="text-sm font-medium">
                            <?= e($error) ?>
                        </p>

                    </div>
                <?php endif; ?>

                <!-- ALERT SUCCESS -->
                <?php if (!empty($success)): ?>
                    <div class="p-4 text-blue-800 border border-blue-200 rounded-xl bg-blue-50">

                        <div class="flex items-start gap-3">

                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="w-5 h-5 mt-0.5 shrink-0"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M5 13l4 4L19 7" />
                            </svg>

                            <div class="flex-1">

                                <p class="font-semibold">
                                    <?= e($success) ?>
                                </p>

                                <?php if (!empty($generatedLink)): ?>
                                    <p class="mt-1 text-sm">
                                        Link akses untuk
                                        <strong><?= e($generatedMitraName ?? 'Mitra') ?></strong>
                                        berhasil dibuat.
                                    </p>
                                <?php endif; ?>

                            </div>

                        </div>

                        <!-- GENERATED LINK -->
                        <?php if (!empty($generatedLink)): ?>
                            <div class="mt-4">

                                <label class="block mb-2 text-xs font-semibold text-blue-700">
                                    Link akses mitra
                                </label>

                                <div class="flex flex-col gap-2 sm:flex-row">

                                    <input
                                        type="text"
                                        id="generated-link"
                                        readonly
                                        value="<?= e($generatedLink) ?>"
                                        class="flex-1 bg-white border border-blue-200 rounded-lg px-3 py-2.5 text-sm text-slate-700 focus:outline-none">

                                    <button
                                        type="button"
                                        onclick="copyGeneratedLink()"
                                        class="px-4 py-2.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold transition flex items-center justify-center gap-2">

                                        <svg xmlns="http://www.w3.org/2000/svg"
                                            class="w-4 h-4"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M8 16H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v2m-6 8h8a2 2 0 0 0 2-2v-8a2 2 0 0 0-2-2h-8a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2z" />
                                        </svg>

                                        <span id="copy-button-text">
                                            Salin Link
                                        </span>

                                    </button>

                                </div>

                                <p class="mt-2 text-xs text-blue-700">
                                    Link hanya berlaku selama 15 menit dan hanya dapat digunakan satu kali.
                                </p>

                            </div>
                        <?php endif; ?>

                    </div>
                <?php endif; ?>

                <!-- INFO CARD -->
                <div class="p-5 bg-white border shadow-sm rounded-2xl border-slate-200 md:p-6">

                    <div class="flex items-start gap-4">

                        <div class="flex items-center justify-center text-blue-600 w-11 h-11 rounded-xl bg-blue-50 shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="w-5 h-5"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0z" />
                            </svg>
                        </div>

                        <div class="flex-1 min-w-0">

                            <h3 class="font-semibold text-slate-800">
                                Cara kerja akses mitra
                            </h3>

                            <div class="grid grid-cols-1 gap-4 mt-4 md:grid-cols-3">

                                <!-- STEP 1 -->
                                <div class="flex gap-3">

                                    <div class="flex items-center justify-center text-xs font-bold text-blue-700 bg-blue-100 rounded-full w-7 h-7 shrink-0">
                                        1
                                    </div>

                                    <div>
                                        <p class="text-sm font-medium text-slate-700">
                                            Generate link
                                        </p>

                                        <p class="mt-1 text-xs text-slate-500">
                                            Buat link akses untuk mitra yang dipilih.
                                        </p>
                                    </div>

                                </div>

                                <!-- STEP 2 -->
                                <div class="flex gap-3">

                                    <div class="flex items-center justify-center text-xs font-bold text-blue-700 bg-blue-100 rounded-full w-7 h-7 shrink-0">
                                        2
                                    </div>

                                    <div>
                                        <p class="text-sm font-medium text-slate-700">
                                            Bagikan link
                                        </p>

                                        <p class="mt-1 text-xs text-slate-500">
                                            Kirim link kepada mitra melalui WhatsApp atau email.
                                        </p>
                                    </div>

                                </div>

                                <!-- STEP 3 -->
                                <div class="flex gap-3">

                                    <div class="flex items-center justify-center text-xs font-bold text-blue-700 bg-blue-100 rounded-full w-7 h-7 shrink-0">
                                        3
                                    </div>

                                    <div>
                                        <p class="text-sm font-medium text-slate-700">
                                            Mitra masuk
                                        </p>

                                        <p class="mt-1 text-xs text-slate-500">
                                            Mitra membuka link untuk memperoleh sesi akses dashboard.
                                        </p>
                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                <!-- LIST MITRA -->
                <div class="overflow-hidden bg-white border shadow-sm rounded-2xl border-slate-200">

                    <!-- TABLE HEADER -->
                    <div class="p-5 border-b md:p-6 border-slate-100">

                        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">

                            <div>
                                <h2 class="text-lg font-bold text-slate-800">
                                    Daftar Mitra
                                </h2>

                                <p class="mt-1 text-sm text-slate-500">
                                    Kelola link akses untuk masing-masing mitra.
                                </p>
                            </div>

                            <!-- SEARCH & FILTER -->
                            <form method="GET"
                                action="<?= e(url('/dashboard/koordinator-magang/generate-login')) ?>"
                                class="flex flex-col w-full gap-2 sm:flex-row md:w-auto">

                                <input
                                    type="text"
                                    name="q"
                                    value="<?= e($filters['q']) ?>"
                                    placeholder="Cari nama, kode, email..."
                                    class="w-full sm:w-64 px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">

                                <select
                                    name="status"
                                    class="px-3 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">

                                    <option value="">Semua Status</option>
                                    <option value="belum_dibuat" <?= $filters['status'] === 'belum_dibuat' ? 'selected' : '' ?>>
                                        Belum dibuat
                                    </option>
                                    <option value="aktif" <?= $filters['status'] === 'aktif' ? 'selected' : '' ?>>
                                        Link aktif
                                    </option>
                                    <option value="sudah_digunakan" <?= $filters['status'] === 'sudah_digunakan' ? 'selected' : '' ?>>
                                        Sudah digunakan
                                    </option>
                                    <option value="kedaluwarsa" <?= $filters['status'] === 'kedaluwarsa' ? 'selected' : '' ?>>
                                        Kedaluwarsa
                                    </option>
                                    <option value="dicabut" <?= $filters['status'] === 'dicabut' ? 'selected' : '' ?>>
                                        Dicabut
                                    </option>
                                </select>

                                <input type="hidden" name="per_page" value="<?= (int) $pagination['per_page'] ?>">

                                <button type="submit"
                                    class="px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold">
                                    Cari
                                </button>

                                <a href="<?= e(url('/dashboard/koordinator-magang/generate-login')) ?>"
                                    class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-sm font-semibold text-center">
                                    Reset
                                </a>
                            </form>

                        </div>

                    </div>

                    <?php if ($pagination['total'] === 0): ?>

                        <!-- EMPTY STATE -->
                        <div class="px-6 py-16 text-center">

                            <div class="flex items-center justify-center w-16 h-16 mx-auto mb-4 rounded-2xl bg-slate-100 text-slate-400">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="w-8 h-8"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M3 7h18M3 12h18M3 17h18" />
                                </svg>
                            </div>

                            <h3 class="font-semibold text-slate-700">
                                Belum ada mitra aktif
                            </h3>

                            <p class="mt-1 text-sm text-slate-500">
                                Tambahkan mitra terlebih dahulu untuk membuat link login.
                            </p>

                        </div>

                    <?php else: ?>

                        <!-- TABLE -->
                        <div class="overflow-x-auto">

                            <table class="w-full min-w-[900px]">

                                <thead class="bg-slate-50">

                                    <tr class="text-xs tracking-wide text-left uppercase text-slate-500">

                                        <th class="px-6 py-4 font-semibold">
                                            Mitra
                                        </th>

                                        <th class="px-6 py-4 font-semibold">
                                            Kode
                                        </th>

                                        <th class="px-6 py-4 font-semibold">
                                            Status Akses
                                        </th>

                                        <th class="px-6 py-4 font-semibold">
                                            Link Akses
                                        </th>

                                        <th class="px-6 py-4 font-semibold">
                                            Terakhir Dibuat
                                        </th>

                                        <th class="px-6 py-4 font-semibold text-center">
                                            Aksi
                                        </th>

                                    </tr>

                                </thead>

                                <tbody class="divide-y divide-slate-100">

                                    <?php foreach ($mitraList as $mitra): ?>

                                        <?php
                                        $status = $mitra['access_status'] ?? 'belum_dibuat';

                                        $statusConfig = [
                                            'belum_dibuat' => [
                                                'label' => 'Belum dibuat',
                                                'class' => 'bg-slate-100 text-slate-600'
                                            ],
                                            'aktif' => [
                                                'label' => 'Link aktif',
                                                'class' => 'bg-blue-100 text-blue-700'
                                            ],
                                            'sudah_digunakan' => [
                                                'label' => 'Sudah digunakan',
                                                'class' => 'bg-blue-100 text-blue-700'
                                            ],
                                            'kedaluwarsa' => [
                                                'label' => 'Kedaluwarsa',
                                                'class' => 'bg-amber-100 text-amber-700'
                                            ],
                                            'dicabut' => [
                                                'label' => 'Dicabut',
                                                'class' => 'bg-red-100 text-red-700'
                                            ]
                                        ];

                                        $config = $statusConfig[$status] ?? $statusConfig['belum_dibuat'];
                                        ?>

                                        <tr
                                            class="transition mitra-row hover:bg-slate-50"
                                            data-search="<?= e(strtolower($mitra['nama_perusahaan'] . ' ' . ($mitra['kode_perusahaan'] ?? ''))) ?>">

                                            <!-- MITRA -->
                                            <td class="px-6 py-4">

                                                <div class="flex items-center gap-3">

                                                    <!-- <div class="flex items-center justify-center w-10 h-10 text-sm font-bold text-blue-700 bg-blue-100 rounded-xl shrink-0">
                                                        <?= e(strtoupper(substr($mitra['nama_perusahaan'], 0, 1))) ?>
                                                    </div> -->

                                                    <div>
                                                        <p class="text-sm font-semibold text-slate-800">
                                                            <?= e($mitra['nama_perusahaan']) ?>
                                                        </p>

                                                        <p class="text-xs text-slate-500 mt-0.5">
                                                            <?= e($mitra['kategori'] ?? '-') ?>
                                                        </p>
                                                    </div>

                                                </div>

                                            </td>

                                            <!-- KODE -->
                                            <td class="px-6 py-4">
                                                <span class="font-mono text-sm text-slate-600">
                                                    <?= e($mitra['kode_perusahaan'] ?? '-') ?>
                                                </span>
                                            </td>

                                            <!-- STATUS -->
                                            <td class="px-6 py-4">

                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold <?= e($config['class']) ?>">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                                                    <?= e($config['label']) ?>
                                                </span>

                                                <?php if (!empty($mitra['expires_at']) && $status === 'aktif'): ?>
                                                    <p class="mt-1 text-xs text-slate-400">
                                                        Exp:
                                                        <?= e(date('d/m/Y H:i', strtotime($mitra['expires_at']))) ?>
                                                    </p>
                                                <?php endif; ?>

                                            </td>

                                            <!-- LINK AKSES -->
                                            <td class="px-6 py-4 min-w-[280px]">

                                                <?php if (!empty($mitra['access_link'])): ?>

                                                    <div class="flex items-center gap-2">

                                                        <a
                                                            href="<?= e($mitra['access_link']) ?>"
                                                            target="_blank"
                                                            class="text-xs font-medium text-blue-600 hover:text-blue-800 hover:underline truncate max-w-[200px]"
                                                            title="<?= e($mitra['access_link']) ?>">
                                                            Buka Link
                                                        </a>

                                                        <button
                                                            type="button"
                                                            onclick="copyAccessLink(this, <?= htmlspecialchars(json_encode($mitra['access_link']), ENT_QUOTES, 'UTF-8') ?>)"
                                                            class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-100 text-slate-600 hover:bg-blue-100 hover:text-blue-700 transition whitespace-nowrap">
                                                            Salin
                                                        </button>

                                                    </div>

                                                <?php else: ?>

                                                    <span class="text-xs text-slate-400">
                                                        Link belum tersedia
                                                    </span>

                                                <?php endif; ?>

                                            </td>

                                            <!-- CREATED -->
                                            <td class="px-6 py-4">

                                                <p class="text-sm text-slate-600">
                                                    <?php if (!empty($mitra['access_created_at'])): ?>
                                                        <?= e(date('d/m/Y', strtotime($mitra['access_created_at']))) ?>
                                                    <?php else: ?>
                                                        <span class="text-slate-400">-</span>
                                                    <?php endif; ?>
                                                </p>

                                            </td>




                                            <!-- ACTION -->
                                            <td class="px-6 py-4">

                                                <div class="flex items-center justify-end gap-2">

                                                    <!-- GENERATE -->
                                                    <form method="POST"
                                                        action="<?= e(url('/dashboard/koordinator-magang/generate-login')) ?>">

                                                        <input type="hidden"
                                                            name="_csrf_token"
                                                            value="<?= e($_SESSION['csrf_token'] ?? '') ?>">
                                                        <input type="hidden"
                                                            name="action"
                                                            value="generate">

                                                        <input type="hidden"
                                                            name="mitra_id"
                                                            value="<?= (int)$mitra['id'] ?>">

                                                        <button type="submit"
                                                            class="inline-flex items-center gap-2 px-3 py-2 text-xs font-semibold text-white transition bg-blue-600 rounded-lg hover:bg-blue-700 whitespace-nowrap">

                                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                                class="w-4 h-4"
                                                                fill="none"
                                                                viewBox="0 0 24 24"
                                                                stroke="currentColor">
                                                                <path stroke-linecap="round"
                                                                    stroke-linejoin="round"
                                                                    stroke-width="2"
                                                                    d="M12 4v16m8-8H4" />
                                                            </svg>

                                                            <?= in_array($status, ['aktif', 'sudah_digunakan', 'kedaluwarsa', 'dicabut'], true)
                                                                ? 'Generate Ulang'
                                                                : 'Generate' ?>

                                                        </button>

                                                    </form>

                                                    <!-- CABUT -->
                                                    <?php if (in_array($status, ['aktif', 'sudah_digunakan'], true)): ?>

                                                        <form method="POST"
                                                            action="<?= e(url('/dashboard/koordinator-magang/generate-login')) ?>"
                                                            onsubmit="return confirm('Cabut link akses mitra ini?');">

                                                            <input type="hidden"
                                                                name="_csrf_token"
                                                                value="<?= e($_SESSION['csrf_token'] ?? '') ?>">

                                                            <input type="hidden"
                                                                name="action"
                                                                value="revoke">

                                                            <input type="hidden"
                                                                name="mitra_id"
                                                                value="<?= (int)$mitra['id'] ?>">

                                                            <button type="submit"
                                                                class="px-3 py-2 text-xs font-semibold text-red-600 transition rounded-lg bg-red-50 hover:bg-red-100 whitespace-nowrap">
                                                                Cabut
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

                        <?php if ($pagination['total'] > 0): ?>
                            <?php
                            $page = (int) ($pagination['page'] ?? 1);
                            $pages = (int) ($pagination['total_pages'] ?? 1);
                            $total = (int) ($pagination['total'] ?? 0);
                            $perPage = (int) ($pagination['per_page'] ?? 10);

                            // Pilihan jumlah data per halaman.
                            ?>
                            <div class="flex flex-col gap-4 px-5 py-4 border-t border-slate-100 sm:flex-row sm:items-center sm:justify-end">
                                <form
                                    method="GET"
                                    action="<?= e(url('/dashboard/koordinator-magang/generate-login')) ?>"
                                    class="flex items-center gap-2">
                                    <input type="hidden" name="q" value="<?= e($filters['q']) ?>">
                                    <input type="hidden" name="status" value="<?= e($filters['status']) ?>">
                                    <input type="hidden" name="page" value="1">

                                    <label for="per_page" class="text-sm text-slate-500">
                                        Baris:
                                    </label>

                                    <select
                                        id="per_page"
                                        name="per_page"
                                        onchange="this.form.submit()"
                                        class="px-2 py-2 text-sm border rounded-lg border-slate-200">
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

                            <div class="mt-3 mb-3 ml-5 mr-5">
                                <?php
                                $url = static function (int $n): string {
                                    $query = $_GET;
                                    $query['page'] = $n;

                                    return url('/dashboard/koordinator-magang/generate-login')
                                        . '?' . http_build_query($query);
                                };

                                $label = 'mitra';
                                $showPaginationInfo = true;

                                include __DIR__ . '/../../../../components/dashboard/shared/Pagination.php';
                                ?>
                            </div>

                        <?php endif; ?>

                        <!-- SEARCH EMPTY -->
                        <div id="search-empty"
                            class="hidden py-12 text-sm text-center text-slate-500">
                            Mitra tidak ditemukan.
                        </div>

                    <?php endif; ?>

                </div>

                <!-- FOOTER NOTE -->
                <div class="flex items-start gap-3 px-1">

                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-4 h-4 text-slate-400 mt-0.5 shrink-0"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M12 8v4l3 3m6-3a9 9 0 1 1-18 0 9 9 0 0 1 18 0z" />
                    </svg>

                    <p class="text-xs text-slate-500">
                        Link akses bersifat sementara. Setelah digunakan, mitra akan memiliki akses sesi
                        yang terpisah dari link tersebut.
                    </p>

                </div>

            </div>

        </div>

    </main>

    <!-- SCRIPT -->
    <script>
        function copyGeneratedLink() {
            const input = document.getElementById('generated-link');
            const buttonText = document.getElementById('copy-button-text');

            if (!input) return;

            navigator.clipboard.writeText(input.value)
                .then(() => {
                    if (buttonText) {
                        buttonText.textContent = 'Berhasil disalin!';

                        setTimeout(() => {
                            buttonText.textContent = 'Salin Link';
                        }, 2000);
                    }
                })
                .catch(() => {
                    input.select();
                    document.execCommand('copy');

                    if (buttonText) {
                        buttonText.textContent = 'Berhasil disalin!';

                        setTimeout(() => {
                            buttonText.textContent = 'Salin Link';
                        }, 2000);
                    }
                });
        }

        async function copyAccessLink(button, link) {
            try {
                await navigator.clipboard.writeText(link);

                const originalText = button.innerText;
                button.innerText = 'Tersalin!';
                button.classList.add('bg-green-100', 'text-green-700');

                setTimeout(() => {
                    button.innerText = originalText;
                    button.classList.remove('bg-green-100', 'text-green-700');
                }, 1500);

            } catch (error) {
                alert('Gagal menyalin link. Silakan salin secara manual.');
            }
        }
    </script>

</body>

</html>