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
$backUrl = ($role ?? '') === 'dosen' ? '/dashboard/dosen/penilaian' : '/dashboard/mitra/penilaian';
$statusLabels = [
    '' => 'Belum dinilai',
    'draft' => 'Draft',
    'diajukan' => 'Menunggu Koordinator',
    'disetujui' => 'Disetujui Koordinator',
    'perlu_revisi' => 'Perlu revisi',
];
$statusLabel = $statusLabels[$status] ?? ucfirst(str_replace('_', ' ', $status));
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

<main class="min-h-screen bg-slate-50 pt-20 lg:ml-64">
    <div class="mx-auto max-w-5xl px-4 py-6 sm:px-6 sm:py-8">
        <a href="<?= e(url($backUrl)) ?>" class="mb-5 inline-flex text-sm font-medium text-blue-600">&larr; Kembali ke daftar penilaian</a>

        <div class="mb-6">
            <h1 class="text-2xl font-bold">Form Penilaian Magang</h1>
            <p class="mt-1 text-sm text-slate-500">Formulir penilaian oleh <?= e($roleLabel) ?>.</p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700"><?= e($error) ?></div>
        <?php endif; ?>

        <?php if ($placementId < 1): ?>
            <div class="rounded-xl border border-amber-200 bg-amber-50 p-5 text-sm text-amber-800">
                Data penempatan tidak lengkap. Silakan kembali ke daftar penilaian dan buka ulang data mahasiswa.
            </div>
        <?php else: ?>
            <section class="mb-5 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex flex-wrap justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-semibold"><?= e($studentItem['mahasiswa_nama'] ?? '-') ?></h2>
                        <p class="mt-1 text-sm text-slate-500">NIM <?= e($studentItem['nim'] ?? '-') ?> &middot; <?= e($studentItem['nama_perusahaan'] ?? '-') ?></p>
                        <p class="mt-2 text-sm font-medium"><?= e($studentItem['judul'] ?? '-') ?></p>
                    </div>
                    <span class="h-fit rounded-full bg-slate-100 px-3 py-1.5 text-xs font-semibold"><?= e($statusLabel) ?></span>
                </div>
                <div class="mt-4 grid gap-3 rounded-xl bg-slate-50 p-4 text-sm sm:grid-cols-2">
                    <div>
                        <span class="text-xs text-slate-500">Periode</span>
                        <p class="mt-1 font-medium"><?= e($studentItem['tanggal_mulai'] ?? '-') ?> &ndash; <?= e($studentItem['tanggal_selesai'] ?? '-') ?></p>
                    </div>
                    <div>
                        <span class="text-xs text-slate-500">ID Penempatan</span>
                        <p class="mt-1 font-medium">#<?= $placementId ?></p>
                    </div>
                </div>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <h2 class="font-semibold">Aspek Penilaian</h2>
                <p class="mt-1 text-sm text-slate-500">Berikan skor 0 sampai 100 untuk setiap aspek.</p>

                <?php if ($editable): ?>
                    <form method="POST" class="mt-5 space-y-5">
                        <input type="hidden" name="_csrf_token" value="<?= e(csrfToken()) ?>">
                        <input type="hidden" name="penempatan_id" value="<?= $placementId ?>">

                        <div class="grid gap-4 sm:grid-cols-2">
                            <?php foreach ($scoreFields as $field => $label): ?>
                                <label class="block">
                                    <span class="text-sm font-medium"><?= e($label) ?> <span class="text-red-500">*</span></span>
                                    <input required type="number" name="<?= e($field) ?>" min="0" max="100" step="0.01"
                                        value="<?= e((string) ($studentItem[$field] ?? '')) ?>"
                                        class="mt-2 w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm" placeholder="0–100">
                                </label>
                            <?php endforeach; ?>

                            <label class="block">
                                <span class="text-sm font-medium">Nilai Akhir</span>
                                <input
                                    type="number"
                                    id="nilai_akhir"
                                    value="<?= e((string) ($studentItem['nilai_akhir'] ?? '')) ?>"
                                    class="mt-2 w-full rounded-lg border border-blue-200 bg-blue-50 px-3 py-2.5 text-sm font-semibold text-blue-700"
                                    placeholder="Dihitung otomatis"
                                    readonly
                                >
                                <span class="mt-1 block text-xs text-slate-500">
                                    Nilai dihitung otomatis berdasarkan rata-rata lima aspek penilaian.
                                </span>
                            </label>
                        </div>

                        <label class="block">
                            <span class="text-sm font-medium">Catatan Penilaian <span class="text-xs text-slate-400">(opsional)</span></span>
                            <textarea name="catatan" rows="4" maxlength="5000"
                                class="mt-2 w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm"
                                placeholder="Tuliskan evaluasi mahasiswa..."><?= e((string) ($studentItem['catatan'] ?? '')) ?></textarea>
                        </label>

                        <div class="flex flex-col-reverse gap-2 border-t border-slate-100 pt-4 sm:flex-row sm:justify-end">
                            <button name="action" value="draft" class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold">Simpan Draft</button>
                            <button name="action" value="submit" onclick="return confirm('Ajukan penilaian kepada Koordinator Magang?')" class="rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white">Ajukan Penilaian</button>
                        </div>
                    </form>
                <?php else: ?>
                    <div class="mt-5 grid gap-3 sm:grid-cols-3">
                        <?php foreach ($scoreFields + ['nilai_akhir' => 'Nilai Akhir'] as $field => $label): ?>
                            <div class="rounded-xl bg-slate-50 p-4">
                                <p class="text-xs text-slate-500"><?= e($label) ?></p>
                                <p class="mt-1 text-xl font-semibold"><?= ($studentItem[$field] ?? null) !== null ? e((string) $studentItem[$field]) : '&mdash;' ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <?php if (!empty($studentItem['catatan'])): ?>
                        <div class="mt-4 rounded-xl bg-slate-50 p-4">
                            <p class="text-xs font-semibold text-slate-500">Catatan</p>
                            <p class="mt-2 whitespace-pre-line text-sm"><?= e($studentItem['catatan']) ?></p>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </section>
        <?php endif; ?>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const scoreFields = [
        'nilai_kedisiplinan',
        'nilai_komunikasi',
        'nilai_kerja_sama',
        'nilai_tanggung_jawab',
        'nilai_keterampilan'
    ];

    const finalInput = document.getElementById('nilai_akhir');

    function calculateFinalScore() {
        let total = 0;
        let complete = true;

        scoreFields.forEach(function (field) {
            const input = document.querySelector(
                `[name="${field}"]`
            );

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

    scoreFields.forEach(function (field) {
        const input = document.querySelector(
            `[name="${field}"]`
        );

        input.addEventListener('input', calculateFinalScore);
    });

    calculateFinalScore();
});
</script>

</body>
</html>
