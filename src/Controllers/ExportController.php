<?php

namespace App\Controllers;

use App\Services\ExportService;

class ExportController
{
    private ExportService $exportService;

    public function __construct()
    {
        $this->exportService = new ExportService();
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

    private function getFilters(): array
    {
        $filters = [
            'employee' => trim($_GET['employee'] ?? ''),
            'from_date' => trim($_GET['from_date'] ?? ''),
            'to_date' => trim($_GET['to_date'] ?? '')
        ];

        foreach (['from_date', 'to_date'] as $field) {
            if ($filters[$field] !== '') {
                $date = \DateTime::createFromFormat(
                    '!Y-m-d',
                    $filters[$field]
                );

                if (
                    !$date ||
                    $date->format('Y-m-d') !== $filters[$field]
                ) {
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

        return $filters;
    }

    // Export reports as CSV
    public function csv(): void
    {
        $this->requireAdmin();

        $filters = $this->getFilters();

        $this->exportService->exportCsv($filters);
    }

    // Export reports as Excel
    public function excel(): void
    {
        $this->requireAdmin();

        $filters = $this->getFilters();

        $this->exportService->exportExcel($filters);
    }
}
