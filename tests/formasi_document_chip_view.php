<?php

declare(strict_types=1);

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$documentFormValues = [
    'dokumen_wajib' => "KTP\nSurat rekomendasi",
    'dokumen_opsional' => 'Portofolio',
];

ob_start();
require __DIR__ . '/../components/dashboard/shared/FormasiDokumenInputs.php';
$html = ob_get_clean();

$checks = [
    'required and optional form field names' => str_contains($html, 'name="dokumen_wajib"')
        && str_contains($html, 'name="dokumen_opsional"'),
    'saved requirement chips render after reload' => str_contains($html, '>KTP</span>')
        && str_contains($html, '>Surat rekomendasi</span>')
        && str_contains($html, '>Portofolio</span>'),
    'remove and add buttons do not submit the form' => substr_count($html, 'type="button"') === 5,
    'required and optional labels are clear' => str_contains($html, 'Mahasiswa harus mengunggah setiap dokumen')
        && str_contains($html, 'Mahasiswa boleh melewati dokumen'),
    'shared component keeps its default card layout' => str_contains(
        $html,
        'class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6"'
    ),
    'inputs expose informative placeholders and limits' => str_contains($html, 'maxlength="150"')
        && str_contains($html, 'Contoh: Surat rekomendasi')
        && str_contains($html, 'Contoh: Portofolio'),
];

foreach ($checks as $case => $passed) {
    if (!$passed) {
        throw new RuntimeException('Document chip view check failed: ' . $case);
    }
}

fwrite(STDOUT, "Document chip form render checks passed.\n");
