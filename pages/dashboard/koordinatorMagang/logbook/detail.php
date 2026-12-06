<?php $base = url('/');
$active = 'logbook'; ?>
<!DOCTYPE html>
<html lang="id">

<?php

include __DIR__ . '/../../../../components/dashboard/koordinatorMagang/Head.php';

?>

<body class="bg-slate-50 font-[Poppins] text-gray-900 overflow-x-hidden"><?php include __DIR__ . '/../../../../components/dashboard/koordinatorMagang/Sidebar.php'; ?>
    <?php include __DIR__ . '/../../../../components/dashboard/shared/Header.php'; ?>

    <main class="min-h-screen pt-20 bg-slate-50 lg:ml-64">
        <div class="px-4 py-6 mx-auto sm:px-6 sm:py-8 lg:px-8 max-w-6xl"><a href="<?= e(url('/dashboard/koordinator-magang/logbook')) ?>" class="text-sm text-blue-600">← Kembali</a>
            <h1 class="mt-3 text-2xl font-bold text-gray-900">Validasi Minggu <?= e($week['minggu_ke']) ?> · <?= e($week['mahasiswa_nama']) ?></h1>
            <p class="mt-1 text-sm text-gray-500"><?= e($week['nim']) ?> · <?= e($week['nama_perusahaan']) ?></p>
            <div class="mt-5 overflow-hidden bg-white border border-gray-100 shadow-sm rounded-2xl">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[820px] text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left">Tanggal</th>
                                <th class="px-4 py-3 text-left">Kehadiran</th>
                                <th class="px-4 py-3 text-left">Kegiatan / Alasan</th>
                                <th class="px-4 py-3 text-left">Bukti</th>
                                <th class="px-4 py-3 text-left">Validasi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100"><?php foreach ($week['daily'] as $day): ?><tr>
                                    <td class="px-4 py-4"><?= e(date('D, d M Y', strtotime($day['tanggal']))) ?></td>
                                    <td class="px-4 py-4"><?= e($day['status_kehadiran'] === 'hadir' ? 'Hadir' : 'Tidak hadir') ?></td>
                                    <td class="px-4 py-4 whitespace-pre-line"><?= e($day['kegiatan']) ?><?php if ($day['status_kehadiran'] === 'tidak_hadir'): ?><div class="mt-1 text-xs text-amber-700">Alasan: <?= e($day['alasan_ketidakhadiran']) ?></div><?php endif; ?></td>
                                    <td class="px-4 py-4"><?php if (!empty($day['bukti_path'])): ?><a target="_blank" class="text-xs font-semibold text-blue-600 hover:underline" href="<?= e(url('/dashboard/logbook/file/evidence/' . (int)$day['id'])) ?>">Lihat bukti</a><?php else: ?><span class="text-xs text-gray-400">Tidak ada bukti</span><?php endif; ?></td>
                                    <td class="px-4 py-4"><?php if ($day['status_kehadiran'] === 'tidak_hadir' && $day['status_validasi'] === 'menunggu'): ?><form method="POST" action="<?= e(url('/dashboard/koordinator-magang/logbook/validasi/' . (int)$day['id'])) ?>" class="space-y-2"><input type="hidden" name="_csrf_token" value="<?= e(csrfToken()) ?>"><input type="hidden" name="week_id" value="<?= e((string)$week['id']) ?>"><textarea name="catatan" rows="2" class="w-full text-xs border border-gray-200 rounded-lg" placeholder="Catatan validasi (opsional)"></textarea>
                                                <div class="flex gap-2"><button name="decision" value="disetujui" class="px-3 py-1.5 text-xs font-semibold text-white bg-emerald-600 rounded-lg">Valid</button><button name="decision" value="ditolak" class="px-3 py-1.5 text-xs font-semibold text-white bg-red-600 rounded-lg">Tolak</button></div>
                                            </form><?php else: ?><span class="text-xs text-gray-500"><?= e($day['status_validasi']) ?></span><?php endif; ?></td>
                                </tr><?php endforeach; ?></tbody>
                    </table>
                </div>
            </div>
                        <!-- Verifikasi Logbook Mingguan -->
                        <section class="mt-6 overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

<div class="border-b border-gray-100 px-5 py-4 sm:px-6">
    <h2 class="text-lg font-bold text-gray-900">
        Verifikasi Logbook Mingguan
    </h2>
    <p class="mt-1 text-sm text-gray-500">
        Periksa tanda tangan dari seluruh pihak sebelum memberikan keputusan.
    </p>
</div>

<div class="space-y-4 p-5 sm:p-6">

    <?php
    $signatureStages = [
        'mahasiswa' => 'Mahasiswa',
        'mitra' => 'Mitra',
        'dosen' => 'Dosen Pembimbing',
    ];
    ?>

    <div class="grid gap-3 md:grid-cols-3">
        <?php foreach ($signatureStages as $stage => $label): ?>
            <?php $signature = $week['signatures'][$stage] ?? null; ?>

            <div class="rounded-xl border border-gray-200 p-4">
                <p class="text-sm font-semibold text-gray-700">
                    <?= e($label) ?>
                </p>

                <?php if ($signature && $signature['keputusan'] === 'disetujui'): ?>
                    <div class="mt-2">
                        <span class="inline-flex rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-700">
                            Sudah ditandatangani
                        </span>
                    </div>

                    <p class="mt-2 text-sm text-gray-600">
                        <?= e($signature['penanda_tangan_nama'] ?? '-') ?>
                    </p>

                    <p class="mt-1 text-xs text-gray-400">
                        <?= e(
                            !empty($signature['ditandatangani_pada'])
                                ? date('d M Y H:i', strtotime($signature['ditandatangani_pada']))
                                : '-'
                        ) ?>
                    </p>
                <?php else: ?>
                    <div class="mt-2">
                        <span class="inline-flex rounded-full bg-red-50 px-2.5 py-1 text-xs font-medium text-red-700">
                            Belum lengkap
                        </span>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="border-t border-gray-100 pt-5">

        <?php if (($week['status'] ?? '') === 'menunggu_verifikasi'): ?>

            <h3 class="font-semibold text-gray-900">
                Keputusan Koordinator
            </h3>

            <p class="mt-1 text-sm text-gray-500">
                Pastikan isi logbook dan ketiga tanda tangan sudah sesuai.
            </p>

            <form
                method="POST"
                action="<?= e(url('/dashboard/koordinator-magang/logbook/verifikasi/' . (int) $week['id'])) ?>"
                class="mt-4 space-y-4"
            >
                <input
                    type="hidden"
                    name="_csrf_token"
                    value="<?= e(csrfToken()) ?>"
                >

                <div>
                    <label for="catatan-verifikasi" class="mb-2 block text-sm font-medium text-gray-700">
                        Catatan verifikasi
                    </label>

                    <textarea
                        id="catatan-verifikasi"
                        name="catatan"
                        rows="4"
                        class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none"
                        placeholder="Tuliskan alasan atau catatan jika mahasiswa perlu melakukan revisi..."
                    ></textarea>

                    <p class="mt-1 text-xs text-gray-400">
                        Wajib diisi apabila memilih Minta Revisi.
                    </p>
                </div>

                <div class="flex flex-wrap gap-3">
                    <button
                        type="button"
                        onclick="openVerificationModal('disetujui')"
        class="rounded-lg bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-emerald-700"
    >
        Setujui Logbook
    </button>

    <button
        type="button"
        onclick="openVerificationModal('perlu_revisi')"
        class="rounded-lg bg-amber-500 px-5 py-2.5 text-sm font-semibold text-white hover:bg-amber-600"
    >
        Minta Revisi
    </button>
</div>
            </form>

        <?php else: ?>

            <h3 class="font-semibold text-gray-900">
                Keputusan Verifikasi
            </h3>

            <p class="mt-2 text-sm text-gray-600">
                Status logbook:
                <strong>
                    <?= e($week['status_label'] ?? $week['status']) ?>
                </strong>
            </p>

            <?php if (!empty($week['signatures']['koordinator']['catatan'])): ?>
                <p class="mt-2 text-sm text-gray-600">
                    Catatan Koordinator:
                    <?= e($week['signatures']['koordinator']['catatan']) ?>
                </p>
            <?php endif; ?>

        <?php endif; ?>

    </div>
</div>
</section>
        </div>
    </main>

    <!-- Modal Konfirmasi Verifikasi -->
<div
    id="verificationModal"
    class="fixed inset-0 z-[100] hidden items-center justify-center bg-black/50 px-4 py-6"
>
    <div
        class="w-full max-w-md overflow-hidden rounded-2xl bg-white shadow-2xl"
        role="dialog"
        aria-modal="true"
        aria-labelledby="verificationModalTitle"
    >
        <div class="border-b border-gray-100 px-6 py-5">
            <div class="flex items-center justify-between">
                <h2
                    id="verificationModalTitle"
                    class="text-lg font-bold text-gray-900"
                >
                    Konfirmasi Keputusan
                </h2>

                <button
                    type="button"
                    onclick="closeVerificationModal()"
                    class="rounded-lg p-2 text-gray-400 hover:bg-gray-100 hover:text-gray-700"
                    aria-label="Tutup modal"
                >
                    <svg class="h-5 w-5" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="2" d="M6 18 18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        <div class="px-6 py-5">
            <div
                id="verificationModalIcon"
                class="mb-4 flex h-12 w-12 items-center justify-center rounded-full"
            >
                <svg id="verificationIconSvg"
                    class="h-6 w-6"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path id="verificationIconPath"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M5 13l4 4L19 7"/>
                </svg>
            </div>

            <h3
                id="verificationActionTitle"
                class="text-base font-semibold text-gray-900"
            ></h3>

            <p
                id="verificationActionDescription"
                class="mt-2 text-sm leading-relaxed text-gray-500"
            ></p>

            <div class="mt-5 rounded-xl bg-gray-50 p-4">
                <p class="text-xs font-medium text-gray-500">
                    Mahasiswa
                </p>
                <p class="mt-1 text-sm font-semibold text-gray-900">
                    <?= e($week['mahasiswa_nama']) ?>
                </p>

                <p class="mt-3 text-xs font-medium text-gray-500">
                    Logbook
                </p>
                <p class="mt-1 text-sm font-semibold text-gray-900">
                    Minggu <?= e((string) $week['minggu_ke']) ?>
                    · Revisi <?= e((string) $week['versi_terkini']) ?>
                </p>
            </div>
        </div>

        <div class="flex justify-end gap-3 border-t border-gray-100 px-6 py-4">
            <button
                type="button"
                onclick="closeVerificationModal()"
                class="rounded-lg border border-gray-200 px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50"
            >
                Batal
            </button>

            <button
                type="button"
                id="confirmVerificationButton"
                onclick="submitWeeklyVerification()"
                class="rounded-lg px-4 py-2.5 text-sm font-semibold text-white"
            >
                Ya, Lanjutkan
            </button>
        </div>
    </div>
</div>

<script>
    let selectedDecision = null;

    const verificationForm = document.querySelector(
        'form[action*="/logbook/verifikasi/"]'
    );

    const verificationModal = document.getElementById(
        'verificationModal'
    );

    function openVerificationModal(decision) {
        if (!verificationForm) return;

        selectedDecision = decision;

        const icon = document.getElementById('verificationModalIcon');
        const title = document.getElementById('verificationActionTitle');
        const description = document.getElementById('verificationActionDescription');
        const button = document.getElementById('confirmVerificationButton');
        const iconPath = document.getElementById('verificationIconPath');

        if (decision === 'disetujui') {
            icon.className =
                'mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-emerald-100 text-emerald-600';

            iconPath.setAttribute(
                'd',
                'M5 13l4 4L19 7'
            );

            title.textContent = 'Setujui Logbook Mingguan?';

            description.textContent =
                'Logbook ini akan dinyatakan disetujui oleh Koordinator. Pastikan seluruh isi dan tanda tangan telah diperiksa.';

            button.textContent = 'Ya, Setujui';
            button.className =
                'rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-700';
        } else {
            icon.className =
                'mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-amber-100 text-amber-600';

            iconPath.setAttribute(
                'd',
                'M12 9v4m0 4h.01M10.3 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.7 3.86a2 2 0 0 0-3.4 0Z'
            );

            title.textContent = 'Minta Revisi Logbook?';

            description.textContent =
                'Mahasiswa akan diminta memperbaiki logbook berdasarkan catatan Koordinator. Pastikan catatan revisi sudah diisi.';

            button.textContent = 'Ya, Minta Revisi';
            button.className =
                'rounded-lg bg-amber-500 px-4 py-2.5 text-sm font-semibold text-white hover:bg-amber-600';
        }

        verificationModal.classList.remove('hidden');
        verificationModal.classList.add('flex');
    }

    function closeVerificationModal() {
        verificationModal.classList.add('hidden');
        verificationModal.classList.remove('flex');
        selectedDecision = null;
    }

    function submitWeeklyVerification() {
        if (!verificationForm || !selectedDecision) return;

        const note = verificationForm.querySelector(
            '[name="catatan"]'
        );

        if (
            selectedDecision === 'perlu_revisi' &&
            (!note || note.value.trim() === '')
        ) {
            closeVerificationModal();

            if (note) {
                note.focus();
                note.classList.add('border-red-500');

                note.addEventListener('input', function removeError() {
                    note.classList.remove('border-red-500');
                    note.removeEventListener('input', removeError);
                });
            }

            return;
        }

        let decisionInput = verificationForm.querySelector(
            '[name="decision"]'
        );

        if (!decisionInput) {
            decisionInput = document.createElement('input');
            decisionInput.type = 'hidden';
            decisionInput.name = 'decision';
            verificationForm.appendChild(decisionInput);
        }

        decisionInput.value = selectedDecision;

        const confirmButton = document.getElementById(
            'confirmVerificationButton'
        );

        confirmButton.disabled = true;
        confirmButton.textContent = 'Memproses...';

        verificationForm.submit();
    }

    verificationModal.addEventListener('click', function(event) {
        if (event.target === verificationModal) {
            closeVerificationModal();
        }
    });

    document.addEventListener('keydown', function(event) {
        if (
            event.key === 'Escape' &&
            !verificationModal.classList.contains('hidden')
        ) {
            closeVerificationModal();
        }
    });
</script>

</body>

</html>