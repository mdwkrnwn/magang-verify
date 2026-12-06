<?php
$requiredValue = (string) ($documentFormValues['dokumen_wajib'] ?? '');
$optionalValue = (string) ($documentFormValues['dokumen_opsional'] ?? '');
$documentSectionClass = $documentSectionClass
    ?? 'rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6';
$documentGroups = [
    [
        'name' => 'dokumen_wajib',
        'title' => 'Dokumen wajib',
        'description' => 'Mahasiswa harus mengunggah setiap dokumen di daftar ini.',
        'placeholder' => 'Contoh: Surat rekomendasi',
        'value' => $requiredValue,
    ],
    [
        'name' => 'dokumen_opsional',
        'title' => 'Dokumen opsional',
        'description' => 'Mahasiswa boleh melewati dokumen di daftar ini.',
        'placeholder' => 'Contoh: Portofolio',
        'value' => $optionalValue,
    ],
];
?>

<section class="<?= e($documentSectionClass) ?>">
    <div class="mb-5">
        <h2 class="font-semibold text-slate-900">Dokumen Persyaratan</h2>
        <p class="mt-1 text-sm text-slate-500">Tambahkan nama dokumen; tekan Enter atau tempel beberapa nama yang dipisahkan baris baru.</p>
    </div>

    <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
        <?php foreach ($documentGroups as $group): ?>
            <?php
            $names = array_values(array_filter(
                array_map('trim', preg_split('/\r\n|\r|\n/', $group['value']) ?: []),
                static fn(string $name): bool => $name !== ''
            ));
            ?>
            <div
                data-document-chip-editor
                data-field="<?= e($group['name']) ?>"
                data-limit="150"
                class="min-w-0 rounded-xl border border-slate-200 bg-slate-50/70 p-4"
            >
                <label for="<?= e($group['name']) ?>_entry" class="block text-sm font-semibold text-slate-800">
                    <?= e($group['title']) ?>
                </label>
                <p class="mt-1 text-xs leading-5 text-slate-500"><?= e($group['description']) ?></p>

                <div data-chip-list class="mt-3 flex min-h-8 flex-wrap gap-2">
                    <?php foreach ($names as $name): ?>
                        <span class="inline-flex max-w-full items-center gap-1.5 rounded-full border border-blue-100 bg-blue-50 py-1 pl-3 pr-1 text-xs font-medium text-blue-800">
                            <span class="break-words"><?= e($name) ?></span>
                            <button
                                type="button"
                                data-chip-remove
                                aria-label="Hapus <?= e($name) ?>"
                                class="inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-full text-blue-700 transition hover:bg-blue-100 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            >&times;</button>
                        </span>
                    <?php endforeach; ?>
                </div>

                <input
                    type="hidden"
                    name="<?= e($group['name']) ?>"
                    value="<?= e(implode(PHP_EOL, $names)) ?>"
                    data-chip-value
                >

                <div class="mt-3 flex gap-2">
                    <input
                        id="<?= e($group['name']) ?>_entry"
                        type="text"
                        maxlength="150"
                        autocomplete="off"
                        placeholder="<?= e($group['placeholder']) ?>"
                        data-chip-entry
                        class="min-w-0 flex-1 rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                    >
                    <button
                        type="button"
                        data-chip-add
                        class="shrink-0 rounded-lg bg-blue-600 px-3.5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                    >Tambah</button>
                </div>
                <p data-chip-feedback aria-live="polite" class="mt-2 min-h-4 text-xs text-slate-500">Satu nama dokumen maksimal 150 karakter.</p>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<script>
    (() => {
        document.querySelectorAll('[data-document-chip-editor]').forEach((editor) => {
            const list = editor.querySelector('[data-chip-list]');
            const hidden = editor.querySelector('[data-chip-value]');
            const input = editor.querySelector('[data-chip-entry]');
            const addButton = editor.querySelector('[data-chip-add]');
            const feedback = editor.querySelector('[data-chip-feedback]');
            const maxLength = Number(editor.dataset.limit || 150);
            let names = Array.from(list.querySelectorAll('[data-chip-remove]'))
                .map((button) => button.parentElement.querySelector('span').textContent.trim());

            const sync = () => {
                hidden.value = names.join('\n');
            };

            const showFeedback = (message, isError = false) => {
                feedback.textContent = message;
                feedback.classList.toggle('text-red-600', isError);
                feedback.classList.toggle('text-slate-500', !isError);
            };

            const render = () => {
                list.replaceChildren();
                names.forEach((name) => {
                    const chip = document.createElement('span');
                    chip.className = 'inline-flex max-w-full items-center gap-1.5 rounded-full border border-blue-100 bg-blue-50 py-1 pl-3 pr-1 text-xs font-medium text-blue-800';

                    const label = document.createElement('span');
                    label.className = 'break-words';
                    label.textContent = name;

                    const remove = document.createElement('button');
                    remove.type = 'button';
                    remove.dataset.chipRemove = '';
                    remove.setAttribute('aria-label', 'Hapus ' + name);
                    remove.className = 'inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-full text-blue-700 transition hover:bg-blue-100 focus:outline-none focus:ring-2 focus:ring-blue-500';
                    remove.textContent = '\u00d7';
                    remove.addEventListener('click', () => {
                        names = names.filter((item) => item !== name);
                        sync();
                        render();
                        showFeedback('Dokumen dihapus.');
                    });

                    chip.append(label, remove);
                    list.append(chip);
                });
                sync();
            };

            const addNames = (values) => {
                let added = 0;
                let duplicate = false;
                let tooLong = false;
                let empty = false;
                values.forEach((value) => {
                    const name = value.trim();
                    if (!name) {
                        empty = true;
                        return;
                    }
                    if (name.length > maxLength) {
                        tooLong = true;
                        return;
                    }
                    if (names.some((item) => item.toLocaleLowerCase() === name.toLocaleLowerCase())) {
                        duplicate = true;
                        return;
                    }
                    names.push(name);
                    added += 1;
                });
                render();

                if (tooLong) {
                    showFeedback('Nama dokumen maksimal ' + maxLength + ' karakter.', true);
                } else if (duplicate) {
                    showFeedback('Nama dokumen tersebut sudah ada.', true);
                } else if (!added && empty) {
                    showFeedback('Masukkan nama dokumen terlebih dahulu.', true);
                } else if (added) {
                    showFeedback(added === 1 ? 'Dokumen ditambahkan.' : added + ' dokumen ditambahkan.');
                }
            };

            const addFromInput = () => {
                addNames([input.value]);
                input.value = '';
                input.focus();
            };

            addButton.addEventListener('click', addFromInput);
            input.addEventListener('keydown', (event) => {
                if (event.key === 'Enter') {
                    event.preventDefault();
                    addFromInput();
                }
            });
            input.addEventListener('paste', (event) => {
                const text = event.clipboardData?.getData('text') || '';
                if (!/[\r\n]/.test(text)) {
                    return;
                }
                event.preventDefault();
                addNames(text.split(/\r\n|\r|\n/));
                input.value = '';
            });

            render();
        });
    })();
</script>
