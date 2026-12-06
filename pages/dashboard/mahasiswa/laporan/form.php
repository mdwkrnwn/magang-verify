<?php

$base = url('/');
$active = 'laporan';
$formAction = url('/dashboard/mahasiswa/laporan/tambah?penempatan=' . (int) $placement['id']);
$availableTypes = $availableTypes ?? [];
$availableWeekNumbers = $availableWeekNumbers ?? [];
$creationOptions = $creationOptions ?? [];
$availableLogbookWeeks = array_values(array_filter(
    $logbookWeeks,
    static fn(array $week): bool => in_array(
        (int) ($week['minggu_ke'] ?? 0),
        $availableWeekNumbers,
        true
    )
));

$weeklyTemplate = null;
$finalTemplate = null;

foreach ($templates as $template) {

    if (($template['jenis_laporan'] ?? '') === LaporanMagang::WEEKLY) {
        $weeklyTemplate = $template;
    }

    if (($template['jenis_laporan'] ?? '') === LaporanMagang::FINAL) {
        $finalTemplate = $template;
    }
}

?>

<!DOCTYPE html>
<html lang="id">

<?php include __DIR__ . '/../../../../components/dashboard/mahasiswa/Head.php'; ?>

<body class="bg-slate-50 font-[Poppins] text-gray-900 overflow-x-hidden">

    <?php include __DIR__ . '/../../../../components/dashboard/mahasiswa/Sidebar.php'; ?>

    <?php include __DIR__ . '/../../../../components/dashboard/shared/Header.php'; ?>

    <!-- =========================================================
         MAIN CONTENT
    ========================================================== -->
    <main class="min-h-screen pt-20 lg:ml-64">

        <div class="px-4 py-8 mx-auto max-w-8xl sm:px-6 lg:px-8">


            <!-- =================================================
                 BACK
            ================================================== -->
            <a
                href="<?= e(
                            url(
                                '/dashboard/mahasiswa/laporan?penempatan='
                                    . (int) $placement['id']
                            )
                        ) ?>"
                class="inline-flex items-center gap-2 text-sm font-medium text-blue-600 transition hover:text-blue-700">
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    width="16"
                    height="16"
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
                Kembali
            </a>


            <!-- =================================================
                 CARD
            ================================================== -->
            <div class="p-6 mt-5 bg-white border border-gray-200 shadow-sm rounded-2xl sm:p-8">


                <!-- =================================================
                     HEADER
                ================================================== -->
                <div class="mb-7">

                    <h1 class="text-xl font-bold text-gray-900 sm:text-2xl">
                        Buat Laporan
                    </h1>

                    <p class="mt-1 text-sm leading-6 text-gray-500">
                        Pilih jenis laporan dan isi informasi laporan sebelum membuat draft.
                    </p>

                </div>


                <!-- =================================================
                     ERROR
                ================================================== -->
                <?php if (!empty($error)): ?>

                    <div class="p-4 mb-6 text-sm text-red-700 border border-red-200 rounded-xl bg-red-50">
                        <?= e($error) ?>
                    </div>

                <?php endif; ?>


                <!-- =================================================
                     FORM
                ================================================== -->
                <?php if ($availableTypes): ?>
                <form
                    action="<?= e($formAction) ?>"
                    method="POST"
                    enctype="multipart/form-data"
                    class="space-y-6">

                    <!-- =================================================
                         CSRF
                    ================================================== -->
                    <input
                        type="hidden"
                        name="_csrf_token"
                        value="<?= e(csrfToken()) ?>">


                    <!-- =================================================
                         JENIS LAPORAN
                    ================================================== -->
                    <div>

                        <label
                            for="jenis-laporan"
                            class="block mb-2 text-sm font-semibold text-gray-700">
                            Jenis Laporan
                        </label>

                        <select
                            name="jenis_laporan"
                            id="jenis-laporan"
                            class="w-full px-4 py-3 text-sm text-gray-900 transition bg-white border border-gray-300 outline-none rounded-xl focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
                            required>

                            <?php foreach ($availableTypes as $availableType): ?>
                                <option
                                    value="<?= e($availableType) ?>"
                                    <?= $form['jenis_laporan'] === $availableType ? 'selected' : '' ?>>
                                    <?= $availableType === LaporanMagang::WEEKLY ? 'Laporan Mingguan' : 'Laporan Akhir' ?>
                                </option>
                            <?php endforeach; ?>

                        </select>

                    </div>


                    <!-- =================================================
                         MINGGU KE
                    ================================================== -->
                    <div id="minggu-field">

                        <label
                            for="minggu-ke"
                            class="block mb-2 text-sm font-semibold text-gray-700">
                            Minggu Ke-
                        </label>


                        <?php if ($availableLogbookWeeks): ?>

                            <select
                                id="minggu-ke"
                                name="minggu_ke"
                                class="w-full px-4 py-3 text-sm text-gray-900 transition bg-white border border-gray-300 outline-none rounded-xl focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
                                required>

                                <?php foreach ($availableLogbookWeeks as $week): ?>

                                    <option
                                        value="<?= (int) $week['minggu_ke'] ?>"
                                        <?= (int) $form['minggu_ke']
                                            === (int) $week['minggu_ke']
                                            ? 'selected'
                                            : '' ?>>
                                        Minggu ke-<?= (int) $week['minggu_ke'] ?>
                                        —
                                        <?= e($week['tanggal_mulai']) ?>
                                        s/d
                                        <?= e($week['tanggal_selesai']) ?>
                                    </option>

                                <?php endforeach; ?>

                            </select>


                            <p class="mt-2 text-xs leading-5 text-gray-500">
                                Pilih minggu Logbook yang akan digunakan
                                sebagai sumber kegiatan laporan.
                            </p>

                        <?php else: ?>

                            <div class="p-4 text-sm border rounded-xl border-amber-200 bg-amber-50 text-amber-700">
                                Tidak ada minggu Logbook yang dapat dipilih. Minggu yang sudah dilaporkan tidak dapat dibuat ulang.
                            </div>

                        <?php endif; ?>

                    </div>


                    <!-- =================================================
                         KEGIATAN MAGANG DARI LOGBOOK
                    ================================================== -->
                    <?php if ($form['jenis_laporan'] === LaporanMagang::WEEKLY): ?>

                        <?php include __DIR__ . '/../../../../components/dashboard/mahasiswa/laporan/WeeklyActivities.php'; ?>

                    <?php endif; ?>


                    <!-- =================================================
                         JUDUL LAPORAN
                    ================================================== -->
                    <div>


                        <label
                            for="judul"
                            class="block mb-2 text-sm font-semibold text-gray-700">
                            Judul Laporan <span class="text-red-500">*</span>
                        </label>


                        <input
                            type="text"
                            id="judul"
                            name="judul"
                            maxlength="200"
                            value="<?= e($form['judul']) ?>"
                            placeholder="Masukkan judul laporan"
                            class="w-full px-4 py-3 text-sm text-gray-900 transition bg-white border border-gray-300 outline-none rounded-xl placeholder:text-gray-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
                            required>

                    </div>


                    <!-- =================================================
                         TEMPLATE INFORMATION
                    ================================================== -->
                    <div class="p-4 border border-gray-200 rounded-xl bg-gray-50">

                        <div class="flex items-start gap-3">


                            <!-- Icon -->
                            <div class="mt-0.5 shrink-0 text-blue-600">

                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="w-5 h-5"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="2">
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>

                            </div>


                            <!-- Information -->
                            <div class="min-w-0">

                                <h2 class="text-sm font-semibold text-gray-800">
                                    Template Laporan
                                </h2>
                                <div class="mt-2 space-y-2 text-sm text-gray-600">
                                    <!-- Template Mingguan -->
                                    <div>
                                        <span class="font-medium text-gray-700">
                                            Template mingguan:
                                        </span>
                                        <?php if ($weeklyTemplate): ?>

                                            <span>
                                                <?= e(
                                                    $weeklyTemplate['nama_template']
                                                ) ?>
                                            </span>

                                        <?php else: ?>
                                            <span class="text-gray-400">
                                                Belum tersedia
                                            </span>
                                        <?php endif; ?>
                                    </div>


                                    <!-- Template Akhir -->
                                    <div>
                                        <span class="font-medium text-gray-700">
                                            Template akhir:
                                        </span>
                                        <?php if ($finalTemplate): ?>

                                            <span>
                                                <?= e(
                                                    $finalTemplate['nama_template']
                                                ) ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="text-gray-400">
                                                Belum tersedia
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- =================================================
                         SUBMIT
                    ================================================== -->
                    <div class="pt-1">

                        <button
                            type="submit"
                            class="inline-flex items-center justify-center w-full px-4 py-3 text-sm font-semibold text-white transition bg-blue-600 shadow-sm rounded-xl hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                            Buat Draft Laporan
                        </button>

                    </div>

                </form>

                <?php else: ?>
                    <?php
                    $missingWeeks = $creationOptions['weekly_missing_numbers'] ?? [];
                    $unverifiedWeeks = $creationOptions['weekly_unverified_numbers'] ?? [];
                    $finalReport = $creationOptions['final_report'] ?? null;
                    $actionableReports = $creationOptions['actionable_reports'] ?? [];
                    $templateUnavailableTypes = $creationOptions['template_unavailable_types'] ?? [];
                    ?>
                    <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm leading-6 text-amber-800" role="status">
                        <?php if ($actionableReports): ?>
                            <?php $actionableReport = $actionableReports[0]; ?>
                            Laporan yang sudah dibuat perlu dilanjutkan melalui fitur unggah atau revisi.
                            <a class="ml-1 font-semibold underline" href="<?= e(url('/dashboard/mahasiswa/laporan/detail/' . (int) $actionableReport['id'])) ?>">Buka laporan</a>.
                        <?php elseif ($finalReport): ?>
                            Laporan akhir untuk penempatan ini sudah dibuat dan tidak dapat dibuat ulang.
                        <?php elseif ($templateUnavailableTypes): ?>
                            Template laporan untuk jenis yang tersedia belum aktif. Hubungi pengelola agar template dapat diaktifkan.
                        <?php elseif ($missingWeeks): ?>
                            Laporan mingguan untuk Minggu ke-<?= e(implode(', Minggu ke-', $missingWeeks)) ?> belum tersedia. Lengkapi Logbook dan buat laporan mingguan yang belum ada.
                        <?php elseif ($unverifiedWeeks): ?>
                            Laporan akhir belum dapat dibuat. Tunggu verifikasi laporan mingguan untuk Minggu ke-<?= e(implode(', Minggu ke-', $unverifiedWeeks)) ?>.
                        <?php elseif (!$finalAvailable): ?>
                            Belum ada jenis laporan yang dapat dibuat untuk penempatan ini. Pastikan jadwal dan laporan mingguan sudah lengkap.
                        <?php else: ?>
                            Belum ada jenis laporan yang dapat dibuat untuk penempatan ini.
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

            </div>

        </div>

    </main>


    <!-- =========================================================
         JAVASCRIPT
    ========================================================== -->
    <script>
        const type = document.getElementById('jenis-laporan');
        const weekField = document.getElementById('minggu-field');
        const weekInput = document.getElementById('minggu-ke');


        /**
         * Tampilkan / sembunyikan field minggu
         * berdasarkan jenis laporan.
         */
        function syncWeekField() {

            if (!type || !weekField) {
                return;
            }

            const weekly = type.value === 'laporan_mingguan';

            weekField.classList.toggle(
                'hidden',
                !weekly
            );

            if (weekInput) {
                weekInput.required = weekly;
            }
        }


        /**
         * Ketika jenis laporan berubah.
         */
        if (type) {

            type.addEventListener(
                'change',
                syncWeekField
            );

        }


        /**
         * Ketika minggu Logbook berubah,
         * reload halaman agar controller mengambil
         * kegiatan dari minggu yang dipilih.
         */
        if (weekInput) {

            weekInput.addEventListener(
                'change',
                function() {

                    if (
                        !type ||
                        type.value !== 'laporan_mingguan'
                    ) {
                        return;
                    }

                    const url = new URL(
                        window.location.href
                    );

                    url.searchParams.set(
                        'minggu',
                        this.value
                    );

                    window.location.href =
                        url.toString();

                }
            );

        }


        /**
         * Jalankan saat halaman pertama kali dibuka.
         */
        syncWeekField();
    </script>

</body>

</html>