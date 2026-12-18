<?php

namespace App\Services;

use App\Repositories\ReportRepository;

class ReportService
{
    private ReportRepository $reportRepository;

    public function __construct()
    {
        $this->reportRepository = new ReportRepository();
    }

    /**
     * Get all reports with optional search filters.
     */
    public function getAllReports(array $filters = []): array
    {
        return $this->reportRepository->getAllReports($filters);
    }

    /**
     * Get total number of reports.
     */
    public function getTotalReports(): int
    {
        return $this->reportRepository->getTotalReports();
    }

    /**
     * Get total number of employees.
     */
    public function getTotalEmployees(): int
    {
        return $this->reportRepository->getTotalEmployees();
    }

    /**
     * Get today's reports count.
     */
    public function getTodayReports(): int
    {
        return $this->reportRepository->getTodayReports();
    }

    /**
     * Get one report using its ID.
     */
    public function getReportById(int $id): ?array
    {
        return $this->reportRepository->getReportById($id);
    }
}
