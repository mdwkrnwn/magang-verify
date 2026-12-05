<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

final class FormasiDokumen
{
    private const DEFAULTS = [
        ['nama_dokumen' => 'Pakta Integritas', 'wajib' => true, 'jenis_dokumen' => 'pakta_integritas'],
        ['nama_dokumen' => 'Daftar Riwayat Hidup', 'wajib' => true, 'jenis_dokumen' => 'daftar_riwayat_hidup'],
        ['nama_dokumen' => 'KHS / Cetak Siakad', 'wajib' => true, 'jenis_dokumen' => 'khs'],
        ['nama_dokumen' => 'KTP', 'wajib' => true, 'jenis_dokumen' => 'ktp'],
        ['nama_dokumen' => 'KTM', 'wajib' => true, 'jenis_dokumen' => 'ktm'],
        ['nama_dokumen' => 'Surat Izin Orang Tua', 'wajib' => true, 'jenis_dokumen' => 'surat_izin_orang_tua'],
        ['nama_dokumen' => 'Kartu BPJS / Asuransi lainnya', 'wajib' => false, 'jenis_dokumen' => 'bpjs_asuransi'],
        ['nama_dokumen' => 'SKTM / KIP Kuliah', 'wajib' => false, 'jenis_dokumen' => 'sktm_kip'],
        ['nama_dokumen' => 'Proposal Magang', 'wajib' => false, 'jenis_dokumen' => 'proposal_magang'],
        ['nama_dokumen' => 'Sertifikat Kompetensi', 'wajib' => false, 'jenis_dokumen' => 'sertifikat_kompetensi'],
    ];

    public function getForFormasi(int $formasiId): array
    {
        global $pdo;
        $stmt = $pdo->prepare(
            'SELECT id, formasi_id, nama_dokumen, wajib, urutan
             FROM formasi_magang_dokumen
             WHERE formasi_id = :formasi_id
             ORDER BY urutan, id'
        );
        $stmt->execute(['formasi_id' => $formasiId]);

        return array_map(
            fn(array $row): array => $this->formatRequirement($row),
            $stmt->fetchAll(PDO::FETCH_ASSOC)
        );
    }

    public function getForFormasiOrDefaults(int $formasiId): array
    {
        $requirements = $this->getForFormasi($formasiId);
        if ($requirements) {
            return $requirements;
        }

        return array_map(
            fn(array $row): array => $this->formatRequirement($row, true),
            self::DEFAULTS
        );
    }

    public function formValuesForFormasi(int $formasiId): array
    {
        $requirements = $this->getForFormasi($formasiId);
        if (!$requirements) {
            global $pdo;
            $applications = $pdo->prepare(
                'SELECT EXISTS(
                    SELECT 1 FROM pendaftaran_magang WHERE formasi_id = :formasi_id
                 )'
            );
            $applications->execute(['formasi_id' => $formasiId]);
            if ($this->toBoolean($applications->fetchColumn())) {
                $requirements = array_map(
                    fn(array $row): array => $this->formatRequirement($row, true),
                    self::DEFAULTS
                );
            }
        }

        return $this->formValuesFromRequirements($requirements);
    }

    public static function defaultFormValues(): array
    {
        return self::formValuesFromRequirements(self::DEFAULTS);
    }

    public function validateInput(array $input): void
    {
        $this->normalizeInput($input);
    }

    public function ensureDefaults(int $formasiId): array
    {
        global $pdo;
        if (!$pdo->inTransaction()) {
            throw new LogicException('Persyaratan formasi harus disimpan dalam transaksi.');
        }

        $requirements = $this->getForFormasi($formasiId);
        if ($requirements) {
            return $requirements;
        }

        $insert = $pdo->prepare(
            'INSERT INTO formasi_magang_dokumen
                (formasi_id, nama_dokumen, wajib, urutan)
             VALUES (:formasi_id, :nama_dokumen, :wajib, :urutan)'
        );
        foreach (self::DEFAULTS as $index => $requirement) {
            $this->insertRequirement($insert, $formasiId, $requirement, $index);
        }

        return $this->getForFormasi($formasiId);
    }

    public function synchronize(int $formasiId, array $input): void
    {
        global $pdo;
        if (!$pdo->inTransaction()) {
            throw new LogicException('Persyaratan formasi harus disimpan dalam transaksi.');
        }

        $wanted = $this->normalizeInput($input);
        $existing = $pdo->prepare(
            'SELECT id, formasi_id, nama_dokumen, wajib, urutan
             FROM formasi_magang_dokumen
             WHERE formasi_id = :formasi_id
             ORDER BY urutan, id
             FOR UPDATE'
        );
        $existing->execute(['formasi_id' => $formasiId]);
        $current = $existing->fetchAll(PDO::FETCH_ASSOC);

        $applicationCount = $pdo->prepare(
            'SELECT COUNT(*) FROM pendaftaran_magang WHERE formasi_id = :formasi_id'
        );
        $applicationCount->execute(['formasi_id' => $formasiId]);
        if ((int) $applicationCount->fetchColumn() > 0) {
            $currentValues = $current
                ? array_map(
                    fn(array $row): array => [
                        'nama_dokumen' => (string) $row['nama_dokumen'],
                        'wajib' => $this->toBoolean($row['wajib']),
                    ],
                    $current
                )
                : array_map(
                    static fn(array $row): array => [
                        'nama_dokumen' => $row['nama_dokumen'],
                        'wajib' => $row['wajib'],
                    ],
                    self::DEFAULTS
                );

            $currentKeys = array_map(fn(array $row): string => $this->requirementKey($row), $currentValues);
            $wantedKeys = array_map(fn(array $row): string => $this->requirementKey($row), $wanted);
            sort($currentKeys);
            sort($wantedKeys);
            if ($currentKeys !== $wantedKeys) {
                throw new DomainException(
                    'Persyaratan tidak dapat diubah setelah formasi memiliki pengajuan.'
                );
            }
            return;
        }

        $usage = $pdo->prepare(
            'SELECT formasi_dokumen_id, COUNT(*) AS jumlah
             FROM dokumen_pendaftaran_magang
             WHERE formasi_dokumen_id IN (
                 SELECT id FROM formasi_magang_dokumen WHERE formasi_id = :formasi_id
             )
             GROUP BY formasi_dokumen_id'
        );
        $usage->execute(['formasi_id' => $formasiId]);
        $usedIds = [];
        foreach ($usage->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $usedIds[(int) $row['formasi_dokumen_id']] = (int) $row['jumlah'];
        }

        $wantedByKey = [];
        foreach ($wanted as $index => $requirement) {
            $wantedByKey[$this->requirementKey($requirement)] = $index;
        }

        $retained = [];
        foreach ($current as $row) {
            $requirement = [
                'nama_dokumen' => (string) $row['nama_dokumen'],
                'wajib' => $this->toBoolean($row['wajib']),
            ];
            $key = $this->requirementKey($requirement);
            $id = (int) $row['id'];
            if (isset($wantedByKey[$key])) {
                $index = $wantedByKey[$key];
                $retained[$index] = $id;
                continue;
            }
            if (($usedIds[$id] ?? 0) > 0) {
                throw new DomainException(
                    'Persyaratan yang sudah memiliki unggahan tidak dapat dihapus atau diubah.'
                );
            }
        }

        $delete = $pdo->prepare(
            'DELETE FROM formasi_magang_dokumen
             WHERE id = :id AND formasi_id = :formasi_id'
        );
        foreach ($current as $row) {
            $id = (int) $row['id'];
            if (!in_array($id, $retained, true)) {
                if (($usedIds[$id] ?? 0) > 0) {
                    continue;
                }
                $delete->execute(['id' => $id, 'formasi_id' => $formasiId]);
            }
        }

        $update = $pdo->prepare(
            'UPDATE formasi_magang_dokumen
             SET urutan = :urutan, updated_at = CURRENT_TIMESTAMP
             WHERE id = :id AND formasi_id = :formasi_id'
        );
        $insert = $pdo->prepare(
            'INSERT INTO formasi_magang_dokumen
                (formasi_id, nama_dokumen, wajib, urutan)
             VALUES (:formasi_id, :nama_dokumen, :wajib, :urutan)'
        );
        foreach ($wanted as $index => $requirement) {
            if (isset($retained[$index])) {
                $update->execute([
                    'urutan' => $index,
                    'id' => $retained[$index],
                    'formasi_id' => $formasiId,
                ]);
                continue;
            }
            $this->insertRequirement($insert, $formasiId, $requirement, $index);
        }
    }

    public static function kindForName(string $name): string
    {
        foreach (self::DEFAULTS as $requirement) {
            if (mb_strtolower($requirement['nama_dokumen']) === mb_strtolower(trim($name))) {
                return $requirement['jenis_dokumen'];
            }
        }
        return 'sertifikat_kompetensi';
    }

    private function normalizeInput(array $input): array
    {
        $wanted = [];
        $seen = [];
        foreach (['dokumen_wajib' => true, 'dokumen_opsional' => false] as $field => $required) {
            $value = $input[$field] ?? '';
            if (!is_string($value)) {
                throw new InvalidArgumentException('Daftar persyaratan dokumen tidak valid.');
            }
            foreach (preg_split('/\r\n|\r|\n/', $value) ?: [] as $line) {
                $name = trim($line);
                if ($name === '') {
                    continue;
                }
                if (preg_match('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', $name)) {
                    throw new InvalidArgumentException('Nama dokumen mengandung karakter yang tidak valid.');
                }
                if (mb_strlen($name) > 150) {
                    throw new InvalidArgumentException('Nama dokumen maksimal 150 karakter.');
                }
                $key = mb_strtolower($name);
                if (isset($seen[$key])) {
                    throw new InvalidArgumentException('Nama persyaratan dokumen tidak boleh duplikat.');
                }
                $seen[$key] = true;
                $wanted[] = ['nama_dokumen' => $name, 'wajib' => $required];
            }
        }

        return $wanted;
    }

    private function insertRequirement(PDOStatement $statement, int $formasiId, array $requirement, int $order): void
    {
        $statement->bindValue(':formasi_id', $formasiId, PDO::PARAM_INT);
        $statement->bindValue(':nama_dokumen', $requirement['nama_dokumen'], PDO::PARAM_STR);
        $statement->bindValue(':wajib', $requirement['wajib'], PDO::PARAM_BOOL);
        $statement->bindValue(':urutan', $order, PDO::PARAM_INT);
        $statement->execute();
    }

    private function formatRequirement(array $row, bool $isDefault = false): array
    {
        $name = (string) $row['nama_dokumen'];
        $kind = isset($row['jenis_dokumen'])
            ? (string) $row['jenis_dokumen']
            : self::kindForName($name);
        $id = $row['id'] ?? null;
        $key = $isDefault ? 'legacy_' . $kind : (string) $id;

        return [
            'id' => $id !== null ? (int) $id : null,
            'formasi_id' => isset($row['formasi_id']) ? (int) $row['formasi_id'] : null,
            'nama_dokumen' => $name,
            'wajib' => isset($row['wajib']) ? $this->toBoolean($row['wajib']) : false,
            'urutan' => (int) ($row['urutan'] ?? 0),
            'jenis_dokumen' => $kind,
            'key' => $key,
            'field' => 'dokumen_' . $key,
        ];
    }

    private function toBoolean(mixed $value): bool
    {
        return in_array($value, [true, 1, '1', 't', 'true'], true);
    }

    private function requirementKey(array $requirement): string
    {
        return $requirement['nama_dokumen']
            . '|'
            . (int) $requirement['wajib'];
    }

    private static function formValuesFromRequirements(array $requirements): array
    {
        $required = [];
        $optional = [];
        foreach ($requirements as $requirement) {
            if ($requirement['wajib']) {
                $required[] = $requirement['nama_dokumen'];
            } else {
                $optional[] = $requirement['nama_dokumen'];
            }
        }

        return [
            'dokumen_wajib' => implode(PHP_EOL, $required),
            'dokumen_opsional' => implode(PHP_EOL, $optional),
        ];
    }
}
