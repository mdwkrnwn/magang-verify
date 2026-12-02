<section class="bg-white border border-slate-200 rounded-xl overflow-hidden">

    <div class="px-5 py-4 border-b border-slate-200">

        <h2 class="text-sm font-semibold text-slate-800">
            Dokumen Pengajuan
        </h2>

    </div>


    <div class="divide-y divide-slate-100">
        <?php foreach ($pengajuanDetail['persyaratan_dokumen'] as $dokumen): ?>
            <div
                class="flex flex-col gap-3 p-5
                       sm:flex-row sm:items-center sm:justify-between"
            >
                <div>
                    <p class="text-sm font-medium text-slate-800">
                        <?= e($dokumen['nama_dokumen']) ?>
                        <?php if ($dokumen['wajib']): ?>
                            <span class="text-xs font-medium text-red-600">Wajib</span>
                        <?php else: ?>
                            <span class="text-xs font-medium text-slate-500">Opsional</span>
                        <?php endif; ?>
                    </p>
                    <p class="mt-1 text-xs text-slate-500">
                        <?= $dokumen['diunggah']
                            ? 'Diunggah: ' . e($dokumen['nama_file'])
                            : ($dokumen['wajib'] ? 'Belum diunggah' : 'Tidak diunggah') ?>
                    </p>
                </div>
                <span
                    class="inline-flex items-center justify-center
                           h-9 px-4
                           text-xs font-medium
                           <?= $dokumen['diunggah']
                               ? 'text-emerald-700 bg-emerald-50 border-emerald-200'
                               : ($dokumen['wajib']
                                   ? 'text-red-700 bg-red-50 border-red-200'
                                   : 'text-slate-500 bg-slate-50 border-slate-200') ?>
                           border
                           rounded-lg"
                >
                    <?= $dokumen['diunggah'] ? 'Diunggah' : ($dokumen['wajib'] ? 'Belum diunggah' : 'Opsional') ?>
                </span>
            </div>
        <?php endforeach; ?>
    </div>

</section>