<?php

declare(strict_types=1);

require_once __DIR__ . '/../../../config/app.php';
require_once __DIR__ . '/../../../function/Helpers.php';
require_once __DIR__ . '/../../../middleware/AuthMiddleware.php';
require_once __DIR__ . '/../../../models/DashboardDosen.php';
require_once __DIR__ . '/../../../models/Logbook.php';
require_once __DIR__ . '/../../../models/PenilaianMagang.php';

class DosenMonitoringController
{
    public function index($params = []): void
    {
        AuthMiddleware::handle('dosen');
        $userId = (int) ($_SESSION['user']['id'] ?? 0);
        $error = null;
        $model = new DashboardDosen();
        $monitoringData = [];
        $pendingLogbooks = [];
        $statistics = $model->getPlacementStatistics([]);

        try {
            $placements = $model->getBimbingan($userId);
            $statistics = $model->getPlacementStatistics($placements);
            $pendingLogbooks = (new Logbook())->getReviewQueue($userId, 'dosen');
            $assessmentByPlacement = [];
            foreach ((new PenilaianMagang())->getAssignments($userId, 'dosen', $userId) as $assignment) {
                $assessmentByPlacement[(int) $assignment['penempatan_id']] = $assignment;
            }

            $monitoringData = array_map(static function (array $placement) use ($assessmentByPlacement): array {
                $start = new DateTimeImmutable((string) $placement['tanggal_mulai']);
                $end = new DateTimeImmutable((string) $placement['tanggal_selesai']);
                $today = new DateTimeImmutable('today');
                $totalDays = max(1, (int) $start->diff($end)->days + 1);
                $elapsedDays = 0;
                if ($today >= $start) {
                    $lastProgressDay = $today > $end ? $end : $today;
                    $elapsedDays = min($totalDays, (int) $start->diff($lastProgressDay)->days + 1);
                }
                $status = (string) $placement['status_penempatan'];
                $progressMagang = in_array($status, ['menunggu_penilaian', 'selesai'], true)
                    ? 100
                    : (int) round(($elapsedDays / $totalDays) * 100);
                $logbookDaysTotal = (int) $placement['logbook_hari_total'];
                $logbookDaysFilled = (int) $placement['logbook_hari_terisi'];
                $logbookProgress = $logbookDaysTotal > 0
                    ? min(100, (int) round(($logbookDaysFilled / $logbookDaysTotal) * 100))
                    : 0;
                $assessment = $assessmentByPlacement[(int) $placement['penempatan_id']] ?? null;
                $assessmentStatus = (string) ($assessment['status_penilaian'] ?? '');
                $name = (string) ($placement['mahasiswa_nama'] ?? 'Mahasiswa');
                $nameParts = preg_split('/\s+/', trim($name)) ?: [];

                return [
                    'id' => (int) $placement['penempatan_id'],
                    'nama' => $name,
                    'nim' => (string) ($placement['nim'] ?? ''),
                    'mitra' => (string) ($placement['nama_perusahaan'] ?? ''),
                    'periode' => $start->format('d M Y') . ' – ' . $end->format('d M Y'),
                    'status' => $status,
                    'status_label' => (string) $placement['status_label'],
                    'initial' => strtoupper(substr(implode('', array_map(static fn(string $part): string => $part[0] ?? '', array_slice($nameParts, 0, 2))), 0, 2)),
                    'progress_magang' => $progressMagang,
                    'logbook_hari_terisi' => $logbookDaysFilled,
                    'logbook_hari_total' => $logbookDaysTotal,
                    'logbook_progress' => $logbookProgress,
                    'assessment_available' => $assessment !== null
                        && ($assessmentStatus === '' || in_array($assessmentStatus, ['draft', 'perlu_revisi'], true)),
                ];
            }, $placements);
        } catch (PDOException $e) {
            error_log('Gagal memuat query monitoring Dosen: ' . $e->getMessage());
            http_response_code(500);
            $monitoringData = [];
            $pendingLogbooks = [];
            $statistics = $model->getPlacementStatistics([]);
            $error = 'Data monitoring gagal dimuat karena terjadi gangguan saat membaca database.';
        } catch (Throwable $e) {
            error_log('Gagal memuat monitoring Dosen: ' . $e->getMessage());
            http_response_code(500);
            $monitoringData = [];
            $pendingLogbooks = [];
            $statistics = $model->getPlacementStatistics([]);
            $error = 'Data monitoring belum dapat dimuat. Silakan coba muat ulang halaman.';
        }

        $active = 'monitoring';
        require __DIR__ . '/../../../pages/dashboard/dosen/monitoring/index.php';
    }

    public function detail(array $params = []): void
    {
        AuthMiddleware::handle('dosen');
        $userId = (int) ($_SESSION['user']['id'] ?? 0);
        $placementId = filter_var($params['id'] ?? null, FILTER_VALIDATE_INT);
        if (!$placementId || $placementId < 1) {
            http_response_code(404);
            require __DIR__ . '/../../../pages/errors/404.php';
            return;
        }

        try {
            $model = new DashboardDosen();
            $placement = $model->getPlacementForLecturer($userId, $placementId);
            if (!$placement) {
                http_response_code(404);
                require __DIR__ . '/../../../pages/errors/404.php';
                return;
            }

            $logbookModel = new Logbook();
            $weeks = $logbookModel->getWeeks($placementId);
            $logbookSummary = [
                'minggu_total' => count($weeks),
                'hari_terisi' => 0,
                'hari_total' => 0,
                'menunggu_dosen' => 0,
                'disetujui' => 0,
                'ttd_mahasiswa' => 0,
                'ttd_mitra' => 0,
                'ttd_dosen' => 0,
            ];
            foreach ($weeks as $week) {
                $logbookSummary['hari_terisi'] += (int) $week['hari_terisi'];
                $logbookSummary['hari_total'] += (int) $week['total_hari'];
                if ($week['status'] === 'menunggu_dosen') {
                    $logbookSummary['menunggu_dosen']++;
                }
                if ($week['status'] === 'disetujui') {
                    $logbookSummary['disetujui']++;
                }
                foreach (['mahasiswa', 'mitra', 'dosen'] as $stage) {
                    if (filter_var($week['ttd_' . $stage] ?? false, FILTER_VALIDATE_BOOLEAN)) {
                        $logbookSummary['ttd_' . $stage]++;
                    }
                }
            }

            $verificationSummary = $model->getVerificationSummaryForLecturer($userId, $placementId);
            $assessmentAssignments = (new PenilaianMagang())->getAssignments($userId, 'dosen', $userId);
            $assessment = null;
            foreach ($assessmentAssignments as $assignment) {
                if ((int) $assignment['penempatan_id'] === $placementId) {
                    $assessment = $assignment;
                    break;
                }
            }
        } catch (Throwable $e) {
            error_log('Gagal memuat detail monitoring Dosen: ' . $e->getMessage());
            http_response_code(500);
            exit('Detail monitoring belum dapat dimuat karena terjadi gangguan saat mengambil data.');
        }

        $active = 'monitoring';
        require __DIR__ . '/../../../pages/dashboard/dosen/monitoring/detail.php';
    }
}
