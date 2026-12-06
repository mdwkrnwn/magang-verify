<?php
$monitoringData = is_array($monitoringData ?? null) ? $monitoringData : [];
$statusClasses = [
    'persiapan' => 'bg-blue-50 text-blue-700',
    'berlangsung' => 'bg-emerald-50 text-emerald-700',
    'menunggu_penilaian' => 'bg-amber-50 text-amber-700',
    'selesai' => 'bg-violet-50 text-violet-700',
    'dibatalkan' => 'bg-red-50 text-red-700',
];
?>
<section class="overflow-hidden bg-white border border-slate-100 shadow-sm rounded-2xl">
    <div class="flex flex-col gap-1 px-5 py-4 border-b border-slate-100 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h2 class="font-semibold text-slate-900">Monitoring Mahasiswa</h2>
            <p class="mt-1 text-xs text-slate-500">Progres periode dan logbook dari penempatan bimbingan Anda.</p>
        </div>
        <span class="text-xs font-medium text-slate-500"><?= e((string) count($monitoringData)) ?> penempatan</span>
    </div>

    <?php if ($monitoringData): ?>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[1050px] text-sm">
                <thead class="text-xs text-left text-slate-500 bg-slate-50">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Mahasiswa</th>
                        <th class="px-5 py-3 font-semibold">Perusahaan</th>
                        <th class="px-5 py-3 font-semibold">Periode magang</th>
                        <th class="px-5 py-3 font-semibold">Status</th>
                        <th class="px-5 py-3 font-semibold">Progres magang</th>
                        <th class="px-5 py-3 font-semibold">Progres logbook</th>
                        <th class="px-5 py-3 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php foreach ($monitoringData as $mahasiswa): ?>
                        <?php
                        $status = (string) $mahasiswa['status'];
                        $statusClass = $statusClasses[$status] ?? 'bg-slate-100 text-slate-600';
                        ?>
                        <tr
                            data-monitoring-row
                            data-search="<?= e($mahasiswa['nama'] . ' ' . $mahasiswa['nim'] . ' ' . $mahasiswa['mitra']) ?>"
                            data-status="<?= e($status) ?>"
                            class="transition hover:bg-slate-50/70"
                        >
                            <td class="px-5 py-4">
                                <div class="font-semibold text-slate-900"><?= e($mahasiswa['nama']) ?></div>
                                <div class="mt-1 text-xs text-slate-500">NIM <?= e($mahasiswa['nim'] ?: '-') ?></div>
                            </td>
                            <td class="px-5 py-4 font-medium text-slate-700"><?= e($mahasiswa['mitra']) ?></td>
                            <td class="px-5 py-4 whitespace-nowrap text-slate-600"><?= e($mahasiswa['periode']) ?></td>
                            <td class="px-5 py-4">
                                <span class="inline-flex px-2.5 py-1 text-xs font-semibold rounded-full <?= e($statusClass) ?>"><?= e($mahasiswa['status_label']) ?></span>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-24 h-2 overflow-hidden rounded-full bg-slate-100" role="progressbar" aria-valuenow="<?= e((string) $mahasiswa['progress_magang']) ?>" aria-valuemin="0" aria-valuemax="100" aria-label="Progres magang">
                                        <div class="h-full bg-blue-600 rounded-full" style="width: <?= e((string) $mahasiswa['progress_magang']) ?>%"></div>
                                    </div>
                                    <span class="text-xs font-medium text-slate-600"><?= e((string) $mahasiswa['progress_magang']) ?>%</span>
                                </div>
                            </td>
                            <td class="px-5 py-4">
                                <div class="text-xs font-medium text-slate-700">
                                    <?= (int) $mahasiswa['logbook_hari_total'] > 0
                                        ? e((string) $mahasiswa['logbook_hari_terisi']) . ' / ' . e((string) $mahasiswa['logbook_hari_total']) . ' hari'
                                        : 'Belum ada logbook' ?>
                                </div>
                                <div class="w-28 h-1.5 mt-2 overflow-hidden rounded-full bg-slate-100" role="progressbar" aria-valuenow="<?= e((string) $mahasiswa['logbook_progress']) ?>" aria-valuemin="0" aria-valuemax="100" aria-label="Progres logbook">
                                    <div class="h-full bg-emerald-500 rounded-full" style="width: <?= e((string) $mahasiswa['logbook_progress']) ?>%"></div>
                                </div>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex justify-end gap-2">
                                    <a href="<?= e(url('/dashboard/dosen/monitoring/detail/' . (int) $mahasiswa['id'])) ?>" class="inline-flex items-center px-3 py-2 text-xs font-semibold text-blue-700 border border-blue-100 rounded-lg hover:bg-blue-50">Detail</a>
                                    <?php if (!empty($mahasiswa['assessment_available'])): ?>
                                        <a href="<?= e(url('/dashboard/dosen/penilaian')) ?>" class="inline-flex items-center px-3 py-2 text-xs font-semibold text-white bg-blue-600 rounded-lg hover:bg-blue-700">Penilaian</a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div id="emptyMonitoringState" class="hidden px-5 py-10 text-sm text-center text-slate-500">Tidak ada mahasiswa yang sesuai dengan pencarian atau filter.</div>
    <?php else: ?>
        <div id="emptyMonitoringState" class="px-5 py-12 text-center">
            <div class="flex items-center justify-center w-12 h-12 mx-auto mb-4 text-slate-400 bg-slate-100 rounded-full">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <h3 class="font-semibold text-slate-700">Belum ada mahasiswa bimbingan</h3>
            <p class="mt-1 text-sm text-slate-500">Penempatan mahasiswa yang ditugaskan kepada Anda akan muncul di sini.</p>
        </div>
    <?php endif; ?>
</section>
