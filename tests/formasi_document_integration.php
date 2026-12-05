<?php

declare(strict_types=1);

if (strtolower(trim(getenv('APP_ENV') ?: 'local')) === 'production') {
    throw new RuntimeException('This integration test cannot run against production.');
}

require_once __DIR__ . '/../models/KoordinatorLowongan.php';
require_once __DIR__ . '/../models/FormasiMitra.php';

function assertFormasiDocument(bool $condition, string $case): void
{
    if (!$condition) {
        throw new RuntimeException('Formasi document integration failed: ' . $case);
    }
}

function makeFormationData(int $mitraId, string $title): array
{
    return [
        'mitra_id' => (string) $mitraId,
        'judul' => $title,
        'deskripsi' => 'Temporary document integration test.',
        'bidang' => 'QA',
        'jumlah_kuota' => '1',
        'persyaratan' => '',
        'lokasi_magang' => '',
        'sistem_kerja' => 'onsite',
        'tanggal_mulai' => '2027-01-01',
        'tanggal_selesai' => '2027-02-01',
        'tahun_akademik' => '2026/2027',
        'status' => 'draft',
        'dokumen_wajib' => '',
        'dokumen_opsional' => '',
    ];
}

global $pdo;
$coordinatorQuery = $pdo->query(
    "SELECT id FROM users
     WHERE is_active = TRUE AND role IN ('koordinator_magang', 'tendik')
     ORDER BY id LIMIT 1"
);
$coordinatorId = (int) $coordinatorQuery->fetchColumn();
$partnerQuery = $pdo->query(
    'SELECT id FROM mitra WHERE is_active = TRUE ORDER BY id LIMIT 1'
);
$partnerId = (int) $partnerQuery->fetchColumn();
$studentQuery = $pdo->query('SELECT id FROM profil_mahasiswa ORDER BY id LIMIT 1');
$studentId = (int) $studentQuery->fetchColumn();
assertFormasiDocument($coordinatorId > 0 && $partnerId > 0 && $studentId > 0, 'local integration fixtures must exist');

$token = bin2hex(random_bytes(6));
$prefix = 'TASK-DOC-INTEGRATION-' . $token;
$createdFormations = [];
$createdApplications = [];
$createdDocuments = [];
$triggerName = 'task_doc_fail_' . $token;
$triggerFunction = 'task_doc_fail_fn_' . $token;
$triggerCreated = false;
$triggerFunctionCreated = false;
$formasiDokumen = new FormasiDokumen();
$koordinator = new KoordinatorLowongan();
$mitra = new FormasiMitra();

try {
    $noDocuments = makeFormationData($partnerId, $prefix . '-empty');
    $emptyId = $koordinator->create($noDocuments, $coordinatorId);
    $createdFormations[] = $emptyId;
    assertFormasiDocument($formasiDokumen->getForFormasi($emptyId) === [], 'coordinator can create a formation without requirements');
    assertFormasiDocument($formasiDokumen->formValuesForFormasi($emptyId) === [
        'dokumen_wajib' => '',
        'dokumen_opsional' => '',
    ], 'an empty requirement set reloads as empty');
    echo "PASS: coordinator create with no documents\n";

    $requiredOnly = makeFormationData($partnerId, $prefix . '-required');
    $requiredOnly['dokumen_wajib'] = "KTP\nKHS\nSurat rekomendasi";
    $requiredId = $koordinator->create($requiredOnly, $coordinatorId);
    $createdFormations[] = $requiredId;
    $requiredRows = $formasiDokumen->getForFormasi($requiredId);
    assertFormasiDocument(
        count($requiredRows) === 3
            && count(array_filter($requiredRows, static fn(array $row): bool => $row['wajib'])) === 3,
        'required documents persist as required'
    );
    echo "PASS: coordinator create with multiple required documents\n";

    $mixed = makeFormationData($partnerId, $prefix . '-mixed');
    $mixed['dokumen_wajib'] = "KTP\nSurat rekomendasi";
    $mixed['dokumen_opsional'] = "Portofolio\nSertifikat";
    $mixedId = $koordinator->create($mixed, $coordinatorId);
    $createdFormations[] = $mixedId;
    $beforeEdit = $formasiDokumen->getForFormasi($mixedId);
    $originalIds = array_column($beforeEdit, 'id', 'nama_dokumen');
    assertFormasiDocument(
        count($beforeEdit) === 4
            && count(array_filter($beforeEdit, static fn(array $row): bool => !$row['wajib'])) === 2,
        'required and optional documents persist together'
    );

    $edit = $mixed;
    $edit['judul'] .= '-edited';
    $edit['dokumen_wajib'] = "Surat rekomendasi\nKTP\nDokumen baru";
    $edit['dokumen_opsional'] = 'Sertifikat';
    assertFormasiDocument($koordinator->update($mixedId, $edit), 'coordinator can edit a formation');
    $afterEdit = $formasiDokumen->getForFormasi($mixedId);
    $editedNames = array_column($afterEdit, 'nama_dokumen');
    $editedFormValues = $formasiDokumen->formValuesForFormasi($mixedId);
    assertFormasiDocument(
        $editedNames === ['Surat rekomendasi', 'KTP', 'Dokumen baru', 'Sertifikat']
            && array_column($afterEdit, 'id', 'nama_dokumen')['KTP'] === $originalIds['KTP']
            && preg_split('/\r\n|\r|\n/', $editedFormValues['dokumen_wajib']) === [
                'Surat rekomendasi',
                'KTP',
                'Dokumen baru',
            ],
        'coordinator edit preserves order, retained IDs, and reload values'
    );
    echo "PASS: coordinator edit, order, and reload\n";

    $mitraData = makeFormationData($partnerId, $prefix . '-mitra');
    $mitraData['dokumen_wajib'] = 'Surat mitra';
    $mitraData['dokumen_opsional'] = 'Berkas tambahan';
    $mitraId = $mitra->create($partnerId, $mitraData);
    $createdFormations[] = $mitraId;
    assertFormasiDocument(count($formasiDokumen->getForFormasi($mitraId)) === 2, 'mitra requirements persist');
    $mitraEdit = $mitraData;
    $mitraEdit['dokumen_wajib'] = 'Surat mitra terbaru';
    $mitraEdit['dokumen_opsional'] = '';
    assertFormasiDocument($mitra->update($partnerId, $mitraId, $mitraEdit), 'mitra can edit its own formation');
    assertFormasiDocument(
        $formasiDokumen->formValuesForFormasi($mitraId)['dokumen_wajib'] === 'Surat mitra terbaru',
        'mitra edit values reload from PostgreSQL'
    );
    echo "PASS: mitra create, edit, and reload\n";

    $usedRequirement = $afterEdit[0];
    $applicationInsert = $pdo->prepare(
        'INSERT INTO pendaftaran_magang (mahasiswa_id, formasi_id)
         VALUES (:student_id, :formasi_id)
         RETURNING id'
    );
    $applicationInsert->execute([
        'student_id' => $studentId,
        'formasi_id' => $mixedId,
    ]);
    $applicationId = (int) $applicationInsert->fetchColumn();
    $createdApplications[] = $applicationId;
    $documentInsert = $pdo->prepare(
        'INSERT INTO dokumen_pendaftaran_magang
            (pendaftaran_id, formasi_dokumen_id, jenis_dokumen, nama_asli,
             path_file, mime_type, ukuran_bytes)
         VALUES (:application_id, :requirement_id, :kind, :name, :path, :mime, :size)
         RETURNING id'
    );
    $documentInsert->execute([
        'application_id' => $applicationId,
        'requirement_id' => $usedRequirement['id'],
        'kind' => 'sertifikat_kompetensi',
        'name' => 'integration.pdf',
        'path' => 'storage/pendaftaran/integration-test.pdf',
        'mime' => 'application/pdf',
        'size' => 1,
    ]);
    $createdDocuments[] = (int) $documentInsert->fetchColumn();

    $removeUsed = $edit;
    $removeUsed['dokumen_wajib'] = "KTP\nDokumen baru";
    try {
        $koordinator->update($mixedId, $removeUsed);
        throw new RuntimeException('A used requirement was unexpectedly removed.');
    } catch (DomainException) {
        $reloaded = $formasiDokumen->getForFormasi($mixedId);
        assertFormasiDocument(
            in_array($usedRequirement['id'], array_column($reloaded, 'id'), true),
            'a requirement referenced by an upload retains its ID'
        );
    }
    echo "PASS: used requirement IDs and uploads remain linked\n";

    $legacy = $formasiDokumen->getForFormasiOrDefaults($emptyId);
    assertFormasiDocument(
        count($legacy) === 10
            && FormasiDokumen::kindForName('Pakta Integritas') === 'pakta_integritas',
        'legacy document defaults and database kinds remain available'
    );

    $rollback = makeFormationData($partnerId, $prefix . '-rollback');
    $failureName = 'TASK-DOC-FAIL-' . $token;
    $pdo->exec(
        'CREATE FUNCTION public."' . $triggerFunction . '"()
         RETURNS trigger
         LANGUAGE plpgsql
         AS $test$
         BEGIN
             IF NEW.nama_dokumen = \'' . $failureName . '\' THEN
                 RAISE EXCEPTION \'simulated requirement persistence failure\'
                     USING ERRCODE = \'23514\';
             END IF;
             RETURN NEW;
         END;
         $test$'
    );
    $triggerFunctionCreated = true;
    $pdo->exec(
        'CREATE TRIGGER "' . $triggerName . '"
         BEFORE INSERT ON public.formasi_magang_dokumen
         FOR EACH ROW EXECUTE FUNCTION public."' . $triggerFunction . '"()'
    );
    $triggerCreated = true;
    $rollback['dokumen_wajib'] = $failureName;
    try {
        $koordinator->create($rollback, $coordinatorId);
        throw new RuntimeException('The simulated PostgreSQL requirement insert failure was expected.');
    } catch (PDOException $e) {
        assertFormasiDocument(
            ($e->errorInfo[0] ?? '') === '23514',
            'the document database failure includes a SQLSTATE'
        );
    }
    $rollbackCheck = $pdo->prepare('SELECT COUNT(*) FROM formasi_magang WHERE judul = :judul');
    $rollbackCheck->execute(['judul' => $rollback['judul']]);
    assertFormasiDocument(
        (int) $rollbackCheck->fetchColumn() === 0,
        'formation insert is rolled back when requirement persistence fails'
    );
    echo "PASS: PostgreSQL failure rolls back the formation transaction\n";
} finally {
    if ($triggerCreated) {
        $pdo->exec('DROP TRIGGER IF EXISTS "' . $triggerName . '" ON public.formasi_magang_dokumen');
    }
    if ($triggerFunctionCreated) {
        $pdo->exec('DROP FUNCTION IF EXISTS public."' . $triggerFunction . '"()');
    }
    foreach ($createdDocuments as $documentId) {
        $delete = $pdo->prepare('DELETE FROM dokumen_pendaftaran_magang WHERE id = :id');
        $delete->execute(['id' => $documentId]);
    }
    foreach ($createdApplications as $applicationId) {
        $delete = $pdo->prepare('DELETE FROM pendaftaran_magang WHERE id = :id');
        $delete->execute(['id' => $applicationId]);
    }
    foreach ($createdFormations as $formationId) {
        $delete = $pdo->prepare(
            'DELETE FROM formasi_magang
             WHERE id = :id AND judul LIKE :title_prefix'
        );
        $delete->execute([
            'id' => $formationId,
            'title_prefix' => $prefix . '%',
        ]);
    }
}

fwrite(STDOUT, "Formasi document PostgreSQL integration checks passed.\n");
