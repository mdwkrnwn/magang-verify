<?php
$base = url('/');
$active = 'logbook';
$item = $item ?? [];
$week = $week ?? [];
$mode = $mode ?? 'create';
?>
<!DOCTYPE html>
<html lang="id">
<?php include __DIR__ . '/../../../../components/dashboard/mahasiswa/Head.php'; ?>

<body class="bg-slate-50 font-[Poppins] text-gray-900 overflow-x-hidden">
    <?php include __DIR__ . '/../../../../components/dashboard/mahasiswa/Sidebar.php'; ?>
    <?php include __DIR__ . '/../../../../components/dashboard/shared/Header.php'; ?>

    <main class="min-h-screen pt-20 bg-slate-50 lg:ml-64">
        <div class="px-4 py-6 mx-auto sm:px-6 sm:py-8 lg:px-8 max-w-8xl">

            <div class="mb-6">
                <a
                    href="<?= e(url('/dashboard/mahasiswa/logbook/detail/' . (int) $week['id'])) ?>"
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

                    <span>Kembali ke Minggu <?= e((string) $week['minggu_ke']) ?></span>
                </a>

                <h1 class="mt-3 text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">
                    <?= $mode === 'edit' ? 'Edit Aktivitas Harian' : 'Tambah Aktivitas Harian' ?>
                </h1>

                <p class="mt-2 text-sm leading-6 text-gray-500">
                    Periode minggu:
                    <?= e(date('d M Y', strtotime($week['tanggal_mulai']))) ?>
                    –
                    <?= e(date('d M Y', strtotime($week['tanggal_selesai']))) ?>.
                    Tanggal masa depan tidak dapat diisi.
                </p>
            </div>

            <?php if (!empty($error)): ?>
                <div class="p-4 mb-5 text-sm text-red-700 border border-red-200 bg-red-50 rounded-xl">
                    <?= e($error) ?>
                </div>
            <?php endif; ?>

            <form
                method="POST"
                enctype="multipart/form-data"
                class="p-5 space-y-5 bg-white border border-gray-100 shadow-sm rounded-2xl sm:p-7"
                onsubmit="const button=this.querySelector('button[type=submit]');if(!button||button.disabled)return false;button.disabled=true;button.setAttribute('aria-busy','true');button.textContent='Menyimpan...';this.setAttribute('aria-busy','true');">

                <input
                    type="hidden"
                    name="_csrf_token"
                    value="<?= e(csrfToken()) ?>">

                <!-- Tanggal -->
                <div>
                    <label class="block text-sm font-medium text-gray-700" for="tanggal">
                        Tanggal <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="text"
                        id="tanggal"
                        name="tanggal"
                        data-min-date="<?= e($week['tanggal_mulai']) ?>"
                        data-max-date="<?= e(min($week['tanggal_selesai'], date('Y-m-d'))) ?>"
                        value="<?= e((string) ($item['tanggal'] ?? '')) ?>"
                        placeholder="dd/mm/yyyy"
                        inputmode="numeric"
                        autocomplete="off"
                        class="w-full px-4 py-3 mt-2 text-sm border border-gray-200 rounded-xl focus:border-blue-500 focus:ring-blue-500"
                        required>
                </div>

                <!-- Jam Masuk dan Pulang -->
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                    <div>
                        <label class="block text-sm font-medium text-gray-700" for="jam_masuk">
                            Jam Masuk
                            <span class="text-xs font-normal text-gray-400">(Opsional)</span>
                        </label>

                        <input
                            type="time"
                            id="jam_masuk"
                            name="jam_masuk"
                            value="<?= e((string) ($item['jam_masuk'] ?? '')) ?>"
                            class="w-full px-4 py-3 mt-2 text-sm border border-gray-200 rounded-xl focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700" for="jam_pulang">
                            Jam Pulang
                            <span class="text-xs font-normal text-gray-400">(Opsional)</span>
                        </label>

                        <input
                            type="time"
                            id="jam_pulang"
                            name="jam_pulang"
                            value="<?= e((string) ($item['jam_pulang'] ?? '')) ?>"
                            class="w-full px-4 py-3 mt-2 text-sm border border-gray-200 rounded-xl focus:border-blue-500 focus:ring-blue-500">
                    </div>

                </div>

                <!-- Kehadiran -->
                <div>
                    <label class="block text-sm font-medium text-gray-700" for="status-kehadiran">
                        Kehadiran <span class="text-red-500">*</span>
                    </label>

                    <select
                        name="status_kehadiran"
                        id="status-kehadiran"
                        required
                        class="w-full px-4 py-3 mt-2 text-sm border border-gray-200 rounded-xl focus:border-blue-500 focus:ring-blue-500">

                        <option value="hadir" <?= (($item['status_kehadiran'] ?? 'hadir') === 'hadir') ? 'selected' : '' ?>>
                            Hadir
                        </option>

                        <option value="tidak_hadir" <?= (($item['status_kehadiran'] ?? '') === 'tidak_hadir') ? 'selected' : '' ?>>
                            Tidak hadir
                        </option>
                    </select>

                    <p class="mt-2 text-xs text-gray-400">
                        Jika tidak hadir, tuliskan alasannya dan unggah bukti jika ada/diperlukan.
                        Data ketidakhadiran akan divalidasi Tendik atau Koordinator.
                    </p>
                </div>

                <!-- Alasan dan Bukti Ketidakhadiran -->
                <div
                    id="absence-box"
                    class="<?= (($item['status_kehadiran'] ?? 'hadir') === 'tidak_hadir') ? '' : 'hidden' ?>">

                    <label class="block text-sm font-medium text-gray-700" for="alasan-ketidakhadiran">
                        Alasan Ketidakhadiran <span class="text-red-500">*</span>
                    </label>

                    <textarea
                        id="alasan-ketidakhadiran"
                        name="alasan_ketidakhadiran"
                        rows="3"
                        <?= (($item['status_kehadiran'] ?? 'hadir') === 'tidak_hadir') ? 'required' : '' ?>
                        aria-describedby="absence-reason-help"
                        class="w-full px-4 py-3 mt-2 text-sm border border-gray-200 rounded-xl focus:border-blue-500 focus:ring-blue-500"
                        placeholder="Contoh: sakit, izin, atau alasan lainnya."><?= e((string) ($item['alasan_ketidakhadiran'] ?? '')) ?></textarea>

                    <p id="absence-reason-help" class="mt-1 text-xs text-gray-500">
                        Jelaskan alasan ketidakhadiran. Pengajuan akan masuk antrean validasi.
                    </p>

                    <div class="mt-4">
                        <label class="block text-sm font-medium text-gray-700" for="bukti-ketidakhadiran">
                            Bukti / Surat
                            <span class="text-xs font-normal text-gray-400">
                                (Opsional, PDF/JPG/PNG, maks. 5 MB)
                            </span>
                        </label>

                        <input
                            id="bukti-ketidakhadiran"
                            type="file"
                            name="bukti"
                            accept="application/pdf,image/jpeg,image/png"
                            aria-describedby="absence-evidence-help"
                            class="block w-full mt-2 text-sm text-gray-600 cursor-pointer file:mr-4 file:px-4 file:py-2.5 file:rounded-lg file:border-0 file:bg-blue-50 file:text-blue-700">

                        <p id="absence-evidence-help" class="mt-1 text-xs text-gray-500">
                            Bukti bersifat opsional. Jika gagal tersimpan, pilih ulang file sebelum mencoba lagi.
                        </p>

                        <?php if (!empty($item['bukti_path'])): ?>
                            <a
                                target="_blank"
                                rel="noopener noreferrer"
                                href="<?= e(url('/dashboard/logbook/file/evidence/' . (int) ($item['id'] ?? 0))) ?>"
                                class="inline-block mt-2 text-xs font-medium cursor-pointer text-blue-600 hover:underline">
                                Lihat bukti sebelumnya
                            </a>

                            <p class="mt-1 text-xs text-gray-500">
                                Unggah file baru jika ingin menggantinya.
                            </p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Kegiatan -->
                <div>
                    <label class="block text-sm font-medium text-gray-700" for="kegiatan">
                        Kegiatan <span class="text-red-500">*</span>
                    </label>

                    <textarea
                        id="kegiatan"
                        name="kegiatan"
                        rows="7"
                        maxlength="10000"
                        class="w-full px-4 py-3 mt-2 text-sm border border-gray-200 rounded-xl focus:border-blue-500 focus:ring-blue-500"
                        placeholder="Tuliskan aktivitas pada tanggal ini. Contoh: Implementasi endpoint API, testing fitur, koordinasi dengan pembimbing, atau tuliskan Sakit/Izin jika tidak hadir."
                        required><?= e((string) ($item['kegiatan'] ?? '')) ?></textarea>
                </div>

                <!-- Keterangan Wajib -->
                <p class="text-xs text-gray-400">
                    <span class="text-red-500">*</span> Wajib diisi.
                </p>

                <div class="p-4 text-xs leading-5 border text-amber-800 bg-amber-50 border-amber-200 rounded-xl">
                    <strong>Catatan tanda tangan:</strong>
                    jika minggu ini sebelumnya sudah ditandatangani mahasiswa tetapi belum ditandatangani mitra,
                    perubahan data akan membuat tanda tangan mahasiswa sebelumnya tidak berlaku dan mahasiswa harus menandatangani ulang.
                </div>

                <!-- Tombol -->
                <div class="flex flex-col-reverse gap-3 pt-2 sm:flex-row sm:justify-end">

                    <a
                        href="<?= e(url('/dashboard/mahasiswa/logbook/detail/' . (int) $week['id'])) ?>"
                        class="inline-flex items-center justify-center px-4 py-3 text-sm font-semibold text-gray-600 border border-gray-200 rounded-xl hover:bg-gray-50">
                        Batal
                    </a>

                    <button
                        type="submit"
                        class="inline-flex items-center justify-center px-5 py-3 text-sm font-semibold text-white bg-blue-600 rounded-xl hover:bg-blue-700">
                        <?= $mode === 'edit' ? 'Simpan Perubahan' : 'Simpan Aktivitas' ?>
                    </button>

                </div>

            </form>
        </div>
    </main>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/id.js"></script>
    <script>
        (() => {
            const dateInput = document.getElementById('tanggal');

            if (dateInput && typeof flatpickr === 'function') {
                const disabledDates = <?= json_encode(
                                            $disabledDates ?? [],
                                            JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
                                        ) ?>;

                flatpickr(dateInput, {
                    locale: flatpickr.l10ns.id,
                    dateFormat: 'Y-m-d',
                    altInput: true,
                    altFormat: 'd/m/Y',
                    minDate: dateInput.dataset.minDate,
                    maxDate: dateInput.dataset.maxDate,
                    disable: disabledDates,
                    allowInput: false,
                    disableMobile: true,
                    monthSelectorType: 'static'
                });
            }
        })();
    </script>

    <script>
        (() => {
            const select = document.getElementById('status-kehadiran');
            const box = document.getElementById('absence-box');
            const reason = document.getElementById('alasan-ketidakhadiran');

            if (!select || !box || !reason) return;

            const sync = () => {
                const absent = select.value === 'tidak_hadir';

                box.classList.toggle('hidden', !absent);
                reason.required = absent;
            };

            select.addEventListener('change', sync);
            sync();
        })();
    </script>
</body>

</html>