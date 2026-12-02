<?php

declare(strict_types=1);

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function icon(string $name, string $classes = ''): string
{
    return '';
}

function expectView(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException('Dynamic document view check failed: ' . $message);
    }
}

$errors = [];
$requirements = [
    [
        'key' => '501',
        'field' => 'dokumen_501',
        'nama_dokumen' => 'Surat Rekomendasi',
        'wajib' => true,
    ],
    [
        'key' => '502',
        'field' => 'dokumen_502',
        'nama_dokumen' => 'Portofolio',
        'wajib' => false,
    ],
];

ob_start();
require __DIR__ . '/../components/dashboard/mahasiswa/lamar/Dokumen.php';
$applicationHtml = ob_get_clean();

expectView(str_contains($applicationHtml, 'Surat Rekomendasi'), 'the selected formasi requirement is shown');
expectView(str_contains($applicationHtml, 'Portofolio'), 'the optional requirement is shown');
preg_match('/<input\b[^>]*id="dokumen_501"[^>]*>/s', $applicationHtml, $requiredInput);
preg_match('/<input\b[^>]*id="dokumen_502"[^>]*>/s', $applicationHtml, $optionalInput);
expectView(isset($requiredInput[0]) && str_contains($requiredInput[0], 'required'), 'a required document is mandatory');
expectView(isset($optionalInput[0]) && !str_contains($optionalInput[0], 'required'), 'an optional document can be skipped');

$pengajuanDetail = [
    'persyaratan_dokumen' => [
        [
            'nama_dokumen' => 'Surat Rekomendasi',
            'wajib' => true,
            'nama_file' => null,
            'diunggah' => false,
        ],
        [
            'nama_dokumen' => 'Portofolio',
            'wajib' => false,
            'nama_file' => 'portofolio.pdf',
            'diunggah' => true,
        ],
    ],
];

ob_start();
require __DIR__ . '/../components/dashboard/mahasiswa/pengajuan/detail/Dokumen.php';
$detailHtml = ob_get_clean();

expectView(str_contains($detailHtml, 'Surat Rekomendasi'), 'detail shows all requirement names');
expectView(str_contains($detailHtml, 'Belum diunggah'), 'detail shows missing required uploads');
expectView(str_contains($detailHtml, 'Diunggah: portofolio.pdf'), 'detail shows uploaded filenames');

fwrite(STDOUT, "Dynamic document form and detail view checks passed.\n");
