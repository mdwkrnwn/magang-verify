<?php

$base = url('/');
$active = 'users';

$roleLabels = [
    'mahasiswa' => 'Mahasiswa',
    'dosen' => 'Dosen',
    'koordinator_magang' => 'Koordinator Magang',
    'tendik' => 'Tenaga Kependidikan',
];

$currentRole = (string) ($form['role'] ?? '');
?>

<!DOCTYPE html>
<html lang="id">

<?php include __DIR__ . '/../../../../components/dashboard/tendik/Head.php'; ?>

<style>
    /* Pastikan atribut hidden tetap berlaku meskipun elemen memakai class Tailwind seperti grid. */
    [hidden] {
        display: none !important;
    }
</style>

<body class="bg-slate-50 font-[Poppins] text-gray-900 overflow-x-hidden">

    <?php include __DIR__ . '/../../../../components/dashboard/tendik/Sidebar.php'; ?>
    <?php include __DIR__ . '/../../../../components/dashboard/shared/Header.php'; ?>

    <main class="min-h-screen pt-20 bg-slate-50 lg:ml-64">
        <div class="mx-auto max-w-[1600px] px-4 py-6 sm:px-6 sm:py-8 lg:px-8">
            <div class="w-full mx-auto">

                <div class="mb-6">
                    <a href="<?= e(url('/dashboard/tendik/users')) ?>"
                        class="inline-flex items-center gap-2 text-sm font-medium text-gray-500 transition hover:text-blue-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                        </svg>
                        Kembali ke Manajemen User
                    </a>

                    <div class="flex flex-col gap-4 mt-4 sm:flex-row sm:items-end sm:justify-between">
                        <div>
                            <h1 class="text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">Tambah User</h1>
                            <p class="mt-2 text-sm leading-6 text-gray-500">
                                Buat satu akun pengguna secara manual atau import beberapa akun sekaligus melalui CSV.
                            </p>
                        </div>

                        <a href="<?= e(url('/dashboard/tendik/users/import')) ?>"
                            class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl border border-blue-200 bg-blue-50 px-4 py-2.5 text-sm font-semibold text-blue-700 transition hover:border-blue-300 hover:bg-blue-100">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 16V4m0 0L8 8m4-4l4 4M4 16v3a1 1 0 001 1h14a1 1 0 001-1v-3" />
                            </svg>
                            Import CSV
                        </a>
                    </div>
                </div>

                <?php if (!empty($error)): ?>
                    <div class="flex items-start gap-3 px-4 py-3 mb-5 text-sm text-red-700 border border-red-200 rounded-xl bg-red-50">
                        <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" />
                        </svg>
                        <p><?= e($error) ?></p>
                    </div>
                <?php endif; ?>

                <?php if (!empty($success)): ?>
                    <div class="flex items-start gap-3 px-4 py-3 mb-5 text-sm border rounded-xl border-emerald-200 bg-emerald-50 text-emerald-700">
                        <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.003 12.003 0 003 9c0 5.591 3.824 10.29 9 11.622C17.176 19.29 21 14.591 21 9c0-1.042-.133-2.053-.382-3.016z" />
                        </svg>
                        <p><?= e($success) ?></p>
                    </div>
                <?php endif; ?>

                <form method="POST" action="<?= e(url('/dashboard/tendik/users/create')) ?>"
                    class="overflow-hidden bg-white border shadow-sm rounded-2xl border-slate-200">
                    <input type="hidden" name="_csrf_token" value="<?= e(csrfToken()) ?>">

                    <div class="px-5 py-5 border-b border-slate-100 sm:px-7">
                        <div class="mb-6">
                            <h2 class="text-base font-semibold text-gray-900">Informasi Akun</h2>
                            <p class="mt-1 text-xs text-gray-500">
                                Masukkan nama pengguna. Identitas login serta password awal dibuat berdasarkan role.
                            </p>
                        </div>

                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <div id="coordinator-source-field" class="sm:col-span-2" hidden>
                                <label for="source_type" class="block mb-2 text-sm font-medium text-gray-700">Sumber Akun Koordinator <span class="text-red-500">*</span></label>
                                <select id="source_type" name="source_type" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-gray-800">
                                    <option value="dosen">Ambil dari akun Dosen terdaftar</option>
                                    <option value="tendik">Ambil dari akun Tendik terdaftar</option>
                                    <option value="manual" selected>Input akun secara manual</option>
                                </select>
                                <p class="mt-1.5 text-xs text-gray-400">Jika mengambil akun terdaftar, role asal (Dosen/Tendik) tetap dipertahankan.</p>
                            </div>

                            <div id="coordinator-existing-field" class="sm:col-span-2" hidden>
                                <label for="source-picker-button" class="block mb-2 text-sm font-medium text-gray-700">Pilih Akun Terdaftar <span class="text-red-500">*</span></label>
                                <div id="source-picker" class="relative">
                                    <button id="source-picker-button" type="button" aria-haspopup="listbox" aria-expanded="false"
                                        class="flex w-full items-center justify-between rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-left text-sm text-gray-800 outline-none transition hover:border-blue-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                                        <span id="source-picker-label" class="text-gray-400">Pilih akun terdaftar</span>
                                        <svg class="h-4 w-4 shrink-0 text-gray-500" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.22 7.22a.75.75 0 011.06 0L10 10.94l3.72-3.72a.75.75 0 111.06 1.06l-4.25 4.25a.75.75 0 01-1.06 0L5.22 8.28a.75.75 0 010-1.06z" clip-rule="evenodd" /></svg>
                                    </button>
                                    <div id="source-picker-menu" class="absolute z-30 mt-2 w-full rounded-xl border border-slate-200 bg-white p-2 shadow-lg" hidden>
                                        <input id="source-search" type="search" autocomplete="off" role="searchbox"
                                            placeholder="Cari nama atau nomor identitas..."
                                            class="mb-2 w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-gray-800 outline-none placeholder:text-gray-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                                        <div id="source-picker-options" role="listbox" class="max-h-60 overflow-y-auto"></div>
                                        <p id="source-search-empty" class="px-3 py-3 text-sm text-amber-600" hidden>Akun tidak ditemukan. Coba kata kunci lain.</p>
                                    </div>
                                    <select id="source_identity" name="source_identity" class="hidden" tabindex="-1" aria-hidden="true">
                                        <option value="">Pilih akun</option>
                                        <?php foreach (($coordinatorCandidates['dosen'] ?? []) as $candidate): ?>
                                            <option data-source="dosen" value="<?= e($candidate['identity']) ?>">
                                                <?= e($candidate['name']) ?> — NIDN: <?= e($candidate['identity']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                        <?php foreach (($coordinatorCandidates['tendik'] ?? []) as $candidate): ?>
                                            <option data-source="tendik" value="<?= e($candidate['identity']) ?>">
                                                <?= e($candidate['name']) ?> — NIP: <?= e($candidate['identity']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <p class="mt-1.5 text-xs text-gray-400">Klik pilihan akun untuk membuka daftar, lalu cari nama atau nomor identitas langsung di dalam dropdown.</p>
                            </div>
                            
                            <div id="name-field">
                                <label for="name" class="block mb-2 text-sm font-medium text-gray-700">
                                    Nama Lengkap <span class="text-red-500">*</span>
                                </label>
                                <input id="name" name="name" type="text" value="<?= e($form['name'] ?? '') ?>"
                                    required maxlength="150" placeholder="Masukkan nama lengkap"
                                    class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-gray-800 outline-none transition placeholder:text-gray-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                            </div>

                            <div id="email-field">
                                <label for="email" class="block mb-2 text-sm font-medium text-gray-700">
                                    Email
                                </label>
                                <input id="email" name="email" type="email" value="<?= e($form['email'] ?? '') ?>"
                                    maxlength="150" autocomplete="email" placeholder="nama@email.com"
                                    class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-gray-800 outline-none transition placeholder:text-gray-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                            </div>

                            <div class="sm:col-span-2">
                                <label for="role" class="block mb-2 text-sm font-medium text-gray-700">
                                    Role Pengguna <span class="text-red-500">*</span>
                                </label>
                                <select id="role" name="role" required
                                    class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-gray-800 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                                    <option value="">Pilih role pengguna</option>
                                    <?php foreach ($roles as $roleOption): ?>
                                        <option value="<?= e($roleOption) ?>" <?= $currentRole === $roleOption ? 'selected' : '' ?>>
                                            <?= e($roleLabels[$roleOption] ?? ucfirst(str_replace('_', ' ', $roleOption))) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <p class="mt-1.5 text-xs text-gray-400">
                                    Koordinator Magang dapat menggunakan akun Dosen/Tendik yang sudah terdaftar atau membuat akun baru. Akun Mitra dikelola oleh Koordinator Magang.
                                </p>
                            </div>

                            <div id="coordinator-identity-type-field" class="sm:col-span-2" hidden>
                                <label for="identity_type" class="block mb-2 text-sm font-medium text-gray-700">Jenis Identitas Login <span class="text-red-500">*</span></label>
                                <select id="identity_type" name="identity_type" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-gray-800">
                                    <option value="nidn">NIDN</option>
                                    <option value="nip">NIP</option>
                                </select>
                            </div>

                            <div id="nim-field" class="sm:col-span-2" hidden>
                                <label for="nim" class="block mb-2 text-sm font-medium text-gray-700">
                                    NIM <span class="text-red-500">*</span>
                                </label>
                                <input id="nim" name="nim" type="text" value="<?= e($form['nim'] ?? '') ?>"
                                    minlength="3" maxlength="30" placeholder="Masukkan NIM"
                                    class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-gray-800 outline-none transition placeholder:text-gray-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                                <p class="mt-1.5 text-xs text-gray-400">NIM menjadi identitas login dan password awal mahasiswa.</p>
                            </div>

                            <div id="nidn-field" class="sm:col-span-2" hidden>
                                <label for="nidn" class="block mb-2 text-sm font-medium text-gray-700">
                                    NIDN <span class="text-red-500">*</span>
                                </label>
                                <input id="nidn" name="nidn" type="text" value="<?= e($form['nidn'] ?? '') ?>"
                                    minlength="3" maxlength="30" placeholder="Masukkan NIDN"
                                    class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-gray-800 outline-none transition placeholder:text-gray-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                                <p class="mt-1.5 text-xs text-gray-400">NIDN menjadi identitas login dan password awal dosen atau koordinator magang.</p>
                            </div>

                            <div id="no-telepon-field" class="sm:col-span-2" hidden>
                                <label for="no_telepon" class="block mb-2 text-sm font-medium text-gray-700">
                                    Nomor Telepon <span class="text-red-500">*</span>
                                </label>
                                <input id="no_telepon" name="no_telepon" type="tel"
                                    value="<?= e($form['no_telepon'] ?? '') ?>" maxlength="20"
                                    inputmode="tel" autocomplete="tel" placeholder="Contoh: 081234567890"
                                    class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-gray-800 outline-none transition placeholder:text-gray-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                                <p class="mt-1.5 text-xs text-gray-400">Nomor telepon disimpan pada profil dosen atau tenaga kependidikan.</p>
                            </div>

                            <div id="nip-field" class="sm:col-span-2" hidden>
                                <label for="nip" class="block mb-2 text-sm font-medium text-gray-700">
                                    NIP <span class="text-red-500">*</span>
                                </label>
                                <input id="nip" name="nip" type="text" value="<?= e($form['nip'] ?? '') ?>"
                                    maxlength="30" placeholder="Masukkan NIP"
                                    class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-gray-800 outline-none transition placeholder:text-gray-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                                <p class="mt-1.5 text-xs text-gray-400">NIP menjadi identitas login dan password awal tenaga kependidikan.</p>
                            </div>

                            <div id="student-extra-fields" class="grid grid-cols-1 gap-5 sm:col-span-2 sm:grid-cols-2" hidden>
                                <div>
                                    <label for="program_studi" class="block mb-2 text-sm font-medium text-gray-700">
                                        Program Studi <span class="text-red-500">*</span>
                                    </label>
                                    <input id="program_studi" name="program_studi" type="text"
                                        value="<?= e($form['program_studi'] ?? '') ?>" maxlength="150"
                                        placeholder="Masukkan program studi"
                                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-gray-800 outline-none transition placeholder:text-gray-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                                </div>
                                <div>
                                    <label for="angkatan" class="block mb-2 text-sm font-medium text-gray-700">
                                        Angkatan <span class="text-red-500">*</span>
                                    </label>
                                    <input id="angkatan" name="angkatan" type="number"
                                        value="<?= e($form['angkatan'] ?? '') ?>" min="1900" max="2100"
                                        placeholder="Contoh: 2024"
                                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-gray-800 outline-none transition placeholder:text-gray-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="px-5 py-5 border-b border-slate-100 bg-blue-50/60 sm:px-7">
                        <div class="flex items-start gap-3">
                            <svg class="mt-0.5 h-5 w-5 shrink-0 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 11c0 1.105-.895 2-2 2s-2-.895-2-2  .895-2 2-2 2 .895 2 2zm0 0v2m0-9a7 7 0 100 14 7 7 0 000-14z" />
                            </svg>
                            <div>
                                <h2 class="text-sm font-semibold text-gray-900">Password Awal Dibuat Otomatis</h2>
                                <p class="mt-1 text-xs leading-5 text-gray-600">
                                    Password awal mengikuti identitas akun: NIM untuk Mahasiswa, NIDN/NIP untuk akun Koordinator Magang manual, serta identitas akun asal jika menggunakan Dosen/Tendik. Password disimpan dalam bentuk hash.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col-reverse gap-3 px-5 py-4 border-t border-slate-100 bg-slate-50/70 sm:flex-row sm:justify-end sm:px-7">
                        <a href="<?= e(url('/dashboard/tendik/users')) ?>"
                            class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-gray-600 transition hover:bg-slate-50">
                            Batal
                        </a>
                        <button type="submit"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-200">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                            </svg>
                            Simpan User
                        </button>
                    </div>
                </form>
            </div>

            <?php include __DIR__ . '/../../../../components/dashboard/tendik/Footer.php'; ?>
        </div>
    </main>

    <script>
        (() => {
            const roleSelect = document.getElementById('role');
            if (!roleSelect) return;

            const sourceType = document.getElementById('source_type');
            const sourceIdentity = document.getElementById('source_identity');
            const sourceSearch = document.getElementById('source-search');
            const sourceSearchEmpty = document.getElementById('source-search-empty');
            const sourcePickerButton = document.getElementById('source-picker-button');
            const sourcePickerMenu = document.getElementById('source-picker-menu');
            const sourcePickerLabel = document.getElementById('source-picker-label');
            const sourcePickerOptions = document.getElementById('source-picker-options');
            const identityType = document.getElementById('identity_type');
            const nameField = document.getElementById('name-field');
            const emailField = document.getElementById('email-field');
            const nameInput = document.getElementById('name');
            const emailInput = document.getElementById('email');

            const fields = {
                mahasiswa: ['nim-field', 'student-extra-fields'],
                dosen: ['nidn-field', 'no-telepon-field'],
                koordinator_magang: ['coordinator-source-field'],
                tendik: ['nip-field', 'no-telepon-field'],
            };

            const inputIds = ['nim', 'nidn', 'nip', 'program_studi', 'angkatan', 'no_telepon'];

            const closeSourcePicker = () => {
                sourcePickerMenu.hidden = true;
                sourcePickerButton.setAttribute('aria-expanded', 'false');
            };

            const renderCoordinatorCandidates = () => {
                const source = sourceType.value;
                const keyword = sourceSearch.value.trim().toLocaleLowerCase('id');
                const selectedOption = sourceIdentity.selectedOptions[0];
                sourcePickerOptions.innerHTML = '';
                let visibleCount = 0;

                Array.from(sourceIdentity.options).forEach((option) => {
                    if (!option.value || option.dataset.source !== source) return;
                    if (!option.textContent.toLocaleLowerCase('id').includes(keyword)) return;

                    visibleCount++;
                    const item = document.createElement('button');
                    item.type = 'button';
                    item.setAttribute('role', 'option');
                    item.setAttribute('aria-selected', String(option.value === sourceIdentity.value));
                    item.className = 'block w-full rounded-lg px-3 py-2.5 text-left text-sm text-gray-700 transition hover:bg-blue-50 hover:text-blue-700 aria-selected:bg-blue-50 aria-selected:text-blue-700';
                    item.textContent = option.textContent.trim();
                    item.addEventListener('click', () => {
                        sourceIdentity.value = option.value;
                        sourcePickerLabel.textContent = option.textContent.trim();
                        sourcePickerLabel.classList.remove('text-gray-400');
                        closeSourcePicker();
                        sourceSearch.value = '';
                    });
                    sourcePickerOptions.appendChild(item);
                });

                sourceSearchEmpty.hidden = visibleCount !== 0;
            };


            const updateCoordinatorSource = () => {
                const source = sourceType.value;
                const isCoordinator = roleSelect.value === 'koordinator_magang';
                const isExisting = isCoordinator && ['dosen', 'tendik'].includes(source);
                const isManual = isCoordinator && source === 'manual';

                document.getElementById('coordinator-existing-field').hidden = !isExisting;
                document.getElementById('coordinator-identity-type-field').hidden = !isManual;
                nameField.hidden = isExisting;
                emailField.hidden = isExisting;
                nameInput.required = !isExisting;
                emailInput.required = !isExisting;

                if (isExisting && sourceIdentity.selectedOptions[0]?.dataset.source !== source) {
                    sourceIdentity.value = '';
                    sourcePickerLabel.textContent = 'Pilih akun terdaftar';
                    sourcePickerLabel.classList.add('text-gray-400');
                }
                renderCoordinatorCandidates();

                document.getElementById('nidn-field').hidden = !(
                    (isCoordinator && isManual && identityType.value === 'nidn') ||
                    roleSelect.value === 'dosen'
                );
                document.getElementById('nip-field').hidden = !(
                    (isCoordinator && isManual && identityType.value === 'nip') ||
                    roleSelect.value === 'tendik'
                );
                document.getElementById('no-telepon-field').hidden =
                    !['dosen', 'tendik'].includes(roleSelect.value);
            };

            const updateRoleFields = () => {
                const selectedRole = roleSelect.value;
                const visibleIds = fields[selectedRole] || [];

                ['nim-field', 'nidn-field', 'nip-field', 'student-extra-fields',
                 'no-telepon-field', 'coordinator-source-field'].forEach((fieldId) => {
                    const field = document.getElementById(fieldId);
                    if (field) field.hidden = !visibleIds.includes(fieldId);
                });

                inputIds.forEach((inputId) => {
                    const input = document.getElementById(inputId);
                    if (!input) return;
                    const isRequired = selectedRole === 'mahasiswa'
                        ? ['nim', 'program_studi', 'angkatan'].includes(inputId)
                        : selectedRole === 'dosen'
                            ? inputId === 'nidn' || inputId === 'no_telepon'
                            : selectedRole === 'tendik'
                                ? inputId === 'nip' || inputId === 'no_telepon'
                                : selectedRole === 'koordinator_magang'
                                    ? (sourceType.value === 'manual' &&
                                        ((identityType.value === 'nidn' && inputId === 'nidn') ||
                                         (identityType.value === 'nip' && inputId === 'nip')))
                                    : false;
                    input.required = isRequired;
                    input.disabled = !isRequired;
                });

                const isCoordinator = selectedRole === 'koordinator_magang';
                sourceType.disabled = !isCoordinator;
                identityType.disabled = !(isCoordinator && sourceType.value === 'manual');
                sourceIdentity.disabled = !(isCoordinator && ['dosen', 'tendik'].includes(sourceType.value));
                updateCoordinatorSource();
            };

            roleSelect.addEventListener('change', updateRoleFields);
            sourceType.addEventListener('change', updateRoleFields);
            identityType.addEventListener('change', updateRoleFields);
            sourcePickerButton.addEventListener('click', () => {
                const willOpen = sourcePickerMenu.hidden;
                sourcePickerMenu.hidden = !willOpen;
                sourcePickerButton.setAttribute('aria-expanded', String(willOpen));
                if (willOpen) {
                    sourceSearch.value = '';
                    renderCoordinatorCandidates();
                    sourceSearch.focus();
                }
            });
            sourceSearch.addEventListener('input', renderCoordinatorCandidates);
            sourceType.addEventListener('change', () => {
                sourceSearch.value = '';
                sourceIdentity.value = '';
                sourcePickerLabel.textContent = 'Pilih akun terdaftar';
                sourcePickerLabel.classList.add('text-gray-400');
                closeSourcePicker();
                renderCoordinatorCandidates();
            });
            document.addEventListener('click', (event) => {
                if (!document.getElementById('source-picker').contains(event.target)) closeSourcePicker();
            });
            updateRoleFields();
        })();
    </script>

</body>

</html>