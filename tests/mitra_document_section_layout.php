<?php

declare(strict_types=1);

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function url(string $path = ''): string
{
    return $path;
}

function csrfToken(): string
{
    return 'test-token';
}

function renderMitraFormationForm(string $mode, array $values): string
{
    $error = null;
    ob_start();
    include __DIR__ . '/../pages/dashboard/mitra/formasi/form.php';
    return (string) ob_get_clean();
}

function assertMitraDocumentLayout(bool $condition, string $case): void
{
    if (!$condition) {
        throw new RuntimeException('Mitra document layout failed: ' . $case);
    }
}

$_SESSION = [
    'mitra' => ['id' => 1],
    'user' => ['id' => 1, 'role' => 'mitra'],
];

$baseValues = [
    'id' => 7,
    'judul' => 'Test Formasi',
    'deskripsi' => 'Deskripsi formasi.',
    'bidang' => '',
    'jumlah_kuota' => 1,
    'persyaratan' => '',
    'lokasi_magang' => '',
    'sistem_kerja' => 'onsite',
    'tanggal_mulai' => '2027-01-01',
    'tanggal_selesai' => '2027-02-01',
    'tahun_akademik' => '2026/2027',
    'status' => 'draft',
    'dokumen_wajib' => "KTP\nSurat rekomendasi",
    'dokumen_opsional' => 'Portofolio',
];

foreach (['create', 'edit'] as $mode) {
    $html = renderMitraFormationForm($mode, $baseValues);

    assertMitraDocumentLayout(
        str_contains($html, 'class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm"'),
        $mode . ' keeps the single main form card'
    );
    assertMitraDocumentLayout(
        str_contains($html, 'class="border-t border-slate-100 px-5 py-5 sm:px-7 sm:py-7"')
            && !str_contains($html, 'class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6"'),
        $mode . ' renders documents as a flat section'
    );
    assertMitraDocumentLayout(
        str_contains($html, 'grid grid-cols-1 gap-5 lg:grid-cols-2'),
        $mode . ' stacks document inputs on mobile and uses two columns on desktop'
    );
    assertMitraDocumentLayout(
        str_contains($html, '>KTP</span>')
            && str_contains($html, '>Surat rekomendasi</span>')
            && str_contains($html, '>Portofolio</span>'),
        $mode . ' renders required and optional document chips'
    );
}

fwrite(STDOUT, "Mitra create/edit document section layout checks passed.\n");
