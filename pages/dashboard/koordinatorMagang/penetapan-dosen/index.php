<?php

$base = url('/');
$active = 'penetapan-dosen';

$totalPeserta = is_countable($assignments) ? count($assignments) : 0;
$totalSudahAdaPembimbing = 0;
$totalBelumAdaPembimbing = 0;

foreach ($assignments as $assignment) {
    if (!empty($assignment['penugasan_id'])) {
        $totalSudahAdaPembimbing++;
    } else {
        $totalBelumAdaPembimbing++;
    }
}

?>

<!DOCTYPE html>
<html lang="id">

<?php include __DIR__ . '/../../../../components/dashboard/koordinatorMagang/Head.php'; ?>

<body class="overflow-x-hidden bg-slate-50 font-[Poppins] text-slate-900 antialiased">

    <?php include __DIR__ . '/../../../../components/dashboard/koordinatorMagang/Sidebar.php'; ?>
    <?php include __DIR__ . '/../../../../components/dashboard/shared/Header.php'; ?>


    <main class="min-h-screen pt-20 bg-slate-50 lg:ml-64">
        <div class="mx-auto max-w-[1600px] px-4 py-6 sm:px-6 lg:px-8 lg:py-8">

            <!-- Page heading -->
            <div class="flex flex-col gap-4 mb-7 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <div class="mb-2 flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.16em] text-blue-600">
                        <span class="h-1.5 w-1.5 rounded-full bg-blue-600"></span>
                        Manajemen Magang
                    </div>
                    <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                        Penetapan Dosen Pembimbing
                    </h1>
                    <p class="max-w-2xl mt-2 text-sm leading-6 text-slate-500">
                        Kelola proses magang dan atur dosen pembimbing mahasiswa dalam satu tempat.
                        Setiap penetapan atau penggantian disertai alasan.
                    </p>
                </div>
            </div>

            <!-- Notifications -->
            <?php if ($success): ?>
                <div role="status" class="mb-6 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3.5 text-sm text-emerald-800 shadow-sm">
                    <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 13 4 4L19 7" />
                    </svg>
                    <span>Penugasan dosen berhasil disimpan.</span>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div role="alert" class="mb-6 flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3.5 text-sm text-red-800 shadow-sm">
                    <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v4m0 4h.01M10.3 3.8 1.9 18.2A2 2 0 0 0 3.6 21h16.8a2 2 0 0 0 1.7-2.8L13.7 3.8a2 2 0 0 0-3.4 0Z" />
                    </svg>
                    <span><?= e($error) ?></span>
                </div>
            <?php endif; ?>

            <!-- Overview -->
            <section class="grid grid-cols-1 gap-4 mb-7 sm:grid-cols-3">
                <div class="p-5 bg-white border shadow-sm rounded-2xl border-slate-200">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-slate-500">Total Peserta</p>
                        <span class="flex items-center justify-center w-10 h-10 text-blue-600 rounded-xl bg-blue-50">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m16 0v-2a4 4 0 0 0-3-3.87M14 3.13a4 4 0 0 1 0 7.75M10 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z" />
                            </svg>
                        </span>
                    </div>
                    <p class="mt-3 text-3xl font-bold tracking-tight text-slate-900"><?= $totalPeserta ?></p>
                    <p class="mt-1 text-xs text-slate-400">Mahasiswa dalam proses magang</p>
                </div>

                <div class="p-5 bg-white border shadow-sm rounded-2xl border-slate-200">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-slate-500">Sudah Ditugaskan</p>
                        <span class="flex items-center justify-center w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m5 12 4 4L19 6" />
                            </svg>
                        </span>
                    </div>
                    <p class="mt-3 text-3xl font-bold tracking-tight text-slate-900"><?= $totalSudahAdaPembimbing ?></p>
                    <p class="mt-1 text-xs text-slate-400">Telah memiliki dosen pembimbing</p>
                </div>

                <div class="p-5 bg-white border shadow-sm rounded-2xl border-slate-200">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-slate-500">Belum Ditugaskan</p>
                        <span class="flex items-center justify-center w-10 h-10 rounded-xl bg-amber-50 text-amber-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4m0 4h.01M10.3 3.8 1.9 18.2A2 2 0 0 0 3.6 21h16.8a2 2 0 0 0 1.7-2.8L13.7 3.8a2 2 0 0 0-3.4 0Z" />
                            </svg>
                        </span>
                    </div>
                    <p class="mt-3 text-3xl font-bold tracking-tight text-slate-900"><?= $totalBelumAdaPembimbing ?></p>
                    <p class="mt-1 text-xs text-slate-400">Menunggu penetapan pembimbing</p>
                </div>
            </section>

            <!-- Create internship process -->
            <section class="overflow-hidden bg-white border shadow-sm mb-7 rounded-2xl border-slate-200">
                <details class="group">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 px-5 py-5 sm:px-6 [&::-webkit-details-marker]:hidden">
                        <div class="flex items-center gap-3">
                            <div class="flex items-center justify-center text-white bg-blue-600 h-11 w-11 shrink-0 rounded-xl">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 5v14m-7-7h14" />
                                </svg>
                            </div>
                            <div>
                                <h2 class="font-semibold text-slate-900">Buat Proses Magang</h2>
                                <p class="mt-1 text-sm text-slate-500">Tambahkan mahasiswa yang pengajuannya telah diterima Mitra.</p>
                            </div>
                        </div>
                        <span class="flex items-center justify-center transition rounded-lg h-9 w-9 shrink-0 bg-slate-100 text-slate-500 group-open:rotate-45">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-width="2" d="M12 5v14m-7-7h14" />
                            </svg>
                        </span>
                    </summary>
                    <div class="border-t border-slate-100">
                        <form method="POST"
                            action="<?= e(url('/dashboard/koordinator-magang/penetapan-dosen')) ?>"
                            class="grid grid-cols-1 gap-4 p-5 sm:p-6 md:grid-cols-[minmax(0,1fr)_auto] md:items-end">

                            <input type="hidden" name="_csrf_token" value="<?= e(csrfToken()) ?>">
                            <input type="hidden" name="mode" value="create_process">

                            <div>
                                <label for="mahasiswa_id" class="block mb-2 text-sm font-semibold text-slate-700">
                                    Pilih Mahasiswa
                                </label>
                                <select id="mahasiswa_id" name="mahasiswa_id" required
                                    class="block w-full px-4 py-3 text-sm transition border outline-none rounded-xl border-slate-200 bg-slate-50 text-slate-700 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10">
                                    <option value="">Cari atau pilih mahasiswa</option>
                                    <?php foreach ($eligibleStudents as $student): ?>
                                        <option value="<?= e((string) $student['mahasiswa_id']) ?>">
                                            <?= e((string) $student['mahasiswa_nama']) ?> · <?= e((string) $student['nim']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>

                                <?php if (empty($eligibleStudents)): ?>
                                    <p class="mt-2 flex items-center gap-1.5 text-xs text-amber-700">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v4m0 4h.01" />
                                        </svg>
                                        Tidak ada pengajuan yang telah diterima Mitra dan menunggu penetapan dosen.
                                    </p>
                                <?php else: ?>
                                    <p class="mt-2 text-xs text-slate-400">Hanya mahasiswa dengan pengajuan diterima Mitra dan belum memiliki dosen pembimbing yang ditampilkan.</p>
                                <?php endif; ?>
                            </div>

                            <button type="submit"
                                <?= empty($eligibleStudents) ? 'disabled' : '' ?>
                                class="inline-flex min-h-[46px] items-center justify-center mb-6 gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-sm shadow-blue-200 transition hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-500/20 disabled:cursor-not-allowed disabled:bg-slate-300 disabled:shadow-none">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v14m-7-7h14" />
                                </svg>
                                Buat Proses Magang
                            </button>
                        </form>
                    </div>
                </details>
            </section>

            <!-- Participants -->
            <section class="overflow-hidden bg-white border shadow-sm rounded-2xl border-slate-200">
                <div class="px-5 py-5 border-b border-slate-100 sm:px-6">
                    <div class="flex flex-col gap-4">
                        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                            <div>
                                <h2 class="font-semibold text-slate-900">Daftar Peserta Magang</h2>
                                <p class="mt-1 text-sm text-slate-500">Pilih mahasiswa untuk menetapkan atau mengganti dosen pembimbing.</p>
                            </div>
                            <span class="text-xs text-slate-400"><?= $totalPeserta ?> mahasiswa</span>
                        </div>
                        <?php if (!empty($assignments)): ?>
                            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                <div class="flex flex-wrap gap-2" role="group" aria-label="Filter status peserta">
                                    <button type="button" data-status-tab="all" aria-pressed="true" class="status-tab rounded-lg bg-blue-600 px-3.5 py-2 text-xs font-semibold text-white">Semua <span class="ml-1 opacity-80"><?= $totalPeserta ?></span></button>
                                    <button type="button" data-status-tab="unassigned" aria-pressed="false" class="status-tab rounded-lg bg-slate-100 px-3.5 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-200">Belum ditetapkan <span class="ml-1"><?= $totalBelumAdaPembimbing ?></span></button>
                                    <button type="button" data-status-tab="assigned" aria-pressed="false" class="status-tab rounded-lg bg-slate-100 px-3.5 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-200">Sudah ditetapkan <span class="ml-1"><?= $totalSudahAdaPembimbing ?></span></button>
                                </div>
                                <div class="relative w-full sm:max-w-xs">
                                    <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <circle cx="11" cy="11" r="7" stroke-width="1.8" />
                                        <path stroke-linecap="round" stroke-width="1.8" d="m16 16 4 4" />
                                    </svg>
                                    <input id="searchParticipant" type="search" placeholder="Cari nama, NIM, atau ID proses..." class="w-full rounded-xl border border-slate-200 bg-slate-50 py-2.5 pl-10 pr-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10">
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <?php if (!empty($assignments)): ?>
                    <div id="participantList" class="divide-y divide-slate-100">
                        <?php foreach ($assignments as $item): ?>
                            <?php
                            $hasSupervisor = !empty($item['penugasan_id']);
                            $studentName = (string) $item['mahasiswa_nama'];
                            $studentInitial = function_exists('mb_substr')
                                ? mb_strtoupper(mb_substr($studentName, 0, 1, 'UTF-8'), 'UTF-8')
                                : strtoupper(substr($studentName, 0, 1));
                            ?>

                            <article
                                data-participant
                                data-status="<?= $hasSupervisor ? 'assigned' : 'unassigned' ?>"
                                data-search="<?= e(strtolower($studentName . ' ' . (string) $item['nim'] . ' ' . (string) $item['proses_magang_id'])) ?>"
                                class="p-4 m-4 transition bg-white border shadow-sm rounded-2xl border-slate-200 hover:border-blue-200 hover:shadow-md sm:m-5 sm:p-5">

                                <div class="flex flex-col gap-4 xl:flex-row xl:items-start xl:justify-between">
                                    <!-- Student profile -->
                                    <div class="flex min-w-0 items-start gap-3.5">
                                        <div class="flex items-center justify-center w-12 h-12 text-base font-bold text-blue-700 shrink-0 rounded-2xl bg-blue-50">
                                            <?= e($studentInitial) ?>
                                        </div>
                                        <div class="min-w-0">
                                            <div class="flex flex-wrap items-center gap-2">
                                                <h3 class="font-semibold text-slate-900">
                                                    <?= e($studentName) ?>
                                                </h3>

                                                <?php if ($hasSupervisor): ?>
                                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-[11px] font-semibold text-emerald-700">
                                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                                        Sudah ditugaskan
                                                    </span>
                                                <?php else: ?>
                                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-2.5 py-1 text-[11px] font-semibold text-amber-700">
                                                        <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                                        Menunggu pembimbing
                                                    </span>
                                                <?php endif; ?>
                                            </div>

                                            <div class="mt-1.5 flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-slate-500">
                                                <span>NIM: <strong class="font-medium text-slate-700"><?= e((string) $item['nim']) ?></strong></span>
                                                <span class="text-slate-300">•</span>
                                                <span>Proses #<?= e((string) $item['proses_magang_id']) ?></span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Supervisor summary -->
                                    <div class="xl:min-w-[280px] xl:max-w-[360px]">
                                        <?php if ($hasSupervisor): ?>
                                            <div class="flex items-start gap-3 px-4 py-3 border rounded-xl border-emerald-100 bg-emerald-50/60">
                                                <div class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-white text-emerald-600">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m16 0v-2a4 4 0 0 0-3-3.87M14 3.13a4 4 0 0 1 0 7.75M10 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z" />
                                                    </svg>
                                                </div>
                                                <div class="min-w-0">
                                                    <p class="text-[11px] font-medium uppercase tracking-wide text-emerald-700">Dosen pembimbing</p>
                                                    <p class="mt-0.5 truncate text-sm font-semibold text-slate-800"><?= e((string) $item['dosen_nama']) ?></p>
                                                    <?php if (!empty($item['nidn'])): ?>
                                                        <p class="mt-0.5 text-xs text-slate-500">NIDN: <?= e((string) $item['nidn']) ?></p>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        <?php else: ?>
                                            <div class="flex items-center gap-2 px-4 py-3 text-sm border rounded-xl border-amber-100 bg-amber-50/60 text-amber-800">
                                                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4m0 4h.01M10.3 3.8 1.9 18.2A2 2 0 0 0 3.6 21h16.8a2 2 0 0 0 1.7-2.8L13.7 3.8a2 2 0 0 0-3.4 0Z" />
                                                </svg>
                                                Belum ada dosen pembimbing.
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <!-- Action: open a focused assignment dialog -->
                                <div class="flex justify-end mt-4">
                                    <button type="button" data-open-dialog="assignment_<?= e((string) $item['proses_magang_id']) ?>" class="inline-flex min-h-[42px] items-center justify-center gap-2 rounded-xl <?= $hasSupervisor ? 'border border-slate-200 bg-white text-slate-700 hover:bg-slate-50' : 'bg-blue-600 text-white shadow-sm shadow-blue-200 hover:bg-blue-700' ?> px-4 py-2.5 text-sm font-semibold transition focus:outline-none focus:ring-4 focus:ring-blue-500/20">
                                        <?= $hasSupervisor ? 'Ganti Dosen' : 'Tetapkan Dosen' ?>
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 12h14m-6-6 6 6-6 6" />
                                        </svg>
                                    </button>
                                </div>

                                <dialog id="assignment_<?= e((string) $item['proses_magang_id']) ?>" class="assignment-dialog w-[min(92vw,600px)] max-w-none rounded-2xl border-0 p-0 shadow-2xl backdrop:bg-slate-950/50">
                                    <div class="flex items-start justify-between gap-4 px-5 py-4 border-b border-slate-100 sm:px-6">
                                        <div>
                                            <p class="text-xs font-semibold tracking-wide text-blue-600 uppercase"><?= $hasSupervisor ? 'Penggantian pembimbing' : 'Penetapan pembimbing' ?></p>
                                            <h3 class="mt-1 text-lg font-bold text-slate-900"><?= e($studentName) ?></h3>
                                            <p class="mt-1 text-xs text-slate-500">NIM <?= e((string) $item['nim']) ?> · Proses #<?= e((string) $item['proses_magang_id']) ?></p>
                                        </div>
                                        <button type="button" data-close-dialog class="p-2 rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-700" aria-label="Tutup">✕</button>
                                    </div>
                                    <div class="p-5 bg-slate-50/70 sm:p-6">
                                        <form method="POST" action="<?= e(url('/dashboard/koordinator-magang/penetapan-dosen')) ?>">
                                            <input type="hidden" name="_csrf_token" value="<?= e(csrfToken()) ?>">
                                            <input type="hidden" name="proses_magang_id" value="<?= e((string) $item['proses_magang_id']) ?>">
                                            <input type="hidden" name="mode" value="<?= $hasSupervisor ? 'replace' : 'assign' ?>">

                                            <div class="mb-4">
                                                <h4 class="text-sm font-semibold text-slate-800">
                                                    <?= $hasSupervisor ? 'Penggantian Dosen Pembimbing' : 'Form Penetapan Dosen Pembimbing' ?>
                                                </h4>
                                                <p class="mt-1 text-xs leading-5 text-slate-500">
                                                    <?= $hasSupervisor
                                                        ? 'Pilih dosen pengganti dan jelaskan alasan perubahan penugasan.'
                                                        : 'Pilih dosen yang akan membimbing mahasiswa ini dan tuliskan alasan penetapannya.' ?>
                                                </p>
                                            </div>

                                            <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
                                                <div>
                                                    <label for="dosen_<?= e((string) $item['proses_magang_id']) ?>" class="block mb-2 text-xs font-semibold tracking-wide uppercase text-slate-600">
                                                        Dosen Pembimbing <span class="text-red-500">*</span>
                                                    </label>
                                                    <select id="dosen_<?= e((string) $item['proses_magang_id']) ?>" name="dosen_id" required
                                                        class="block w-full rounded-xl border border-slate-200 bg-white px-3.5 py-3 text-sm text-slate-700 outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                                                        <option value="">Pilih dosen pembimbing</option>
                                                        <?php foreach ($dosenOptions as $dosen): ?>
                                                            <option value="<?= e((string) $dosen['id']) ?>">
                                                                <?= e((string) $dosen['name']) ?><?= !empty($dosen['nidn']) ? ' · ' . e((string) $dosen['nidn']) : '' ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>

                                                <div>
                                                    <label for="alasan_<?= e((string) $item['proses_magang_id']) ?>" class="block mb-2 text-xs font-semibold tracking-wide uppercase text-slate-600">
                                                        Alasan <?= $hasSupervisor ? 'Penggantian' : 'Penetapan' ?> <span class="text-red-500">*</span>
                                                    </label>
                                                    <textarea id="alasan_<?= e((string) $item['proses_magang_id']) ?>" name="alasan" required maxlength="5000" rows="3"
                                                        placeholder="Tuliskan alasan penetapan atau penggantian dosen..."
                                                        class="block w-full resize-y rounded-xl border border-slate-200 bg-white px-3.5 py-3 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10"></textarea>
                                                </div>
                                            </div>

                                            <div class="flex flex-col-reverse gap-2 pt-4 mt-4 border-t border-slate-200 sm:flex-row sm:items-center sm:justify-between">
                                                <p class="text-xs text-slate-400"><span class="text-red-500">*</span> Wajib diisi</p>
                                                <button type="submit"
                                                    class="inline-flex min-h-[42px] items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm shadow-blue-200 transition hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-500/20">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 13 4 4L19 7" />
                                                    </svg>
                                                    <?= $hasSupervisor ? 'Simpan Perubahan' : 'Tetapkan Pembimbing' ?>
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </dialog>
                            </article>
                        <?php endforeach; ?>
                    </div>

                    <div id="noSearchResult" class="hidden px-5 py-12 text-center">
                        <div class="flex items-center justify-center w-12 h-12 mx-auto rounded-2xl bg-slate-100 text-slate-400">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <circle cx="11" cy="11" r="7" stroke-width="1.8" />
                                <path stroke-linecap="round" stroke-width="1.8" d="m16 16 4 4" />
                            </svg>
                        </div>
                        <h3 class="mt-3 text-sm font-semibold text-slate-800">Data tidak ditemukan</h3>
                        <p class="mt-1 text-xs text-slate-500">Coba gunakan kata kunci atau filter status yang berbeda.</p>
                    </div>

                <?php else: ?>
                    <div class="px-5 py-16 text-center sm:py-20">
                        <div class="flex items-center justify-center mx-auto h-14 w-14 rounded-2xl bg-slate-100 text-slate-400">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M17 20h5v-2a4 4 0 0 0-5.5-3.7M9 20H2v-2a4 4 0 0 1 7.5-1.7M16 3.5a4 4 0 0 1 0 7.8M8 3.5a4 4 0 0 1 0 7.8m8 8.7v-2a4 4 0 0 0-8 0v2" />
                            </svg>
                        </div>
                        <h3 class="mt-4 text-base font-semibold text-slate-800">Belum Ada Proses Magang</h3>
                        <p class="max-w-md mx-auto mt-1 text-sm leading-6 text-slate-500">
                            Belum terdapat mahasiswa dengan proses magang aktif. Buat proses magang terlebih dahulu melalui formulir di atas.
                        </p>
                    </div>
                <?php endif; ?>
            </section>
        </div>
    </main>

    <style>
        .assignment-dialog::backdrop {
            background: rgb(15 23 42 / 0.52);
        }

        .assignment-dialog[open] {
            animation: dialog-in .16s ease-out;
        }

        @keyframes dialog-in {
            from {
                opacity: 0;
                transform: translateY(8px) scale(.99);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .status-tab:focus-visible,
        [data-open-dialog]:focus-visible,
        [data-close-dialog]:focus-visible {
            outline: 2px solid #3b82f6;
            outline-offset: 2px;
        }
    </style>

    <script>
        (() => {
            const searchInput = document.getElementById('searchParticipant');
            const participantList = document.getElementById('participantList');
            const emptyResult = document.getElementById('noSearchResult');
            const tabs = Array.from(document.querySelectorAll('[data-status-tab]'));
            const cards = participantList ? Array.from(participantList.querySelectorAll('[data-participant]')) : [];
            let activeStatus = 'all';

            function filterParticipants() {
                const keyword = (searchInput?.value || '').trim().toLocaleLowerCase('id');
                let visibleCount = 0;
                cards.forEach((card) => {
                    const matchesKeyword = (card.dataset.search || '').includes(keyword);
                    const matchesStatus = activeStatus === 'all' || card.dataset.status === activeStatus;
                    const visible = matchesKeyword && matchesStatus;
                    card.classList.toggle('hidden', !visible);
                    if (visible) visibleCount++;
                });
                emptyResult?.classList.toggle('hidden', visibleCount !== 0);
            }

            tabs.forEach((tab) => tab.addEventListener('click', () => {
                activeStatus = tab.dataset.statusTab || 'all';
                tabs.forEach((item) => {
                    const selected = item === tab;
                    item.setAttribute('aria-pressed', selected ? 'true' : 'false');
                    item.className = selected ?
                        'status-tab rounded-lg bg-blue-600 px-3.5 py-2 text-xs font-semibold text-white' :
                        'status-tab rounded-lg bg-slate-100 px-3.5 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-200';
                });
                filterParticipants();
            }));
            searchInput?.addEventListener('input', filterParticipants);

            document.querySelectorAll('[data-open-dialog]').forEach((button) => button.addEventListener('click', () => {
                const dialog = document.getElementById(button.dataset.openDialog);
                if (dialog && typeof dialog.showModal === 'function') dialog.showModal();
            }));
            document.querySelectorAll('.assignment-dialog').forEach((dialog) => {
                dialog.querySelectorAll('[data-close-dialog]').forEach((button) => button.addEventListener('click', () => dialog.close()));
                dialog.addEventListener('click', (event) => {
                    if (event.target === dialog) dialog.close();
                });
            });
        })();
    </script>

</body>

</html>