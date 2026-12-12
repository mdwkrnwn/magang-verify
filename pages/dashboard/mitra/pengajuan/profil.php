<?php
$base = url('/');
$active = 'pengajuan';

$profile = is_array($profile ?? null) ? $profile : [];

$skills = $profile['skills'] ?? [];
$experiences = $profile['pengalaman'] ?? [];
$projects = $profile['daftar_proyek'] ?? [];
$certificates = $profile['daftar_sertifikat'] ?? [];

$formatDate = static function ($date): string {
    if (empty($date)) {
        return '-';
    }

    $timestamp = strtotime((string) $date);

    return $timestamp ? date('d M Y', $timestamp) : '-';
};

$period = static function ($start, $end) use ($formatDate): string {
    return $formatDate($start) . ' – ' . $formatDate($end);
};

$name = (string) ($profile['nama'] ?? 'Mahasiswa');
$initial = strtoupper(substr(trim($name), 0, 1));
?>

<!DOCTYPE html>
<html lang="id">

<?php include __DIR__ . '/../../../../components/dashboard/mitra/Head.php'; ?>

<body class="bg-slate-50 font-[Poppins] text-gray-900 overflow-x-hidden">

    <?php include __DIR__ . '/../../../../components/dashboard/mitra/Sidebar.php'; ?>
    <?php include __DIR__ . '/../../../../components/dashboard/shared/Header.php'; ?>

    <main class="min-h-screen pt-20 bg-slate-50 lg:ml-64">
        <div class="mx-auto max-w-[1600px] px-4 py-6 sm:px-6 sm:py-8 lg:px-8">

            <!-- Tombol Kembali -->
            <a
                href="<?= e(url('/dashboard/mitra/pengajuan')) ?>"
                class="inline-flex items-center gap-2 mb-6 text-sm font-medium transition text-slate-600 hover:text-blue-600">
                <svg
                    class="w-4 h-4"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round">
                    <path d="M19 12H5" />
                    <path d="M12 19l-7-7 7-7" />
                </svg>

                Kembali ke Pengajuan
            </a>

            <!-- Identitas Mahasiswa -->
            <section class="overflow-hidden bg-white border shadow-sm rounded-xl border-slate-200">
                <div class="p-6 border-b border-slate-100 bg-gradient-to-r from-blue-50 to-white sm:p-8">
                    <div class="flex flex-col gap-5 sm:flex-row sm:items-center">
                        <div class="flex items-center justify-center w-20 h-20 text-3xl font-bold text-blue-700 bg-blue-100 shrink-0 rounded-2xl">
                            <?= e($initial) ?>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-xs font-semibold tracking-wide text-blue-600 uppercase">
                                Profil Pelamar
                            </p>

                            <h1 class="mt-1 text-2xl font-bold text-gray-900">
                                <?= e($name) ?>
                            </h1>

                            <p class="mt-2 text-sm text-slate-500">
                                <?= e((string) ($profile['nim'] ?? '-')) ?>

                                <span class="mx-1 text-slate-300">|</span>

                                <?= e((string) ($profile['prodi'] ?? '-')) ?>

                                <?php if (!empty($profile['angkatan'])): ?>
                                    <span class="mx-1 text-slate-300">|</span>
                                    Angkatan <?= e((string) $profile['angkatan']) ?>
                                <?php endif; ?>
                            </p>

                        </div>

                        <!-- Tombol CV -->
                        <?php if (!empty($profile['cv_path'])): ?>

                            <a
                                href="<?= e(url('/dashboard/mitra/pengajuan/cv/' . (int) ($profile['application_id'] ?? 0))) ?>"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">
                                <svg
                                    class="w-4 h-4"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M12 3v12" />
                                    <path d="m7 10 5 5 5-5" />
                                    <path d="M4 17v3h16v-3" />
                                </svg>

                                Lihat CV
                            </a>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Informasi Kontak -->
                <div class="grid grid-cols-1 gap-5 p-6 sm:grid-cols-2 lg:grid-cols-3">
                    <div>
                        <p class="text-xs font-medium text-slate-400">
                            Email
                        </p>

                        <p class="mt-1 text-sm font-medium break-all text-slate-700">
                            <?= e((string) ($profile['email'] ?? '-')) ?>
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-medium text-slate-400">
                            Nomor Telepon
                        </p>

                        <p class="mt-1 text-sm font-medium text-slate-700">
                            <?= e((string) ($profile['no_telepon'] ?? '-')) ?>
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-medium text-slate-400">
                            Alamat
                        </p>

                        <p class="mt-1 text-sm font-medium text-slate-700">
                            <?= e((string) ($profile['alamat'] ?? '-')) ?>
                        </p>
                    </div>

                    <div class="sm:col-span-2 lg:col-span-3">
                        <p class="text-xs font-medium text-slate-400">
                            Tentang Saya
                        </p>

                        <p class="mt-1 text-sm leading-relaxed whitespace-pre-line text-slate-600">
                            <?= e((string) ($profile['bio'] ?? 'Belum ada deskripsi profil.')) ?>
                        </p>
                    </div>
                </div>
            </section>

            <!-- Keterampilan -->
            <section class="p-6 mt-6 bg-white border shadow-sm rounded-xl border-slate-200">
                <h2 class="font-semibold text-gray-900">
                    Keterampilan
                </h2>

                <?php if ($skills): ?>
                    <div class="flex flex-wrap gap-2 mt-4">
                        <?php foreach ($skills as $skill): ?>
                            <span class="px-3 py-2 text-sm font-medium text-blue-700 rounded-lg bg-blue-50">
                                <?= e((string) $skill) ?>
                            </span>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="mt-3 text-sm text-slate-400">
                        Belum ada keterampilan yang ditambahkan.
                    </p>
                <?php endif; ?>
            </section>

            <!-- Pengalaman -->
            <section class="p-6 mt-6 bg-white border shadow-sm rounded-xl border-slate-200">
                <div class="flex items-center justify-between">
                    <h2 class="font-semibold text-gray-900">
                        Pengalaman
                    </h2>

                    <span class="text-xs text-slate-400">
                        <?= count($experiences) ?> pengalaman
                    </span>
                </div>

                <?php if ($experiences): ?>
                    <div class="mt-5 space-y-5">
                        <?php foreach ($experiences as $experience): ?>
                            <article class="pl-4 border-l-2 border-blue-200">
                                <h3 class="font-semibold text-gray-900">
                                    <?= e((string) ($experience['posisi'] ?? '-')) ?>
                                </h3>

                                <p class="mt-1 text-sm font-medium text-slate-600">
                                    <?= e((string) ($experience['instansi'] ?? '-')) ?>
                                </p>

                                <p class="mt-1 text-xs text-slate-400">

                                    <?= e($period(
                                        $experience['tanggal_mulai'] ?? null,
                                        $experience['tanggal_selesai'] ?? null
                                    )) ?>

                                    <?php if (!empty($experience['lokasi'])): ?>

                                        <span class="mx-1">|</span>

                                        <?= e((string) $experience['lokasi']) ?>

                                    <?php endif; ?>
                                </p>

                                <?php if (!empty($experience['deskripsi'])): ?>

                                    <p class="mt-3 text-sm leading-relaxed whitespace-pre-line text-slate-600">
                                        <?= e((string) $experience['deskripsi']) ?>
                                    </p>
                                <?php endif; ?>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="mt-4 text-sm text-slate-400">
                        Belum ada pengalaman yang ditambahkan.
                    </p>
                <?php endif; ?>
            </section>

            <!-- Portofolio -->
            <section class="p-6 mt-6 bg-white border shadow-sm rounded-xl border-slate-200">
                <div class="flex items-center justify-between">
                    <h2 class="font-semibold text-gray-900">
                        Portofolio
                    </h2>

                    <span class="text-xs text-slate-400">
                        <?= count($projects) ?> proyek terverifikasi
                    </span>
                </div>

                <?php if ($projects): ?>
                    <div class="grid grid-cols-1 gap-4 mt-5 lg:grid-cols-2">
                        <?php foreach ($projects as $project): ?>
                            <article class="p-5 border rounded-xl border-slate-200">
                                <div class="flex items-start justify-between gap-3">
                                    <h3 class="font-semibold text-gray-900">
                                        <?= e((string) ($project['judul'] ?? 'Proyek')) ?>
                                    </h3>
                                    <span class="shrink-0 rounded-full bg-emerald-50 px-2.5 py-1 text-[11px] font-medium text-emerald-700">
                                        Terverifikasi
                                    </span>
                                </div>
                                <?php if (!empty($project['deskripsi'])): ?>
                                    <p class="mt-3 text-sm leading-relaxed whitespace-pre-line text-slate-600">
                                        <?= e((string) $project['deskripsi']) ?>
                                    </p>
                                <?php endif; ?>

                                <!-- Teknologi -->
                                <?php if (!empty($project['teknologi'])): ?>
                                    <div class="flex flex-wrap gap-2 mt-4">
                                        <?php foreach ($project['teknologi'] as $technology): ?>

                                            <span class="rounded-md bg-slate-100 px-2.5 py-1 text-xs text-slate-600">
                                                <?= e((string) $technology) ?>
                                            </span>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                                <!-- Link Proyek -->
                                <div class="flex flex-wrap gap-3 mt-4 text-sm">
                                    <?php foreach (
                                        [
                                            'tautan' => 'Lihat Proyek',
                                            'tautan_github' => 'GitHub',
                                            'tautan_demo' => 'Demo'
                                        ] as $field => $label
                                    ): ?>

                                        <?php if (!empty($project[$field])): ?>
                                            <a
                                                href="<?= e((string) $project[$field]) ?>"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                class="inline-flex items-center gap-1.5 font-medium text-blue-600 transition hover:text-blue-700">

                                                <?= e($label) ?>

                                                <svg
                                                    class="w-4 h-4"
                                                    viewBox="0 0 24 24"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    stroke-width="1.8"
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <path d="M7 17L17 7" />
                                                    <path d="M7 7h10v10" />
                                                </svg>
                                            </a>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </div>

                                <!-- Berkas Portofolio -->
                                <?php if (!empty($project['berkas'])): ?>
                                    <div class="pt-3 mt-4 border-t border-slate-100">
                                        <p class="text-xs font-medium text-slate-500">
                                            Berkas Terlampir
                                        </p>
                                        <ul class="mt-2 space-y-1">
                                            <?php foreach ($project['berkas'] as $file): ?>
                                                <li class="flex items-center gap-2 text-xs text-slate-600">
                                                    <svg
                                                        class="w-4 h-4 shrink-0 text-slate-400"
                                                        viewBox="0 0 24 24"
                                                        fill="none"
                                                        stroke="currentColor"
                                                        stroke-width="1.7"
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round">
                                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                                        <path d="M14 2v6h6" />
                                                        <path d="M8 13h8M8 17h5" />
                                                    </svg>

                                                    <?= e((string) ($file['nama_berkas'] ?? 'Berkas')) ?>
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                <?php endif; ?>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="mt-4 text-sm text-slate-400">
                        Belum ada portofolio terverifikasi.
                    </p>
                <?php endif; ?>
            </section>

            <!-- Sertifikat -->
            <section class="p-6 mt-6 bg-white border shadow-sm rounded-xl border-slate-200">
                <div class="flex items-center justify-between">
                    <h2 class="font-semibold text-gray-900">
                        Sertifikat
                    </h2>

                    <span class="text-xs text-slate-400">
                        <?= count($certificates) ?> sertifikat terverifikasi
                    </span>
                </div>

                <?php if ($certificates): ?>
                    <div class="mt-5 divide-y divide-slate-100">
                        <?php foreach ($certificates as $certificate): ?>
                            <article class="py-4 first:pt-0 last:pb-0">
                                <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                                    <div class="min-w-0">
                                        <h3 class="font-semibold text-gray-900">
                                            <?= e((string) ($certificate['nama'] ?? '-')) ?>
                                        </h3>

                                        <p class="mt-1 text-sm text-slate-600">
                                            <?= e((string) ($certificate['penerbit'] ?? '-')) ?>
                                        </p>

                                        <p class="mt-1 text-xs text-slate-400">

                                            <?= e((string) ($certificate['jenis'] ?? '-')) ?>

                                            <span class="mx-1">|</span>

                                            Diterbitkan
                                            <?= e($formatDate($certificate['tanggal_terbit'] ?? null)) ?>

                                        </p>

                                        <?php if (!empty($certificate['nomor_sertifikat'])): ?>

                                            <p class="mt-2 text-xs text-slate-500">
                                                Nomor:
                                                <?= e((string) $certificate['nomor_sertifikat']) ?>
                                            </p>

                                        <?php endif; ?>

                                        <?php if (!empty($certificate['deskripsi'])): ?>

                                            <p class="mt-2 text-sm text-slate-600">
                                                <?= e((string) $certificate['deskripsi']) ?>
                                            </p>

                                        <?php endif; ?>
                                    </div>
                                    <span class="w-fit shrink-0 rounded-full bg-emerald-50 px-2.5 py-1 text-[11px] font-medium text-emerald-700">
                                        Terverifikasi
                                    </span>
                                </div>

                                <!-- Tautan Sertifikat -->
                                <?php if (!empty($certificate['tautan'])): ?>

                                    <a
                                        href="<?= e((string) $certificate['tautan']) ?>"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="mt-3 inline-flex items-center gap-1.5 text-sm font-medium text-blue-600 transition hover:text-blue-700">

                                        Lihat tautan sertifikat

                                        <svg
                                            class="w-4 h-4"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="1.8"
                                            stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path d="M7 17L17 7" />
                                            <path d="M7 7h10v10" />
                                        </svg>
                                    </a>
                                <?php endif; ?>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>

                    <p class="mt-4 text-sm text-slate-400">
                        Belum ada sertifikat terverifikasi.
                    </p>
                <?php endif; ?>
            </section>
        </div>
    </main>
</body>

</html>