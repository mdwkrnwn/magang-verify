<?php
$base = url('/');
$active = 'logbook';

$formatStatus = static function ($status): string {
    $status = trim((string) $status);

    if ($status === '') {
        return 'Belum ditentukan';
    }

    return mb_convert_case(str_replace(['_', '-'], ' ', $status), MB_CASE_TITLE, 'UTF-8');
};

$isPendingValidation = static function ($day): bool {
    return $day['status_kehadiran'] === 'tidak_hadir'
        && $day['status_validasi'] === 'menunggu';
};

$renderValidationForm = static function ($day) use ($week): void {
?>
    <form
        method="POST"
        action="<?= e(url('/dashboard/tendik/logbook/validasi/' . (int) $day['id'])) ?>"
        class="w-full space-y-3">
        <input type="hidden" name="_csrf_token" value="<?= e(csrfToken()) ?>">
        <input type="hidden" name="week_id" value="<?= e((string) $week['id']) ?>">

        <textarea
            name="catatan"
            rows="2"
            class="w-full resize-y rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-blue-400 focus:ring-4 focus:ring-blue-50"
            placeholder="Catatan validasi (opsional)"></textarea>

        <div class="flex flex-wrap items-center gap-2">
            <button
                type="submit"
                name="decision"
                value="disetujui"
                class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-xs font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-100">
                Setujui
            </button>
            <button
                type="submit"
                name="decision"
                value="ditolak"
                class="inline-flex items-center justify-center rounded-lg border border-rose-200 bg-white px-4 py-2.5 text-xs font-semibold text-rose-600 transition hover:bg-rose-50 focus:outline-none focus:ring-4 focus:ring-rose-100">
                Tolak
            </button>
        </div>
    </form>
<?php
};

$renderValidationStatus = static function ($day) use ($formatStatus): void {
    $status = (string) ($day['status_validasi'] ?? '');

    if ($status === 'disetujui') {
        echo '<span class="inline-flex items-center rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700">Disetujui</span>';
    } elseif ($status === 'ditolak') {
        echo '<span class="inline-flex items-center rounded-full bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-700">Ditolak</span>';
    } else {
        echo '<span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-600">'
            . e($formatStatus($status))
            . '</span>';
    }
};
?>

<!DOCTYPE html>
<html lang="id">
<?php include __DIR__ . '/../../../../components/dashboard/tendik/Head.php'; ?>

<body class="min-h-screen overflow-x-hidden bg-slate-50 font-[Poppins] text-slate-900">
    <?php include __DIR__ . '/../../../../components/dashboard/tendik/Sidebar.php'; ?>
    <?php include __DIR__ . '/../../../../components/dashboard/shared/Header.php'; ?>

    <main class="min-h-screen pt-20 bg-slate-50 lg:ml-64">
        <div class="mx-auto max-w-[1600px] px-4 py-6 sm:px-6 sm:py-8 lg:px-8">

            <!-- Page heading -->
            <div class="mb-6">
                <a href="<?= e(url('/dashboard/tendik/logbook')) ?>"
                    class="inline-flex items-center gap-2 text-sm font-medium transition text-slate-500 hover:text-blue-600">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                    Kembali ke Validasi Logbook
                </a>

                <div class="mt-5">
                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-blue-600">Validasi kegiatan mahasiswa</p>
                    <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Validasi Logbook</h1>
                    <p class="mt-2 text-sm leading-6 text-slate-500">
                        Periksa catatan kehadiran dan bukti mahasiswa pada minggu ke-<?= e($week['minggu_ke']) ?>.
                    </p>
                </div>
            </div>

            <!-- Student summary -->
            <section class="mb-6 overflow-hidden bg-white border shadow-sm rounded-2xl border-slate-200">
                <div class="px-5 py-4 border-b border-slate-100 sm:px-6">
                    <h2 class="text-sm font-semibold text-slate-800">Informasi Mahasiswa</h2>
                </div>
                <div class="grid grid-cols-1 gap-5 p-5 sm:grid-cols-2 sm:p-6 xl:grid-cols-3">
                    <div>
                        <p class="text-xs font-medium text-slate-400">Mahasiswa</p>
                        <p class="mt-1.5 text-base font-semibold text-slate-900"><?= e($week['mahasiswa_nama']) ?></p>
                        <p class="mt-1 text-sm text-slate-500">NIM <?= e($week['nim']) ?></p>
                    </div>
                    <div class="pt-4 border-t border-slate-100 sm:border-l sm:border-t-0 sm:pl-5 sm:pt-0">
                        <p class="text-xs font-medium text-slate-400">Perusahaan</p>
                        <p class="mt-1.5 text-sm font-semibold text-slate-800"><?= e($week['nama_perusahaan']) ?></p>
                    </div>
                    <div class="pt-4 border-t border-slate-100 sm:col-span-2 xl:col-span-1 sm:xl:border-l sm:xl:pl-5 sm:xl:pt-0">
                        <p class="text-xs font-medium text-slate-400">Periode Logbook</p>
                        <p class="mt-1.5 text-sm font-semibold text-slate-800">Minggu ke-<?= e($week['minggu_ke']) ?></p>
                    </div>
                </div>
            </section>

            <!-- Daily entries -->
            <section class="overflow-hidden bg-white border shadow-sm rounded-2xl border-slate-200">
                <div class="flex flex-col gap-1 px-5 py-5 border-b border-slate-100 sm:px-6">
                    <h2 class="text-base font-semibold text-slate-900">Rincian Kehadiran Harian</h2>
                    <p class="text-sm text-slate-500">Tinjau kegiatan, alasan ketidakhadiran, dan bukti sebelum menentukan validasi.</p>
                </div>

                <?php if (empty($week['daily'])): ?>
                    <div class="px-5 py-16 text-center">
                        <div class="flex items-center justify-center w-12 h-12 mx-auto rounded-2xl bg-slate-100 text-slate-400">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z" />
                            </svg>
                        </div>
                        <p class="mt-4 text-sm font-semibold text-slate-700">Belum ada data kehadiran</p>
                        <p class="mt-1 text-xs text-slate-500">Data logbook harian mahasiswa akan muncul di sini.</p>
                    </div>
                <?php else: ?>

                    <!-- Desktop/tablet table -->
                    <div class="hidden overflow-x-auto md:block">
                        <table class="w-full min-w-[1050px] table-fixed text-left text-sm">
                            <colgroup>
                                <col class="w-40">
                                <col class="w-32">
                                <col>
                                <col class="w-32">
                                <col class="w-72">
                            </colgroup>
                            <thead>
                                <tr class="bg-slate-50 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                                    <th class="px-5 py-4">Tanggal</th>
                                    <th class="px-5 py-4">Kehadiran</th>
                                    <th class="px-5 py-4">Kegiatan / Alasan</th>
                                    <th class="px-5 py-4">Bukti</th>
                                    <th class="px-5 py-4">Keputusan Validasi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <?php foreach ($week['daily'] as $day): ?>
                                    <tr class="align-top transition hover:bg-slate-50/70">
                                        <td class="px-5 py-5">
                                            <p class="font-semibold text-slate-800"><?= e(date('D, d M Y', strtotime($day['tanggal']))) ?></p>
                                        </td>
                                        <td class="px-5 py-5">
                                            <?php if ($day['status_kehadiran'] === 'hadir'): ?>
                                                <span class="inline-flex rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700">Hadir</span>
                                            <?php else: ?>
                                                <span class="inline-flex shrink-0 whitespace-nowrap rounded-full bg-amber-50 px-3 py-1.5 text-xs font-semibold text-amber-700">Tidak Hadir</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-5 py-5">
                                            <p class="leading-6 break-words whitespace-pre-line text-slate-700"><?= e($day['kegiatan'] ?: '—') ?></p>
                                            <?php if ($day['status_kehadiran'] === 'tidak_hadir' && !empty($day['alasan_ketidakhadiran'])): ?>
                                                <div class="mt-3 rounded-lg bg-amber-50/70 px-3 py-2.5">
                                                    <p class="text-[11px] font-semibold uppercase tracking-wide text-amber-700">Alasan ketidakhadiran</p>
                                                    <p class="mt-1 text-xs leading-5 break-words whitespace-pre-line text-slate-600"><?= e($day['alasan_ketidakhadiran']) ?></p>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-5 py-5">
                                            <?php if (!empty($day['bukti_path'])): ?>
                                                <a href="<?= e(url('/dashboard/logbook/file/evidence/' . (int) $day['id'])) ?>"
                                                    target="_blank" rel="noopener noreferrer"
                                                    class="inline-flex items-center gap-2 px-3 py-2 text-xs font-semibold text-blue-700 transition border border-blue-100 rounded-lg whitespace-nowrap bg-blue-50 hover:border-blue-200 hover:bg-blue-100">
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                    </svg>
                                                    Lihat bukti
                                                </a>
                                            <?php else: ?>
                                                <span class="text-sm text-slate-400">Tidak ada</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-5 py-5">
                                            <?php if ($isPendingValidation($day)): ?>
                                                <?php $renderValidationForm($day); ?>
                                            <?php else: ?>
                                                <?php $renderValidationStatus($day); ?>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Mobile cards -->
                    <div class="divide-y divide-slate-100 md:hidden">
                        <?php foreach ($week['daily'] as $day): ?>
                            <article class="p-4 space-y-4 sm:p-5">
                                <div class="flex flex-wrap items-start justify-between gap-3">
                                    <div>
                                        <p class="text-xs font-medium text-slate-400">Tanggal</p>
                                        <p class="mt-1 text-sm font-semibold text-slate-800"><?= e(date('D, d M Y', strtotime($day['tanggal']))) ?></p>
                                    </div>
                                    <?php if ($day['status_kehadiran'] === 'hadir'): ?>
                                        <span class="inline-flex rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700">Hadir</span>
                                    <?php else: ?>
                                        <span class="inline-flex rounded-full bg-amber-50 px-3 py-1.5 text-xs font-semibold text-amber-700">Tidak Hadir</span>
                                    <?php endif; ?>
                                </div>

                                <div>
                                    <p class="text-xs font-semibold text-slate-400">Kegiatan</p>
                                    <p class="mt-1 text-sm leading-6 break-words whitespace-pre-line text-slate-700"><?= e($day['kegiatan'] ?: '—') ?></p>
                                </div>

                                <?php if ($day['status_kehadiran'] === 'tidak_hadir' && !empty($day['alasan_ketidakhadiran'])): ?>
                                    <div class="p-3 rounded-xl bg-amber-50/70">
                                        <p class="text-xs font-semibold text-amber-700">Alasan ketidakhadiran</p>
                                        <p class="mt-1 text-xs leading-5 break-words whitespace-pre-line text-slate-600"><?= e($day['alasan_ketidakhadiran']) ?></p>
                                    </div>
                                <?php endif; ?>

                                <div class="flex flex-wrap items-center justify-between gap-3 pt-3 border-t border-slate-100">
                                    <div>
                                        <p class="text-xs font-semibold text-slate-400">Bukti</p>
                                        <?php if (!empty($day['bukti_path'])): ?>
                                            <a href="<?= e(url('/dashboard/logbook/file/evidence/' . (int) $day['id'])) ?>"
                                                target="_blank" rel="noopener noreferrer"
                                                class="mt-1 inline-flex items-center gap-1.5 text-sm font-semibold text-blue-600 hover:text-blue-800">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                                Lihat bukti
                                            </a>
                                        <?php else: ?>
                                            <p class="mt-1 text-sm text-slate-400">Tidak ada</p>
                                        <?php endif; ?>
                                    </div>

                                    <div class="text-right">
                                        <p class="text-xs font-semibold text-slate-400">Keputusan Validasi</p>
                                        <div class="mt-1">
                                            <?php if (!$isPendingValidation($day)): ?>
                                                <?php $renderValidationStatus($day); ?>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>

                                <?php if ($isPendingValidation($day)): ?>
                                    <div class="p-3 border border-blue-100 rounded-xl bg-blue-50/40">
                                        <p class="mb-2 text-xs font-semibold text-slate-700">Tindakan Validasi</p>
                                        <?php $renderValidationForm($day); ?>
                                    </div>
                                <?php endif; ?>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>
        </div>
    </main>
</body>

</html>