<?php
$active = 'penilaian';
$studentItem = is_array($formData ?? null) ? $formData : [];

$placementId = (int) (
    $studentItem['penempatan_id']
    ?? $studentItem['id']
    ?? 0
);

$status = (string) ($studentItem['status_penilaian'] ?? '');

$editable = $status === ''
    || in_array($status, ['draft', 'perlu_revisi'], true);

$backUrl = ($role ?? '') === 'dosen'
    ? '/dashboard/dosen/penilaian'
    : '/dashboard/mitra/penilaian';

$statusLabels = [
    '' => 'Belum dinilai',
    'draft' => 'Draft',
    'diajukan' => 'Menunggu Koordinator',
    'disetujui' => 'Disetujui Koordinator',
    'perlu_revisi' => 'Perlu revisi',
];

$statusLabel = $statusLabels[$status]
    ?? ucfirst(str_replace('_', ' ', $status));

$scoreFields = [
    'nilai_kedisiplinan' => 'Kedisiplinan',
    'nilai_komunikasi' => 'Komunikasi',
    'nilai_kerja_sama' => 'Kerja Sama',
    'nilai_tanggung_jawab' => 'Tanggung Jawab',
    'nilai_keterampilan' => 'Keterampilan',
];
?>

<!DOCTYPE html>
<html lang="id">

<?php if (($role ?? '') === 'dosen'): ?>
    <?php include __DIR__ . '/../../../components/dashboard/dosen/Head.php'; ?>
<?php else: ?>
    <?php include __DIR__ . '/../../../components/dashboard/mitra/Head.php'; ?>
<?php endif; ?>

<body class="bg-slate-50 font-[Poppins] text-gray-900 overflow-x-hidden">

    <?php if (($role ?? '') === 'dosen'): ?>
        <?php include __DIR__ . '/../../../components/dashboard/dosen/Sidebar.php'; ?>
    <?php else: ?>
        <?php include __DIR__ . '/../../../components/dashboard/mitra/Sidebar.php'; ?>
    <?php endif; ?>

    <?php include __DIR__ . '/../../../components/dashboard/shared/Header.php'; ?>

    <main class="min-h-screen pt-20 bg-slate-50 lg:ml-64">
        <div class="max-w-5xl px-4 py-6 mx-auto sm:px-6 sm:py-8">

            <!-- Back Button -->
            <a href="<?= e(url($backUrl)) ?>"
                class="inline-flex items-center gap-2 mb-5 text-sm font-medium text-blue-600 transition hover:text-blue-800">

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

                Kembali ke daftar penilaian
            </a>

            <!-- Page Heading -->
            <div class="flex items-start gap-3 mb-6">

                <div class="flex items-center justify-center text-blue-600 h-11 w-11 shrink-0 rounded-xl bg-blue-50">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        width="22"
                        height="22"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M12 20h9" />
                        <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4Z" />
                        <path d="m15 5 4 4" />
                    </svg>
                </div>

                <div>
                    <h1 class="text-2xl font-bold">Form Penilaian Magang</h1>
                    <p class="mt-1 text-sm text-slate-500">
                        Formulir penilaian oleh <?= e($roleLabel) ?>.
                    </p>
                </div>

            </div>

            <!-- Error Message -->
            <?php if (!empty($error)): ?>
                <div class="flex items-start gap-3 p-4 mb-5 text-sm text-red-700 border border-red-200 rounded-xl bg-red-50">

                    <svg xmlns="http://www.w3.org/2000/svg"
                        width="20"
                        height="20"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        class="mt-0.5 shrink-0">
                        <circle cx="12" cy="12" r="10" />
                        <path d="M12 8v4" />
                        <path d="M12 16h.01" />
                    </svg>

                    <span><?= e($error) ?></span>
                </div>
            <?php endif; ?>

            <?php if ($placementId < 1): ?>

                <!-- Invalid Placement -->
                <div class="flex items-start gap-3 p-5 text-sm border rounded-xl border-amber-200 bg-amber-50 text-amber-800">

                    <svg xmlns="http://www.w3.org/2000/svg"
                        width="20"
                        height="20"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        class="mt-0.5 shrink-0">
                        <path d="m10.3 3.9-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.7-3.1l-8-14a2 2 0 0 0-3.4 0Z" />
                        <path d="M12 9v4" />
                        <path d="M12 17h.01" />
                    </svg>

                    <span>
                        Data penempatan tidak lengkap. Silakan kembali ke daftar penilaian dan buka ulang data mahasiswa.
                    </span>
                </div>

            <?php else: ?>

                <!-- Student Information -->
                <section class="p-5 mb-5 bg-white border shadow-sm rounded-2xl border-slate-200">

                    <div class="flex flex-wrap justify-between gap-3">

                        <div>
                            <h2 class="text-lg font-semibold">
                                <?= e($studentItem['mahasiswa_nama'] ?? '-') ?>
                            </h2>

                            <p class="mt-1 text-sm text-slate-500">
                                NIM <?= e($studentItem['nim'] ?? '-') ?>
                                &middot;
                                <?= e($studentItem['nama_perusahaan'] ?? '-') ?>
                            </p>

                            <p class="mt-2 text-sm font-medium">
                                <?= e($studentItem['judul'] ?? '-') ?>
                            </p>
                        </div>

                        <span class="h-fit rounded-full bg-slate-100 px-3 py-1.5 text-xs font-semibold">
                            <?= e($statusLabel) ?>
                        </span>

                    </div>

                    <div class="grid gap-3 p-4 mt-4 text-sm rounded-xl bg-slate-50 sm:grid-cols-2">

                        <div>
                            <span class="text-xs text-slate-500">Periode</span>
                            <p class="mt-1 font-medium">
                                <?= e($studentItem['tanggal_mulai'] ?? '-') ?>
                                &ndash;
                                <?= e($studentItem['tanggal_selesai'] ?? '-') ?>
                            </p>
                        </div>

                        <div>
                            <span class="text-xs text-slate-500">ID Penempatan</span>
                            <p class="mt-1 font-medium">#<?= $placementId ?></p>
                        </div>

                    </div>

                </section>

                <!-- Assessment Form -->
                <section class="p-5 bg-white border shadow-sm rounded-2xl border-slate-200 sm:p-6">

                    <div class="flex items-center gap-2">

                        <svg xmlns="http://www.w3.org/2000/svg"
                            width="20"
                            height="20"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            class="text-blue-600">
                            <path d="M12 3v18" />
                            <path d="M3 12h18" />
                            <path d="m5 5 14 14" />
                            <path d="m19 5-14 14" />
                        </svg>

                        <h2 class="font-semibold">Aspek Penilaian</h2>

                    </div>

                    <p class="mt-1 text-sm text-slate-500">
                        Berikan skor 0 sampai 100 untuk setiap aspek.
                    </p>

                    <?php if ($editable): ?>

                        <form method="POST" class="mt-5 space-y-5">

                            <input type="hidden"
                                name="_csrf_token"
                                value="<?= e(csrfToken()) ?>">

                            <input type="hidden"
                                name="penempatan_id"
                                value="<?= $placementId ?>">

                            <!-- Score Fields -->
                            <div class="grid gap-4 sm:grid-cols-2">

                                <?php foreach ($scoreFields as $field => $label): ?>

                                    <label class="block">

                                        <span class="text-sm font-medium">
                                            <?= e($label) ?>
                                            <span class="text-red-500">*</span>
                                        </span>

                                        <input
                                            required
                                            type="number"
                                            name="<?= e($field) ?>"
                                            min="0"
                                            max="100"
                                            step="0.01"
                                            value="<?= e((string) ($studentItem[$field] ?? '')) ?>"
                                            class="mt-2 w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                                            placeholder="0–100">

                                    </label>

                                <?php endforeach; ?>

                                <!-- Final Score -->
                                <label class="block">

                                    <span class="text-sm font-medium">
                                        Nilai Akhir
                                    </span>

                                    <input
                                        type="number"
                                        id="nilai_akhir"
                                        value="<?= e((string) ($studentItem['nilai_akhir'] ?? '')) ?>"
                                        class="mt-2 w-full rounded-lg border border-blue-200 bg-blue-50 px-3 py-2.5 text-sm font-semibold text-blue-700 outline-none"
                                        placeholder="Dihitung otomatis"
                                        readonly>

                                    <span class="block mt-1 text-xs text-slate-500">
                                        Nilai dihitung otomatis berdasarkan rata-rata lima aspek penilaian.
                                    </span>

                                </label>

                            </div>

                            <!-- Assessment Notes -->
                            <label class="block">

                                <span class="text-sm font-medium">
                                    Catatan Penilaian
                                    <span class="text-xs text-slate-400">(opsional)</span>
                                </span>

                                <textarea
                                    name="catatan"
                                    rows="4"
                                    maxlength="5000"
                                    class="mt-2 w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                                    placeholder="Tuliskan evaluasi mahasiswa..."><?= e((string) ($studentItem['catatan'] ?? '')) ?></textarea>

                            </label>

                            <!-- Action Buttons -->
                            <div class="flex flex-col-reverse gap-2 pt-4 border-t border-slate-100 sm:flex-row sm:justify-end">

                                <!-- Save Draft -->
                                <button
                                    name="action"
                                    value="draft"
                                    class="inline-flex items-center justify-center gap-2 rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        width="18"
                                        height="18"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                        stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2Z" />
                                        <path d="M17 21v-8H7v8" />
                                        <path d="M7 3v5h8" />
                                    </svg>
                                    Simpan Draft
                                </button>

                                <!-- Submit Assessment -->
                                <button
                                    name="action"
                                    value="submit"
                                    onclick="return confirm('Ajukan penilaian kepada Koordinator Magang?')"
                                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">

                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        width="18"
                                        height="18"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                        stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="m22 2-7 20-4-9-9-4Z" />
                                        <path d="M22 2 11 13" />
                                    </svg>
                                    Ajukan Penilaian
                                </button>
                            </div>
                        </form>
                    <?php else: ?>

                        <!-- Read Only Assessment -->
                        <div class="grid gap-3 mt-5 sm:grid-cols-3">
                            <?php foreach ($scoreFields + ['nilai_akhir' => 'Nilai Akhir'] as $field => $label): ?>
                                <div class="p-4 rounded-xl bg-slate-50">

                                    <p class="text-xs text-slate-500">
                                        <?= e($label) ?>
                                    </p>

                                    <p class="mt-1 text-xl font-semibold">
                                        <?= ($studentItem[$field] ?? null) !== null
                                            ? e((string) $studentItem[$field])
                                            : '&mdash;' ?>
                                    </p>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <?php if (!empty($studentItem['catatan'])): ?>

                            <div class="p-4 mt-4 rounded-xl bg-slate-50">
                                <p class="text-xs font-semibold text-slate-500">
                                    Catatan
                                </p>

                                <p class="mt-2 text-sm whitespace-pre-line">
                                    <?= e($studentItem['catatan']) ?>
                                </p>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </section>
            <?php endif; ?>
        </div>
    </main>

    <!-- Automatic Final Score Calculation -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const scoreFields = [
                'nilai_kedisiplinan',
                'nilai_komunikasi',
                'nilai_kerja_sama',
                'nilai_tanggung_jawab',
                'nilai_keterampilan'
            ];

            const finalInput = document.getElementById('nilai_akhir');

            function calculateFinalScore() {
                if (!finalInput) return;
                let total = 0;
                let complete = true;
                scoreFields.forEach(function(field) {
                    const input = document.querySelector(
                        `[name="${field}"]`
                    );
                    if (!input) {
                        complete = false;
                        return;
                    }
                    const value = input.value.trim();
                    if (value === '') {
                        complete = false;
                        return;
                    }
                    total += Number(value);
                });

                if (!complete) {
                    finalInput.value = '';
                    return;
                }
                const average = total / scoreFields.length;
                finalInput.value = average.toFixed(2);
            }

            scoreFields.forEach(function(field) {
                const input = document.querySelector(
                    `[name="${field}"]`
                );
                if (input) {
                    input.addEventListener('input', calculateFinalScore);
                }
            });
            calculateFinalScore();

        });
    </script>
</body>

</html>