<?php $active = 'penilaian';
$it = $detailItem;
$flashError = $_SESSION['flash_error'] ?? null;
unset($_SESSION['flash_error']); ?>
<!DOCTYPE html>
<html lang="id">
<?php include __DIR__ . '/../../../../components/dashboard/koordinatorMagang/Head.php'; ?>

<body class="bg-slate-50 font-[Poppins] text-gray-900 overflow-x-hidden"><?php include __DIR__ . '/../../../../components/dashboard/koordinatorMagang/Sidebar.php'; ?><?php include __DIR__ . '/../../../../components/dashboard/shared/Header.php'; ?>
    <main class="min-h-screen pt-20 bg-slate-50 lg:ml-64">
        <div class="px-4 py-6 mx-auto max-w-8xl sm:px-6 sm:py-8"><a href="<?= e(url('/dashboard/koordinator-magang/penilaian')) ?>"
                class="inline-flex items-center gap-2 mb-5 text-sm font-medium text-blue-600 transition-colors hover:text-blue-700">

                <svg xmlns="http://www.w3.org/2000/svg"
                    width="18"
                    height="18"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round">
                    <path d="m12 19-7-7 7-7" />
                    <path d="M19 12H5" />
                </svg>

                Kembali ke daftar verifikasi
            </a>
            <h1 class="text-2xl font-bold">Periksa Penilaian Magang</h1>
            <p class="mt-1 text-sm text-slate-500">Tinjau aspek dan catatan sebelum menyetujui atau meminta revisi.</p>
            <?php if ($flashError): ?><div class="p-4 mt-4 text-sm text-red-700 rounded-xl bg-red-50"><?= e($flashError) ?></div><?php endif; ?>
            <section class="p-5 mt-5 bg-white border rounded-2xl border-slate-200">
                <div class="flex flex-wrap justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-semibold"><?= e($it['mahasiswa_nama']) ?></h2>
                        <p class="text-sm text-slate-500">NIM <?= e($it['nim']) ?> · <?= e($it['nama_perusahaan']) ?></p>
                        <p class="mt-1 text-sm"><?= e($it['judul']) ?></p>
                    </div><span class="px-3 py-1 text-xs font-semibold text-blue-700 uppercase rounded-full h-fit bg-blue-50">Penilaian <?= e($it['peran_penilai']) ?></span>
                </div>
                <div class="grid gap-3 mt-4 sm:grid-cols-2">
                    <div class="p-3 text-sm rounded-lg bg-slate-50"><span class="text-xs text-slate-500">Periode</span>
                        <p class="mt-1 font-medium"><?= e($it['tanggal_mulai']) ?> – <?= e($it['tanggal_selesai']) ?></p>
                    </div>
                    <div class="p-3 text-sm rounded-lg bg-slate-50"><span class="text-xs text-slate-500">Penilai</span>
                        <p class="mt-1 font-medium"><?= e($it['nama_penilai']) ?></p>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3 mt-5 sm:grid-cols-3"><?php foreach (['nilai_kedisiplinan' => 'Kedisiplinan', 'nilai_komunikasi' => 'Komunikasi', 'nilai_kerja_sama' => 'Kerja sama', 'nilai_tanggung_jawab' => 'Tanggung jawab', 'nilai_keterampilan' => 'Keterampilan', 'nilai_akhir' => 'Nilai akhir'] as $field => $label): ?><div class="p-4 border rounded-xl border-slate-100">
                            <p class="text-xs text-slate-500"><?= e($label) ?></p>
                            <p class="mt-1 text-xl font-semibold"><?= $it[$field] !== null ? e((string)$it[$field]) : '—' ?></p>
                        </div><?php endforeach; ?></div>
                <?php if (!empty($it['catatan'])): ?><div class="p-4 mt-4 rounded-xl bg-slate-50">
                        <p class="text-xs font-semibold text-slate-500">Catatan Penilai</p>
                        <p class="mt-2 text-sm whitespace-pre-line"><?= e($it['catatan']) ?></p>
                    </div><?php endif; ?>
            </section>
            <form method="POST" action="<?= e(url('/dashboard/koordinator-magang/penilaian/proses/' . (int)$it['penilaian_id'])) ?>" class="p-5 mt-5 bg-white border rounded-2xl border-slate-200"><input type="hidden" name="_csrf_token" value="<?= e(csrfToken()) ?>"><label class="block text-sm font-medium">Catatan Koordinator <span class="font-normal text-slate-400">(wajib jika meminta revisi)</span></label><textarea name="catatan" rows="4" maxlength="5000" class="mt-2 w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm" placeholder="Tuliskan hasil pemeriksaan atau alasan revisi..."></textarea>
                <div class="flex flex-col-reverse gap-2 mt-4 sm:flex-row sm:justify-end"><button name="keputusan" value="perlu_revisi" class="rounded-lg border border-amber-300 px-4 py-2.5 text-sm font-semibold text-amber-700">Minta Revisi</button><button name="keputusan" value="disetujui" class="rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white">Setujui Penilaian</button></div>
            </form>
        </div>
    </main>
</body>

</html>