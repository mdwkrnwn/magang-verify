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

$fotoPath = trim((string) ($profile['foto_path'] ?? ''));

$fotoUrl = null;

if (
    preg_match(
        '#^uploads/profil/([a-f0-9]{32}\.(?:jpg|png|webp))$#i',
        $fotoPath,
        $matches
    )
) {
    $fotoUrl = url('/mahasiswa/profil/foto/' . rawurlencode($matches[1]));
}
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

                        <!-- Foto Profil Mahasiswa -->
                        <div class="w-20 h-20 overflow-hidden bg-blue-100 rounded-full shrink-0">

                            <?php if ($fotoUrl !== null): ?>

                                <img
                                    src="<?= e($fotoUrl) ?>"
                                    alt="Foto profil <?= e($name) ?>"
                                    class="object-cover w-full h-full"
                                    loading="lazy">

                            <?php else: ?>

                                <div class="flex items-center justify-center w-full h-full text-3xl font-bold text-blue-700">
                                    <?= e($initial) ?>
                                </div>

                            <?php endif; ?>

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

                <!-- Informasi Kontak dan Media Sosial -->
                <div class="p-6">

                    <div>
                        <h2 class="font-semibold text-gray-900">
                            Kontak
                        </h2>

                        <p class="mt-1 text-sm text-slate-400">
                            Informasi kontak dan media sosial mahasiswa
                        </p>
                    </div>

                    <div class="grid grid-cols-1 mt-6 gap-x-8 gap-y-6 sm:grid-cols-2">

                        <!-- Email -->
                        <div class="flex items-start gap-3">

                            <div class="flex items-center justify-center text-blue-600 h-11 w-11 shrink-0 rounded-xl bg-blue-50">
                                <svg
                                    class="w-5 h-5"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <rect x="3" y="5" width="18" height="14" rx="2" />
                                    <path d="m3 7 9 6 9-6" />
                                </svg>
                            </div>

                            <div class="min-w-0">
                                <p class="text-sm text-slate-400">
                                    Email
                                </p>

                                <p class="mt-1 text-sm font-medium break-all text-slate-800">
                                    <?= e((string) ($profile['email'] ?? 'Belum tersedia')) ?>
                                </p>
                            </div>

                        </div>

                        <!-- Nomor Telepon -->
                        <div class="flex items-start gap-3">

                            <div class="flex items-center justify-center h-11 w-11 shrink-0 rounded-xl bg-emerald-50 text-emerald-600">
                                <svg
                                    class="w-5 h-5"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.12.96.36 1.9.72 2.8a2 2 0 0 1-.45 2.11L8.1 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.9.36 1.84.6 2.8.72A2 2 0 0 1 22 16.92z" />
                                </svg>
                            </div>

                            <div class="min-w-0">
                                <p class="text-sm text-slate-400">
                                    Nomor Telepon
                                </p>

                                <p class="mt-1 text-sm font-medium text-slate-800">
                                    <?= e((string) ($profile['no_telepon'] ?? 'Belum diatur')) ?>
                                </p>
                            </div>

                        </div>

                        <!-- GitHub -->
                        <div class="flex items-start gap-3">

                            <div class="flex items-center justify-center h-11 w-11 shrink-0 rounded-xl bg-slate-100 text-slate-700">
                                <svg
                                    class="w-5 h-5"
                                    viewBox="0 0 24 24"
                                    fill="currentColor">
                                    <path d="M12 .9a11.1 11.1 0 0 0-3.51 21.63c.55.1.76-.24.76-.53v-2.05c-3.1.68-3.76-1.32-3.76-1.32-.5-1.3-1.23-1.65-1.23-1.65-1.01-.69.08-.68.08-.68 1.12.08 1.71 1.15 1.71 1.15 1 .1.76 2.02 3.37 1.52.1-.72.39-1.21.71-1.49-2.48-.28-5.09-1.24-5.09-5.52 0-1.22.44-2.22 1.15-3-.12-.28-.5-1.42.11-2.96 0 0 .94-.3 3.05 1.14a10.6 10.6 0 0 1 5.55 0c2.11-1.44 3.05-1.14 3.05-1.14.61 1.54.23 2.68.11 2.96.72.78 1.15 1.78 1.15 3 0 4.29-2.62 5.24-5.11 5.52.4.35.76 1.02.76 2.06V22c0 .29.2.63.77.52A11.1 11.1 0 0 0 12 .9z" />
                                </svg>
                            </div>

                            <div class="min-w-0">
                                <p class="text-sm text-slate-400">
                                    GitHub
                                </p>

                                <?php if (!empty($profile['github_url'])): ?>

                                    <a
                                        href="<?= e((string) $profile['github_url']) ?>"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex items-center gap-1 mt-1 text-sm font-medium text-blue-600 hover:text-blue-700">
                                        Lihat GitHub

                                        <svg
                                            class="w-4 h-4"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="1.8"
                                            stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path d="M7 17 17 7" />
                                            <path d="M7 7h10v10" />
                                        </svg>
                                    </a>

                                <?php else: ?>

                                    <p class="mt-1 text-sm font-medium text-slate-800">
                                        Belum tersedia
                                    </p>

                                <?php endif; ?>
                            </div>

                        </div>

                        <!-- LinkedIn -->
                        <div class="flex items-start gap-3">

                            <div class="flex items-center justify-center text-blue-700 h-11 w-11 shrink-0 rounded-xl bg-blue-50">
                                <svg
                                    class="w-5 h-5"
                                    viewBox="0 0 24 24"
                                    fill="currentColor">
                                    <path d="M20.45 2H3.55A1.55 1.55 0 0 0 2 3.55v16.9A1.55 1.55 0 0 0 3.55 22h16.9A1.55 1.55 0 0 0 22 20.45V3.55A1.55 1.55 0 0 0 20.45 2ZM8 18H5V9h3v9ZM6.5 7.75A1.75 1.75 0 1 1 6.5 4.25a1.75 1.75 0 0 1 0 3.5ZM19 18h-3v-4.4c0-1.05-.02-2.4-1.47-2.4-1.47 0-1.7 1.15-1.7 2.32V18h-3V9h2.88v1.23h.04c.4-.7 1.38-1.45 2.84-1.45 3.04 0 3.61 2 3.61 4.6V18Z" />
                                </svg>
                            </div>

                            <div class="min-w-0">
                                <p class="text-sm text-slate-400">
                                    LinkedIn
                                </p>

                                <?php if (!empty($profile['linkedin_url'])): ?>

                                    <a
                                        href="<?= e((string) $profile['linkedin_url']) ?>"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex items-center gap-1 mt-1 text-sm font-medium text-blue-600 hover:text-blue-700">
                                        Lihat LinkedIn

                                        <svg
                                            class="w-4 h-4"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="1.8"
                                            stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path d="M7 17 17 7" />
                                            <path d="M7 7h10v10" />
                                        </svg>
                                    </a>

                                <?php else: ?>

                                    <p class="mt-1 text-sm font-medium text-slate-800">
                                        Belum tersedia
                                    </p>

                                <?php endif; ?>
                            </div>

                        </div>

                        <!-- Portofolio Pribadi -->
                        <div class="flex items-start gap-3">

                            <div class="flex items-center justify-center text-purple-600 h-11 w-11 shrink-0 rounded-xl bg-purple-50">
                                <svg
                                    class="w-5 h-5"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10" />
                                    <path d="M2 12h20" />
                                    <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z" />
                                </svg>
                            </div>

                            <div class="min-w-0">
                                <p class="text-sm text-slate-400">
                                    Portofolio Pribadi
                                </p>

                                <?php if (!empty($profile['portfolio_url'])): ?>

                                    <a
                                        href="<?= e((string) $profile['portfolio_url']) ?>"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex items-center gap-1 mt-1 text-sm font-medium text-blue-600 hover:text-blue-700">
                                        Lihat Portofolio

                                        <svg
                                            class="w-4 h-4"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="1.8"
                                            stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path d="M7 17 17 7" />
                                            <path d="M7 7h10v10" />
                                        </svg>
                                    </a>

                                <?php else: ?>

                                    <p class="mt-1 text-sm font-medium text-slate-800">
                                        Belum tersedia
                                    </p>

                                <?php endif; ?>
                            </div>

                        </div>

                        <!-- Alamat -->
                        <div class="flex items-start gap-3">

                            <div class="flex items-center justify-center text-orange-600 h-11 w-11 shrink-0 rounded-xl bg-orange-50">
                                <svg
                                    class="w-5 h-5"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z" />
                                    <circle cx="12" cy="10" r="2.5" />
                                </svg>
                            </div>

                            <div class="min-w-0">
                                <p class="text-sm text-slate-400">
                                    Alamat
                                </p>

                                <p class="mt-1 text-sm font-medium text-slate-800">
                                    <?= e((string) ($profile['alamat'] ?? 'Belum diatur')) ?>
                                </p>
                            </div>

                        </div>

                    </div>

                    <!-- Tentang Saya -->
                    <div class="pt-5 mt-6 border-t border-slate-100">

                        <p class="text-sm font-medium text-slate-500">
                            Tentang Saya
                        </p>

                        <p class="mt-2 text-sm leading-relaxed whitespace-pre-line text-slate-600">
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

            <!-- Portofolio Proyek -->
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