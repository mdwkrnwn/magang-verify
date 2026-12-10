<?php
$basePath = $role === 'dosen' ? '/dashboard/dosen/penilaian' : '/dashboard/mitra/penilaian';
$qs = ['q' => $pagination['search'] ?? '', 'status' => $pagination['filterStatus'] ?? ''];

$statusText = static fn($s) => match ((string)$s) {
    '' => 'Belum dinilai',
    'draft' => 'Draft',
    'diajukan' => 'Menunggu Koordinator',
    'disetujui' => 'Disetujui',
    'perlu_revisi' => 'Perlu revisi',
    default => ucfirst(str_replace('_', ' ', (string)$s))
};

$statusClass = static fn($s) => match ((string)$s) {
    'draft' => 'bg-slate-100 text-slate-700',
    'diajukan' => 'bg-blue-50 text-blue-700',
    'disetujui' => 'bg-emerald-50 text-emerald-700',
    'perlu_revisi' => 'bg-amber-50 text-amber-700',
    default => 'bg-gray-100 text-gray-600'
};
?>

<section class="space-y-5">

    <?php if (!empty($success)): ?>
        <div class="p-4 text-sm border rounded-xl border-emerald-200 bg-emerald-50 text-emerald-800">
            Penilaian berhasil disimpan.
        </div>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <div class="p-4 text-sm text-red-800 border border-red-200 rounded-xl bg-red-50" role="alert">
            <?= e($error) ?>
        </div>
    <?php endif; ?>

    <div class="overflow-hidden bg-white border shadow-sm rounded-2xl border-slate-200">
        <div class="p-5 border-b border-slate-100 sm:p-6">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">

                <div>
                    <h2 class="text-lg font-semibold text-slate-900">
                        Daftar Mahasiswa untuk Penilaian
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Pilih mahasiswa, lalu tekan tombol Nilai untuk membuka formulir terpisah.
                    </p>
                </div>

                <form method="GET" action="<?= e(url($basePath)) ?>" class="grid grid-cols-1 gap-2 sm:grid-cols-[minmax(220px,1fr)_190px_auto]">

                    <input
                        type="search"
                        name="q"
                        value="<?= e($pagination['search'] ?? '') ?>"
                        placeholder="Cari nama, NIM, posisi, perusahaan..."
                        class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-blue-500 focus:outline-none">

                    <select
                        name="status"
                        class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-blue-500 focus:outline-none">
                        <?php foreach (['' => 'Semua Status', 'belum' => 'Belum dinilai', 'draft' => 'Draft', 'diajukan' => 'Menunggu Koordinator', 'disetujui' => 'Disetujui', 'perlu_revisi' => 'Perlu revisi'] as $value => $label): ?>
                            <option value="<?= e($value) ?>" <?= ($pagination['filterStatus'] ?? '') === $value ? 'selected' : '' ?>>
                                <?= e($label) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <button class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            width="16"
                            height="16"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8" />
                            <path d="m21 21-4.35-4.35" />
                        </svg>
                        Terapkan
                    </button>
                </form>
            </div>

            <div class="mt-4 text-xs text-slate-500">
                Menampilkan <?= count($items) ?> dari <?= (int)$pagination['totalItems'] ?> data · <?= (int)$pagination['totalPages'] ?> halaman
            </div>
        </div>

        <?php if (!$items): ?>
            <div class="px-5 py-16 text-center">
                <div class="text-sm font-semibold text-slate-800">
                    Data tidak ditemukan
                </div>
                <p class="mt-1 text-sm text-slate-500">
                    Coba ubah kata kunci atau filter status.
                </p>
            </div>

        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm divide-y divide-slate-200">
                    <thead class="text-xs tracking-wide text-left uppercase bg-slate-50 text-slate-500">
                        <tr>
                            <th class="px-5 py-3">Mahasiswa</th>
                            <th class="px-5 py-3">Posisi / Perusahaan</th>
                            <th class="px-5 py-3">Periode</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        <?php foreach ($items as $item): $st = (string)($item['status_penilaian'] ?? '');
                            $canEdit = $st === '' || in_array($st, ['draft', 'perlu_revisi'], true); ?>
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-4">
                                    <div class="font-semibold text-slate-900">
                                        <?= e($item['mahasiswa_nama'] ?? '-') ?>
                                    </div>
                                    <div class="mt-1 text-xs text-slate-500">
                                        NIM <?= e($item['nim'] ?? '-') ?>
                                    </div>
                                </td>

                                <td class="px-5 py-4">
                                    <div class="font-medium text-slate-800">
                                        <?= e($item['judul'] ?? '-') ?>
                                    </div>
                                    <div class="mt-1 text-xs text-slate-500">
                                        <?= e($item['nama_perusahaan'] ?? '-') ?>
                                    </div>
                                </td>

                                <td class="px-5 py-4 text-xs whitespace-nowrap text-slate-600">
                                    <?= e($item['tanggal_mulai'] ?? '-') ?>
                                    <br>
                                    <span class="text-slate-400">s.d.</span>
                                    <?= e($item['tanggal_selesai'] ?? '-') ?>
                                </td>

                                <td class="px-5 py-4">
                                    <span class="inline-flex whitespace-nowrap rounded-full px-2.5 py-1 text-xs font-semibold <?= $statusClass($st) ?>">
                                        <?= e($statusText($st)) ?>
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-right whitespace-nowrap">
                                    <?php if ($canEdit): ?>
                                        <a
                                            href="<?= e(url($basePath . '?nilai=' . (int)$item['penempatan_id'])) ?>"
                                            class="inline-flex items-center gap-1.5 rounded-lg bg-blue-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-blue-700">

                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                width="14"
                                                height="14"
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                stroke="currentColor"
                                                stroke-width="2"
                                                stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path d="M12 20h9" />
                                                <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4Z" />
                                                <path d="m15 5 4 4" />
                                            </svg>
                                            Nilai
                                        </a>
                                    <?php else: ?>
                                        <a
                                            href="<?= e(url($basePath . '?nilai=' . (int)$item['penempatan_id'])) ?>"
                                            class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 px-3.5 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                width="14"
                                                height="14"
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                stroke="currentColor"
                                                stroke-width="2"
                                                stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z" />
                                                <circle cx="12" cy="12" r="3" />
                                            </svg>

                                            Lihat
                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="flex flex-col gap-3 px-5 py-4 border-t border-slate-100 sm:flex-row sm:items-center sm:justify-between">

                <p class="text-xs text-slate-500">
                    Halaman <?= (int)$pagination['page'] ?> dari <?= (int)$pagination['totalPages'] ?>
                </p>

                <div class="flex gap-2">

                    <?php if ($pagination['page'] > 1): ?>

                        <a
                            class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 px-3 py-2 text-xs font-medium"
                            href="<?= e(url($basePath . '?' . http_build_query($qs + ['page' => $pagination['page'] - 1]))) ?>">

                            <svg xmlns="http://www.w3.org/2000/svg"
                                width="14"
                                height="14"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="m15 18-6-6 6-6" />
                            </svg>

                            Sebelumnya
                        </a>

                    <?php endif; ?>

                    <?php if ($pagination['page'] < $pagination['totalPages']): ?>

                        <a
                            class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 px-3 py-2 text-xs font-medium"
                            href="<?= e(url($basePath . '?' . http_build_query($qs + ['page' => $pagination['page'] + 1]))) ?>">

                            Berikutnya

                            <svg xmlns="http://www.w3.org/2000/svg"
                                width="14"
                                height="14"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="m9 18 6-6-6-6" />
                            </svg>

                        </a>

                    <?php endif; ?>

                </div>

            </div>

        <?php endif; ?>

    </div>

    <div class="p-4 text-xs leading-relaxed text-blue-800 border border-blue-100 rounded-xl bg-blue-50/70">
        Isi lima aspek penilaian dengan rentang 0–100. Draft dapat disimpan sebelum lengkap. Setelah diajukan, penilaian menunggu pemeriksaan Koordinator Magang dan hanya dapat diedit kembali jika diminta revisi.
    </div>

</section>