<?php

namespace App\Controllers;

use App\Services\ReportService;
use App\Repositories\FileRepository;

class AdminController
{
    private ReportService $reportService;
    private FileRepository $fileRepository;

    public function __construct()
    {
        $this->reportService = new ReportService();
        $this->fileRepository = new FileRepository();
    }

    private function requireAdmin(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (
            empty($_SESSION['user_id']) ||
            ($_SESSION['role'] ?? '') !== 'admin'
        ) {
            http_response_code(403);
            exit('Access denied. Administrator permission required.');
        }
    }

    public function reports(): void
    {
        $this->requireAdmin();

        $filters = [
            'employee' => trim($_GET['employee'] ?? ''),
            'from_date' => trim($_GET['from_date'] ?? ''),
            'to_date' => trim($_GET['to_date'] ?? '')
        ];

        foreach (['from_date', 'to_date'] as $field) {
            if ($filters[$field] !== '') {
                $date = \DateTime::createFromFormat('!Y-m-d', $filters[$field]);

                if (!$date || $date->format('Y-m-d') !== $filters[$field]) {
                    http_response_code(400);
                    exit('Invalid date filter.');
                }
            }
        }

        if (
            $filters['from_date'] !== '' &&
            $filters['to_date'] !== '' &&
            $filters['from_date'] > $filters['to_date']
        ) {
            http_response_code(400);
            exit('Start date cannot be after end date.');
        }

        $reports = $this->reportService->getAllReports($filters);
        $totalReports = $this->reportService->getTotalReports();
        $totalEmployees = $this->reportService->getTotalEmployees();
        $todayReports = $this->reportService->getTodayReports();

        require __DIR__ . '/../views/auth/home/reports/files/admin/dashboard.php';
    }

    public function reportDetails(int $id): void
    {
        $this->requireAdmin();

        if ($id <= 0) {
            http_response_code(400);
            exit('Invalid report ID.');
        }

        $report = $this->reportService->getReportById($id);

        if (!$report) {
            http_response_code(404);
            exit('Report not found.');
        }

        // Retrieve attachments belonging to this report.
        $files = $this->fileRepository->getFilesByReportId($id);

        require __DIR__ . '/../views/auth/home/reports/files/admin/report-details.php';
    }
}
