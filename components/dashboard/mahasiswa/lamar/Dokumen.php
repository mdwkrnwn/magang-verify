<section class="p-4 sm:p-5 lg:p-6 bg-white border border-slate-200 rounded-xl">
    <div class="flex items-start gap-3 mb-5">
        <div class="flex items-center justify-center w-9 h-9 shrink-0 rounded-lg bg-amber-50 text-amber-600">
            <?= icon('folder', 'w-4 h-4') ?>
        </div>
        <div>
            <h2 class="text-base sm:text-lg font-semibold text-slate-900">Dokumen Pengajuan</h2>
            <p class="mt-1 text-xs sm:text-sm text-slate-500">Unggah dokumen dalam format PDF, maksimal 5 MB per file.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <?php foreach ($requirements as $requirement): ?>
            <?php $field = $requirement['field']; ?>
            <div class="min-w-0 rounded-lg border border-slate-200 p-3">
                <label for="<?= e($field) ?>" class="mb-2 block text-sm font-medium text-slate-700">
                    <?= e($requirement['nama_dokumen']) ?>
                    <?php if ($requirement['wajib']): ?>
                        <span class="text-red-500">*</span>
                    <?php else: ?>
                        <span class="text-xs font-normal text-slate-400">Opsional</span>
                    <?php endif; ?>
                </label>
                <input
                    id="<?= e($field) ?>"
                    name="<?= e($field) ?>"
                    type="file"
                    accept=".pdf,application/pdf"
                    form="form-pengajuan"
                    <?= $requirement['wajib'] ? 'required' : '' ?>
                    class="block w-full min-w-0 text-xs text-slate-500 file:mr-2 file:mb-1 file:rounded-lg file:border-0 file:px-3 file:py-2 file:text-xs file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
                >
                <?php if (!empty($errors[$field])): ?>
                    <p class="mt-2 text-xs text-red-600"><?= e($errors[$field]) ?></p>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
</section>
