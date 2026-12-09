<?php
$base = '/dashboard/koordinator-magang/penilaian';
$active = 'penilaian';
$flashSuccess = $_SESSION['flash_success'] ?? null;
$flashError = $_SESSION['flash_error'] ?? null;
unset($_SESSION['flash_success'], $_SESSION['flash_error']);
$qs = ['q' => $pagination['search'], 'status' => $pagination['statusFilter'], 'peran' => $pagination['roleFilter']];
?>
<!DOCTYPE html>
<html lang="id"><?php include __DIR__ . '/../../../../components/dashboard/koordinatorMagang/Head.php'; ?>

<body class="bg-slate-50 font-[Poppins] text-gray-900 overflow-x-hidden">
    <?php include __DIR__ . '/../../../../components/dashboard/koordinatorMagang/Sidebar.php'; ?>
    <?php include __DIR__ . '/../../../../components/dashboard/shared/Header.php'; ?>
    <main class="min-h-screen bg-slate-50 pt-20 lg:ml-64">
        <div class="mx-auto max-w-[1600px] px-4 py-6 sm:px-6 sm:py-8">
            <div class="mb-6">
                <h1 class="text-2xl font-bold">Verifikasi Penilaian Magang</h1>
                <p class="mt-1 text-sm text-slate-500">Tinjau penilaian dari Dosen Pembimbing dan Mitra.</p>
            </div>
            <?php if ($flashSuccess): ?><div class="mb-4 rounded-xl bg-emerald-50 p-4 text-sm text-emerald-700"><?= e($flashSuccess) ?></div><?php endif; ?><?php if ($flashError): ?><div class="mb-4 rounded-xl bg-red-50 p-4 text-sm text-red-700"><?= e($flashError) ?></div><?php endif; ?>
            <div class="mb-5 rounded-xl border border-blue-100 bg-blue-50 p-4 text-sm text-blue-800">Pengalaman mahasiswa dibuat otomatis setelah penilaian Dosen dan Mitra sama-sama disetujui.</div>
            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 p-5">
                    <form method="GET" action="<?= e(url($base)) ?>" class="grid gap-2 lg:grid-cols-[minmax(220px,1fr)_180px_160px_auto]"><input name="q" value="<?= e($pagination['search']) ?>" placeholder="Cari mahasiswa, NIM, perusahaan, penilai..." class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm"><select name="status" class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                            <option value="">Semua status</option>
                            <option value="diajukan" <?= $pagination['statusFilter'] === 'diajukan' ? 'selected' : '' ?>>Diajukan</option>
                            <option value="perlu_revisi" <?= $pagination['statusFilter'] === 'perlu_revisi' ? 'selected' : '' ?>>Diajukan ulang</option>
                        </select><select name="peran" class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                            <option value="">Semua penilai</option>
                            <option value="dosen" <?= $pagination['roleFilter'] === 'dosen' ? 'selected' : '' ?>>Dosen</option>
                            <option value="mitra" <?= $pagination['roleFilter'] === 'mitra' ? 'selected' : '' ?>>Mitra</option>
                        </select><button class="rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white">Terapkan</button></form>
                    <p class="mt-3 text-xs text-slate-500">Menampilkan <?= count($items) ?> dari <?= $pagination['totalItems'] ?> data penilaian.</p>
                </div>
                <?php if (!$items): ?><div class="p-14 text-center">
                        <h2 class="font-semibold">Tidak ada penilaian ditemukan</h2>
                        <p class="mt-1 text-sm text-slate-500">Ubah filter atau kata kunci pencarian.</p>
                    </div><?php else: ?><div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200 text-sm">
                            <thead class="bg-slate-50 text-left text-xs uppercase text-slate-500">
                                <tr>
                                    <th class="px-5 py-3">Mahasiswa</th>
                                    <th class="px-5 py-3">Perusahaan / Posisi</th>
                                    <th class="px-5 py-3">Penilai</th>
                                    <th class="px-5 py-3">Nilai Akhir</th>
                                    <th class="px-5 py-3">Status</th>
                                    <th class="px-5 py-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100"><?php foreach ($items as $it): ?><tr>
                                        <td class="px-5 py-4">
                                            <div class="font-semibold"><?= e($it['mahasiswa_nama']) ?></div>
                                            <div class="text-xs text-slate-500">NIM <?= e($it['nim']) ?></div>
                                        </td>
                                        <td class="px-5 py-4">
                                            <div><?= e($it['nama_perusahaan']) ?></div>
                                            <div class="text-xs text-slate-500"><?= e($it['judul']) ?></div>
                                        </td>
                                        <td class="px-5 py-4"><span class="rounded-full bg-blue-50 px-2 py-1 text-xs font-semibold uppercase text-blue-700"><?= e($it['peran_penilai']) ?></span>
                                            <div class="mt-1 text-xs text-slate-500"><?= e($it['nama_penilai']) ?></div>
                                        </td>
                                        <td class="px-5 py-4"><?= $it['nilai_akhir'] !== null ? e((string)$it['nilai_akhir']) : '—' ?></td>
                                        <td class="px-5 py-4"><span class="rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700"><?= e($it['status_penilaian'] === 'perlu_revisi' ? 'Diajukan ulang' : 'Menunggu verifikasi') ?></span></td>
                                        <td class="px-5 py-4 text-right"><a href="<?= e(url($base . '?detail=' . (int)$it['penilaian_id'])) ?>" class="rounded-lg bg-blue-600 px-3 py-2 text-xs font-semibold text-white">Periksa</a></td>
                                    </tr><?php endforeach; ?></tbody>
                        </table>
                    </div>
                    <div class="flex items-center justify-between border-t border-slate-100 px-5 py-4"><span class="text-xs text-slate-500">Halaman <?= $pagination['page'] ?> dari <?= $pagination['totalPages'] ?></span>
                        <div class="flex gap-2"><?php if ($pagination['page'] > 1): ?><a class="rounded-lg border px-3 py-2 text-xs" href="<?= e(url($base . '?' . http_build_query($qs + ['page' => $pagination['page'] - 1]))) ?>">Sebelumnya</a><?php endif; ?><?php if ($pagination['page'] < $pagination['totalPages']): ?><a class="rounded-lg border px-3 py-2 text-xs" href="<?= e(url($base . '?' . http_build_query($qs + ['page' => $pagination['page'] + 1]))) ?>">Berikutnya</a><?php endif; ?></div>
                    </div><?php endif; ?>
            </section>
        </div>
    </main>
</body>

</html>