<section class="grid grid-cols-1 gap-4 mb-6 sm:grid-cols-2 xl:grid-cols-4">

    <!-- Persiapan -->
    <div class="p-5 bg-white border border-slate-100 shadow-sm rounded-2xl">

        <div class="flex items-center justify-between">

            <div>

                <p class="text-sm font-medium text-slate-500">
                    Persiapan
                </p>

                <p class="mt-2 text-3xl font-bold text-slate-900">
                    <?= (int) ($statistics['persiapan'] ?? 0) ?>
                </p>

                <p class="mt-1 text-xs text-slate-400">
                    Penempatan belum dimulai
                </p>

            </div>

            <div class="flex items-center justify-center w-11 h-11 text-blue-600 bg-blue-50 rounded-xl">

                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M12 6v6l4 2"
                    />
                </svg>

            </div>

        </div>

    </div>


    <!-- Berlangsung -->
    <div class="p-5 bg-white border border-slate-100 shadow-sm rounded-2xl">

        <div class="flex items-center justify-between">

            <div>

                <p class="text-sm font-medium text-slate-500">
                    Sedang Magang
                </p>

                <p class="mt-2 text-3xl font-bold text-slate-900">
                    <?= (int) ($statistics['berlangsung'] ?? 0) ?>
                </p>

                <p class="mt-1 text-xs text-slate-400">
                    Mahasiswa sedang magang
                </p>

            </div>

            <div class="flex items-center justify-center w-11 h-11 text-emerald-600 bg-emerald-50 rounded-xl">

                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M13 10V3L4 14h7v7l9-11h-7z"
                    />
                </svg>

            </div>

        </div>

    </div>


    <!-- Menunggu Penilaian -->
    <div class="p-5 bg-white border border-slate-100 shadow-sm rounded-2xl">

        <div class="flex items-center justify-between">

            <div>

                <p class="text-sm font-medium text-slate-500">
                    Menunggu Penilaian
                </p>

                <p class="mt-2 text-3xl font-bold text-slate-900">
                    <?= (int) ($statistics['menunggu_penilaian'] ?? 0) ?>
                </p>

                <p class="mt-1 text-xs text-slate-400">
                    Penempatan masuk tahap penilaian
                </p>

            </div>

            <div class="flex items-center justify-center w-11 h-11 text-amber-600 bg-amber-50 rounded-xl">

                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z"
                    />
                </svg>

            </div>

        </div>

    </div>


    <!-- Selesai -->
    <div class="p-5 bg-white border border-slate-100 shadow-sm rounded-2xl">

        <div class="flex items-center justify-between">

            <div>

                <p class="text-sm font-medium text-slate-500">
                    Selesai
                </p>

                <p class="mt-2 text-3xl font-bold text-slate-900">
                    <?= (int) ($statistics['selesai'] ?? 0) ?>
                </p>

                <p class="mt-1 text-xs text-slate-400">
                    Penempatan telah selesai
                </p>

            </div>

            <div class="flex items-center justify-center w-11 h-11 text-slate-600 bg-slate-100 rounded-xl">

                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M5 13l4 4L19 7"
                    />
                </svg>

            </div>

        </div>

    </div>

</section>