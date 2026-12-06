<?php

declare(strict_types=1);

/**
 * Seeder formasi magang dan persyaratan dokumen VerifyMagang.
 *
 * Jalankan dari root project:
 * php database/seeders/formasi/SeedFormasiMagang.php
 *
 * Perilaku:
 * - Menggunakan seluruh mitra aktif.
 * - Memastikan setiap mitra memiliki minimal 2 formasi (bukan menambah 2 setiap run).
 * - Setiap formasi mendapat persyaratan dokumen di formasi_magang_dokumen.
 * - Aman dijalankan ulang: tidak menghapus atau mengubah formasi yang sudah ada.
 */

require_once __DIR__ . '/../../../config/database.php';

global $pdo;

if (!$pdo instanceof PDO) {
    throw new RuntimeException('Koneksi database tidak tersedia. Periksa config/database.php.');
}

$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

/**
 * Menghasilkan dua jenis lowongan berdasarkan bidang usaha mitra.
 * Jika bidang usaha tidak dikenali, gunakan lowongan IT umum.
 */
function getVacancyTemplates(?string $businessField): array
{
    $field = function_exists('mb_strtolower')
        ? mb_strtolower(trim((string) $businessField), 'UTF-8')
        : strtolower(trim((string) $businessField));

    if (preg_match('/teknologi|software|digital|informatika|telekomunikasi|it\b|sistem informasi/', $field)) {
        return [
            [
                'judul' => 'Internship Software Developer',
                'bidang' => 'Pengembangan Perangkat Lunak',
                'deskripsi' => 'Mendukung pengembangan aplikasi internal maupun produk perusahaan, mulai dari analisis kebutuhan, implementasi fitur, pengujian, hingga dokumentasi.',
                'persyaratan' => 'Mahasiswa aktif; memahami dasar pemrograman; mengenal Git; mampu bekerja dalam tim; bersedia mengikuti arahan mentor.',
                'sistem_kerja' => 'hybrid',
                'docs' => [
                    ['CV / Daftar Riwayat Hidup', true],
                    ['Kartu Tanda Mahasiswa (KTM)', true],
                    ['Kartu Hasil Studi (KHS)', true],
                    ['Portofolio proyek pemrograman', false],
                    ['Sertifikat kompetensi terkait', false],
                ],
            ],
            [
                'judul' => 'Internship IT Support & Network',
                'bidang' => 'Infrastruktur dan Dukungan TI',
                'deskripsi' => 'Membantu pemeliharaan perangkat komputer, jaringan, instalasi perangkat lunak, pencatatan kendala, dan dukungan teknis kepada pengguna.',
                'persyaratan' => 'Mahasiswa aktif; memahami dasar komputer dan jaringan; komunikatif; teliti; mampu melakukan troubleshooting dasar.',
                'sistem_kerja' => 'onsite',
                'docs' => [
                    ['CV / Daftar Riwayat Hidup', true],
                    ['Kartu Tanda Mahasiswa (KTM)', true],
                    ['Kartu Hasil Studi (KHS)', true],
                    ['Sertifikat jaringan atau IT Support', false],
                ],
            ],
        ];
    }

    if (preg_match('/bank|keuangan|finansial|asuransi|koperasi/', $field)) {
        return [
            [
                'judul' => 'Internship Administrasi dan Operasional',
                'bidang' => 'Administrasi dan Operasional',
                'deskripsi' => 'Mendukung pengelolaan dokumen, input data, pengarsipan, serta penyusunan laporan operasional.',
                'persyaratan' => 'Mahasiswa aktif; teliti dalam pengolahan data; mampu menggunakan aplikasi perkantoran; menjaga kerahasiaan informasi.',
                'sistem_kerja' => 'onsite',
                'docs' => [
                    ['CV / Daftar Riwayat Hidup', true],
                    ['Kartu Tanda Mahasiswa (KTM)', true],
                    ['Kartu Hasil Studi (KHS)', true],
                    ['Pakta Integritas', true],
                    ['Surat Izin Orang Tua', false],
                ],
            ],
            [
                'judul' => 'Internship Data & Reporting',
                'bidang' => 'Pengolahan Data dan Pelaporan',
                'deskripsi' => 'Membantu rekapitulasi data, validasi dokumen, pengolahan spreadsheet, dan penyusunan laporan berkala.',
                'persyaratan' => 'Mahasiswa aktif; memahami spreadsheet; memiliki kemampuan analitis dasar; teliti dan bertanggung jawab.',
                'sistem_kerja' => 'hybrid',
                'docs' => [
                    ['CV / Daftar Riwayat Hidup', true],
                    ['Kartu Tanda Mahasiswa (KTM)', true],
                    ['Kartu Hasil Studi (KHS)', true],
                    ['Portofolio pengolahan data', false],
                ],
            ],
        ];
    }

    if (preg_match('/pendidikan|sekolah|universitas|kampus|pelatihan/', $field)) {
        return [
            [
                'judul' => 'Internship Pengelolaan Sistem Informasi',
                'bidang' => 'Teknologi Pendidikan',
                'deskripsi' => 'Mendukung pengelolaan data akademik, pembaruan konten sistem informasi, dokumentasi, dan dukungan teknis.',
                'persyaratan' => 'Mahasiswa aktif; memahami dasar pengelolaan data dan aplikasi web; komunikatif dan teliti.',
                'sistem_kerja' => 'onsite',
                'docs' => [
                    ['CV / Daftar Riwayat Hidup', true],
                    ['Kartu Tanda Mahasiswa (KTM)', true],
                    ['Kartu Hasil Studi (KHS)', true],
                    ['Portofolio proyek', false],
                ],
            ],
            [
                'judul' => 'Internship Administrasi Data',
                'bidang' => 'Administrasi Pendidikan',
                'deskripsi' => 'Membantu entri, pemeriksaan, dan rekapitulasi data serta pengarsipan dokumen administrasi.',
                'persyaratan' => 'Mahasiswa aktif; mampu menggunakan aplikasi perkantoran; teliti; dapat bekerja secara kolaboratif.',
                'sistem_kerja' => 'onsite',
                'docs' => [
                    ['CV / Daftar Riwayat Hidup', true],
                    ['Kartu Tanda Mahasiswa (KTM)', true],
                    ['Kartu Hasil Studi (KHS)', true],
                    ['Pakta Integritas', true],
                ],
            ],
        ];
    }

    if (preg_match('/manufaktur|industri|produksi|pabrik|logistik|distribusi/', $field)) {
        return [
            [
                'judul' => 'Internship Administrasi Produksi',
                'bidang' => 'Operasional dan Produksi',
                'deskripsi' => 'Membantu pencatatan proses produksi, rekapitulasi hasil, pengelolaan dokumen, dan pelaporan operasional.',
                'persyaratan' => 'Mahasiswa aktif; teliti; mampu mengolah data; bersedia mengikuti prosedur keselamatan dan operasional perusahaan.',
                'sistem_kerja' => 'onsite',
                'docs' => [
                    ['CV / Daftar Riwayat Hidup', true],
                    ['Kartu Tanda Mahasiswa (KTM)', true],
                    ['Kartu Hasil Studi (KHS)', true],
                    ['Surat Izin Orang Tua', false],
                ],
            ],
            [
                'judul' => 'Internship Data Quality & Inventory',
                'bidang' => 'Quality Control dan Inventaris',
                'deskripsi' => 'Mendukung pemeriksaan kelengkapan data inventaris, dokumentasi kualitas, dan rekapitulasi laporan.',
                'persyaratan' => 'Mahasiswa aktif; memahami spreadsheet; teliti; memiliki kemampuan komunikasi dan dokumentasi yang baik.',
                'sistem_kerja' => 'onsite',
                'docs' => [
                    ['CV / Daftar Riwayat Hidup', true],
                    ['Kartu Tanda Mahasiswa (KTM)', true],
                    ['Kartu Hasil Studi (KHS)', true],
                    ['Sertifikat K3 atau kompetensi terkait', false],
                ],
            ],
        ];
    }

    return [
        [
            'judul' => 'Internship Administrasi dan Pengelolaan Data',
            'bidang' => 'Administrasi dan Data',
            'deskripsi' => 'Membantu kegiatan administrasi, pengolahan data, pengarsipan dokumen, dan penyusunan laporan sesuai kebutuhan unit kerja.',
            'persyaratan' => 'Mahasiswa aktif; mampu menggunakan aplikasi perkantoran; teliti; komunikatif; mampu bekerja dalam tim.',
            'sistem_kerja' => 'onsite',
            'docs' => [
                ['CV / Daftar Riwayat Hidup', true],
                ['Kartu Tanda Mahasiswa (KTM)', true],
                ['Kartu Hasil Studi (KHS)', true],
                ['Pakta Integritas', false],
            ],
        ],
        [
            'judul' => 'Internship Digital Support',
            'bidang' => 'Dukungan Digital dan Operasional',
            'deskripsi' => 'Mendukung kegiatan operasional dan digitalisasi proses kerja, termasuk dokumentasi, pengelolaan informasi, dan pelaporan.',
            'persyaratan' => 'Mahasiswa aktif; memiliki kemampuan dasar teknologi informasi; adaptif; teliti; bersedia belajar hal baru.',
            'sistem_kerja' => 'hybrid',
            'docs' => [
                ['CV / Daftar Riwayat Hidup', true],
                ['Kartu Tanda Mahasiswa (KTM)', true],
                ['Kartu Hasil Studi (KHS)', true],
                ['Portofolio atau sertifikat pendukung', false],
            ],
        ],
    ];
}

$targetPerMitra = 2;
$tanggalMulai = '2027-01-15';
$tanggalSelesai = '2027-06-30';
$tahunAkademik = '2026/2027';
$kuotaDefault = 2;

$selectMitra = $pdo->query("
    SELECT id, nama_perusahaan, bidang_usaha, kota, alamat, user_id
    FROM mitra
    WHERE is_active = TRUE
    ORDER BY id
");
$mitras = $selectMitra->fetchAll(PDO::FETCH_ASSOC);

if (!$mitras) {
    throw new RuntimeException('Tidak ada Mitra aktif. Seeder dihentikan.');
}

$countFormasi = $pdo->prepare("
    SELECT COUNT(*)
    FROM formasi_magang
    WHERE mitra_id = :mitra_id
");

$insertFormasi = $pdo->prepare("
    INSERT INTO formasi_magang (
        mitra_id, judul, deskripsi, bidang, jumlah_kuota,
        jumlah_diterima, persyaratan, lokasi_magang, sistem_kerja,
        tanggal_mulai, tanggal_selesai, tahun_akademik, status, dibuat_oleh
    ) VALUES (
        :mitra_id, :judul, :deskripsi, :bidang, :jumlah_kuota,
        0, :persyaratan, :lokasi_magang, :sistem_kerja,
        :tanggal_mulai, :tanggal_selesai, :tahun_akademik, 'dibuka', :dibuat_oleh
    )
    RETURNING id
");

$insertDokumen = $pdo->prepare("
    INSERT INTO formasi_magang_dokumen (
        formasi_id, nama_dokumen, wajib, urutan
    ) VALUES (
        :formasi_id, :nama_dokumen, :wajib, :urutan
    )
");

$totalFormasiBaru = 0;
$totalDokumenBaru = 0;
$mitraDiproses = 0;
$mitraDilewati = 0;

$pdo->beginTransaction();

try {
    foreach ($mitras as $mitra) {
        $mitraId = (int) $mitra['id'];

        $countFormasi->execute([':mitra_id' => $mitraId]);
        $existingCount = (int) $countFormasi->fetchColumn();

        if ($existingCount >= $targetPerMitra) {
            $mitraDiproses++;
            continue;
        }

        $templates = getVacancyTemplates($mitra['bidang_usaha'] ?? null);
        $needed = $targetPerMitra - $existingCount;

        for ($i = 0; $i < $needed; $i++) {
            $template = $templates[$i % count($templates)];
            $location = trim((string) ($mitra['kota'] ?? ''));
            if ($location === '') {
                $location = trim((string) ($mitra['alamat'] ?? ''));
            }
            if ($location === '') {
                $location = 'Lokasi kantor Mitra';
            }

            $insertFormasi->execute([
                ':mitra_id' => $mitraId,
                ':judul' => $template['judul'],
                ':deskripsi' => $template['deskripsi'],
                ':bidang' => $template['bidang'],
                ':jumlah_kuota' => $kuotaDefault,
                ':persyaratan' => $template['persyaratan'],
                ':lokasi_magang' => $location,
                ':sistem_kerja' => $template['sistem_kerja'],
                ':tanggal_mulai' => $tanggalMulai,
                ':tanggal_selesai' => $tanggalSelesai,
                ':tahun_akademik' => $tahunAkademik,
                // Kolom dibuat_oleh boleh NULL; user_id Mitra dipakai jika tersedia.
                ':dibuat_oleh' => $mitra['user_id'] !== null ? (int) $mitra['user_id'] : null,
            ]);

            $formasiId = (int) $insertFormasi->fetchColumn();
            $totalFormasiBaru++;

            foreach ($template['docs'] as $index => [$namaDokumen, $wajib]) {
                $insertDokumen->execute([
                    ':formasi_id' => $formasiId,
                    ':nama_dokumen' => $namaDokumen,
                    ':wajib' => $wajib ? 'true' : 'false',
                    ':urutan' => $index + 1,
                ]);
                $totalDokumenBaru++;
            }
        }

        $mitraDiproses++;
    }

    $pdo->commit();
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    throw $e;
}

echo "Seeder formasi magang selesai.\n";
echo "Mitra aktif ditemukan : " . count($mitras) . "\n";
echo "Mitra diproses        : {$mitraDiproses}\n";
echo "Formasi baru          : {$totalFormasiBaru}\n";
echo "Dokumen persyaratan   : {$totalDokumenBaru}\n";
echo "Target per Mitra      : minimal {$targetPerMitra} formasi\n";
echo "Periode               : {$tanggalMulai} s.d. {$tanggalSelesai}\n";
echo "Tahun akademik        : {$tahunAkademik}\n";
