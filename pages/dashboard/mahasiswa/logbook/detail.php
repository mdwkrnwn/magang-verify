<?php
$base = url('/');
$active = 'logbook';
$week = $week ?? [];
$completeness = $week['completeness'] ?? [];
$filledDays = $filledDays ?? (int) ($completeness['filled'] ?? 0);
$totalDays = (int) ($completeness['expected'] ?? 0);
$signatures = $week['signatures'] ?? [];
$locked = in_array($week['status'] ?? '', ['menunggu_dosen', 'disetujui'], true);
?>
<!DOCTYPE html>
<html lang="id">
<?php include __DIR__ . '/../../../../components/dashboard/mahasiswa/Head.php'; ?>

<body class="bg-slate-50 font-[Poppins] text-gray-900 overflow-x-hidden">
    <?php include __DIR__ . '/../../../../components/dashboard/mahasiswa/Sidebar.php'; ?>
    <?php include __DIR__ . '/../../../../components/dashboard/shared/Header.php'; ?>
    <main class="min-h-screen pt-20 bg-slate-50 lg:ml-64">
        <div class="px-4 py-6 mx-auto sm:px-6 sm:py-8 lg:px-8 max-w-8xl">
            <div class="flex flex-col gap-4 mb-6 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <a
                        href="<?= e(url('/dashboard/mahasiswa/logbook')) ?>"
                        class="inline-flex items-center gap-2 text-sm font-medium text-blue-600 transition-colors hover:text-blue-700">

                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="w-4 h-4 shrink-0"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true">
                            <path d="m12 19-7-7 7-7" />
                            <path d="M19 12H5" />
                        </svg>

                        <span>Kembali ke Logbook</span>
                    </a>
                    <h1 class="mt-3 text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">Minggu <?= e((string) $week['minggu_ke']) ?></h1>
                    <p class="mt-1 text-sm text-gray-500"><?= e(date('d M Y', strtotime($week['tanggal_mulai']))) ?> – <?= e(date('d M Y', strtotime($week['tanggal_selesai']))) ?> · <?= e($week['nama_perusahaan']) ?></p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <a href="<?= e(url('/dashboard/mahasiswa/logbook/download/' . (int) $week['id'])) ?>" class="inline-flex items-center justify-center px-4 py-2.5 text-sm font-semibold text-gray-700 bg-white border border-gray-200 rounded-xl hover:bg-gray-50">Download Minggu</a>
                    <?php if (!$locked && $filledDays < $totalDays): ?>
                        <a href="<?= e(url('/dashboard/mahasiswa/logbook/hari/tambah/' . (int) $week['id'])) ?>" class="inline-flex items-center justify-center px-4 py-2.5 text-sm font-semibold text-white bg-blue-600 rounded-xl hover:bg-blue-700">Tambah Hari</a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 mb-5 sm:grid-cols-2 xl:grid-cols-4">
                <div class="p-4 bg-white border border-gray-100 shadow-sm rounded-2xl">
                    <p class="text-xs text-gray-400">Hari terisi</p>
                    <p class="mt-1 text-xl font-bold text-gray-900"><?= e((string) $filledDays) ?> / <?= e((string) $totalDays) ?></p>
                </div>
                <div class="p-4 bg-white border border-gray-100 shadow-sm rounded-2xl">
                    <p class="text-xs text-gray-400">Validasi menunggu</p>
                    <p class="mt-1 text-xl font-bold text-amber-600"><?= e((string) $completeness['pending_validation']) ?></p>
                </div>
                <div class="p-4 bg-white border border-gray-100 shadow-sm rounded-2xl">
                    <p class="text-xs text-gray-400">Validasi ditolak</p>
                    <p class="mt-1 text-xl font-bold <?= (int) ($completeness['rejected_validation'] ?? 0) > 0 ? 'text-red-600' : 'text-gray-900' ?>"><?= e((string) ($completeness['rejected_validation'] ?? 0)) ?></p>
                </div>
                <div class="p-4 bg-white border border-gray-100 shadow-sm rounded-2xl">
                    <p class="text-xs text-gray-400">Status</p>
                    <p class="mt-1 text-sm font-semibold text-gray-900"><?= e($week['status_label']) ?></p>
                </div>
            </div>

            <?php if ($locked): ?>
                <div class="p-4 mb-5 text-sm text-blue-800 border border-blue-200 bg-blue-50 rounded-xl">Mitra sudah menandatangani minggu ini. Data dikunci untuk menjaga keutuhan dokumen yang telah disahkan.</div>
            <?php elseif (!empty($week['had_previous_signature']) && ($week['status'] ?? '') === 'draft'): ?>
                <div class="p-4 mb-5 text-sm border text-amber-800 bg-amber-50 border-amber-200 rounded-xl">Isi minggu berubah setelah tanda tangan mahasiswa sebelumnya. Tanda tangan tersebut tidak lagi berlaku untuk versi terbaru. Silakan tanda tangan ulang.</div>
            <?php endif; ?>

            <?php if (!empty($completeness['missing'])): ?>
    <div class="p-4 mb-5 text-sm border rounded-xl <?= !empty($completeness['complete'])
        ? 'text-blue-800 bg-blue-50 border-blue-200'
        : 'text-amber-800 bg-amber-50 border-amber-200' ?>">
        <?php if (!empty($completeness['complete'])): ?>
            <strong>Informasi tanggal kosong.</strong>
        <?php else: ?>
            <strong>Belum lengkap.</strong>
        <?php endif; ?>

        Tanggal yang belum memiliki logbook:
        <?= e(implode(', ', array_map(
            fn($d) => date('d M Y', strtotime($d)),
            $completeness['missing']
        ))) ?>.
    </div>
<?php endif; ?>

            <?php if (!empty($completeness['pending_validation'])): ?>
                <div class="p-4 mb-5 text-sm border text-amber-800 bg-amber-50 border-amber-200 rounded-xl" role="status">
                    <strong>Menunggu validasi.</strong> <?= e((string) $completeness['pending_validation']) ?> catatan ketidakhadiran masih menunggu validasi. Tanda tangan minggu belum tersedia sampai validasi selesai.
                </div>
            <?php endif; ?>

            <?php if (!empty($completeness['rejected_validation'])): ?>
                <div class="p-4 mb-5 text-sm text-red-800 border border-red-200 bg-red-50 rounded-xl" role="alert">
                    <strong>Ada validasi ketidakhadiran yang ditolak.</strong> Periksa catatan validator pada baris aktivitas terkait. Anda dapat memperbaiki data sebelum Mitra menandatangani minggu; perubahan akan meminta validasi ulang bila status tetap tidak hadir.
                </div>
            <?php endif; ?>


            <section class="overflow-hidden bg-white border border-gray-200 shadow-sm rounded-2xl">

                <!-- Header -->
                <div class="flex flex-col gap-1 px-5 py-4 border-b border-gray-100 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="text-base font-semibold text-gray-900">
                            Aktivitas Harian
                        </h2>
                        <p class="mt-1 text-xs text-gray-500">
                            Rincian kehadiran dan kegiatan selama minggu ini.
                        </p>
                    </div>

                    <span class="inline-flex items-center self-start px-3 py-1 text-xs font-medium text-gray-600 bg-gray-100 rounded-full sm:self-center">
                        <?= count($week['daily'] ?? []) ?> Hari Terisi
                    </span>
                </div>

                <!-- Table -->
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[850px] text-sm">
                        <thead>
                            <tr class="bg-gray-50/80">
                                <th class="px-5 py-3.5 text-xs font-semibold tracking-wide text-left text-gray-500">
                                    Hari, Tanggal
                                </th>
                                <th class="px-4 py-3.5 text-xs font-semibold tracking-wide text-left text-gray-500">
                                    Jam Masuk
                                </th>
                                <th class="px-4 py-3.5 text-xs font-semibold tracking-wide text-left text-gray-500">
                                    Jam Pulang
                                </th>
                                <th class="px-4 py-3.5 text-xs font-semibold tracking-wide text-left text-gray-500">
                                    Kegiatan
                                </th>
                                <th class="px-4 py-3.5 text-xs font-semibold tracking-wide text-left text-gray-500">
                                    Status
                                </th>
                                <th class="w-20 px-5 py-3.5 text-xs font-semibold tracking-wide text-right text-gray-500">
                                    Aksi
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">
                            <?php foreach (($week['daily'] ?? []) as $day): ?>
                                <tr class="transition-colors hover:bg-gray-50/70">

                                    <!-- Tanggal -->
                                    <td class="px-5 py-4 align-top">
                                        <p class="font-semibold text-gray-800">
                                            <?= e(date('D, d M Y', strtotime($day['tanggal']))) ?>
                                        </p>
                                    </td>

                                    <!-- Jam Masuk -->
                                    <td class="px-4 py-4 align-top whitespace-nowrap">
                                        <span class="text-gray-700">
                                            <?= e($day['jam_masuk'] ?: '-') ?>
                                        </span>
                                    </td>

                                    <!-- Jam Pulang -->
                                    <td class="px-4 py-4 align-top whitespace-nowrap">
                                        <span class="text-gray-700">
                                            <?= e($day['jam_pulang'] ?: '-') ?>
                                        </span>
                                    </td>

                                    <!-- Kegiatan -->
                                    <td class="px-4 py-4 align-top">
                                        <div class="max-w-sm leading-6 text-gray-700 break-words whitespace-pre-line">
                                            <?= e($day['kegiatan']) ?>
                                        </div>

                                        <?php if ($day['status_kehadiran'] === 'tidak_hadir'): ?>
                                            <div class="flex gap-1.5 mt-2 text-xs leading-5 text-amber-700">
                                                <svg
                                                    xmlns="http://www.w3.org/2000/svg"
                                                    class="w-4 h-4 mt-0.5 shrink-0"
                                                    viewBox="0 0 24 24"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    stroke-width="1.8"
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    aria-hidden="true">
                                                    <path d="M12 9v4" />
                                                    <path d="M12 17h.01" />
                                                    <path d="M10.3 3.9 2.7 17a2 2 0 0 0 1.7 3h15.2a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z" />
                                                </svg>
                                                <span>
                                                    Alasan: <?= e($day['alasan_ketidakhadiran']) ?>
                                                </span>
                                            </div>
                                        <?php endif; ?>
                                    </td>

                                    <!-- Status -->
                                    <td class="px-4 py-4 align-top">
                                        <?php
                                        $daily = $day;
                                        include __DIR__ . '/../../../../components/dashboard/mahasiswa/logbook/DailyValidationStatus.php';
                                        ?>
                                    </td>

                                    <!-- Aksi -->
                                    <td class="px-5 py-4 text-right align-top">
                                        <?php if (!$locked): ?>
                                            <a
                                                href="<?= e(url('/dashboard/mahasiswa/logbook/hari/edit/' . (int) $day['id'])) ?>"
                                                class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-blue-600 transition-colors rounded-lg hover:bg-blue-50 hover:text-blue-700">

                                                <svg
                                                    xmlns="http://www.w3.org/2000/svg"
                                                    class="w-3.5 h-3.5"
                                                    viewBox="0 0 24 24"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    stroke-width="1.8"
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    aria-hidden="true">
                                                    <path d="m16 4 4 4" />
                                                    <path d="M4 20h4l11-11a2.8 2.8 0 0 0-4-4L4 16v4Z" />
                                                </svg>

                                                Edit
                                            </a>
                                        <?php else: ?>
                                            <span class="text-xs text-gray-300">—</span>
                                        <?php endif; ?>
                                    </td>

                                </tr>
                            <?php endforeach; ?>

                            <!-- Empty State -->
                            <?php if (empty($week['daily'])): ?>
                                <tr>
                                    <td colspan="6" class="px-5 text-center py-14">
                                        <div class="flex flex-col items-center">
                                            <div class="flex items-center justify-center w-12 h-12 text-gray-400 bg-gray-100 rounded-2xl">
                                                <svg
                                                    xmlns="http://www.w3.org/2000/svg"
                                                    class="w-6 h-6"
                                                    viewBox="0 0 24 24"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    stroke-width="1.8"
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    aria-hidden="true">
                                                    <rect x="3" y="5" width="18" height="16" rx="2" />
                                                    <path d="M16 3v4M8 3v4M3 10h18" />
                                                </svg>
                                            </div>

                                            <p class="mt-3 text-sm font-semibold text-gray-800">
                                                Belum ada aktivitas harian
                                            </p>

                                            <p class="mt-1 text-xs text-gray-500">
                                                Aktivitas harian untuk minggu ini belum tersedia.
                                            </p>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>


            <section class="p-5 mt-5 bg-white border border-gray-100 shadow-sm rounded-2xl">
                <h2 class="text-base font-semibold text-gray-900">Tanda Tangan</h2>
                <div class="grid grid-cols-1 gap-4 mt-4 md:grid-cols-3">
                    <?php foreach ([['mahasiswa', 'Mahasiswa'], ['mitra', 'Mitra'], ['dosen', 'Dosen Pembimbing']] as [$stage, $label]): ?>
                        <div class="p-4 border border-gray-100 rounded-xl bg-gray-50">
                            <p class="text-xs font-semibold text-gray-500"><?= e($label) ?></p>
                            <?php if (!empty($signatures[$stage])): ?>
                                <img src="<?= e(url('/dashboard/logbook/file/signature/' . (int) $signatures[$stage]['id'])) ?>" alt="Tanda tangan <?= e($label) ?>" class="object-contain w-full h-24 p-2 mt-3 bg-white border border-gray-200 rounded-lg" onerror="this.classList.add('hidden'); this.nextElementSibling?.classList.remove('hidden');">
                                <p class="mt-2 text-xs font-medium text-gray-700"><?= e($signatures[$stage]['penanda_tangan_nama']) ?></p>
                                <div class="items-center justify-center hidden h-24 mt-3 text-xs text-red-500 border border-red-100 rounded-lg bg-red-50">Tanda tangan tidak dapat ditampilkan.</div>
                                <p class="mt-1 text-[10px] text-gray-400"><?= e(date('d M Y H:i', strtotime($signatures[$stage]['ditandatangani_pada']))) ?></p>
                            <?php else: ?>
                                <div class="flex items-center justify-center h-20 mt-3 text-xs text-gray-400 bg-white border border-gray-200 border-dashed rounded-lg">Belum ditandatangani</div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>

            <?php if (($week['status'] ?? '') === 'draft' && ($completeness['complete'] ?? false) && ($completeness['period_ended'] ?? false)): ?>
                <div class="mt-5">
                    <?php
                    $signatureAction = url('/dashboard/mahasiswa/logbook/tanda-tangan/' . (int) $week['id']);
                    $signatureButtonLabel = 'Tanda Tangani Minggu';
                    $signatureStageLabel = 'Tanda Tangan Mahasiswa';
                    include __DIR__ . '/../../../../components/dashboard/logbook/SignaturePad.php';
                    ?>
                </div>
            <?php elseif (($week['status'] ?? '') === 'draft'): ?>
                <div class="p-4 mt-5 text-sm text-gray-600 border border-gray-200 bg-gray-50 rounded-xl">
                    Tanda tangan mahasiswa tersedia setelah periode minggu berakhir,
                    minimal 5 hari kegiatan terisi, dan tidak ada validasi ketidakhadiran
                    yang masih menunggu atau ditolak.
                </div>
<?php endif; ?>
        </div>
        
    </main>
</body>

</html>