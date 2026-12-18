<?php

namespace App\Services;

use App\Repositories\ReportRepository;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ExportService
{
    private ReportRepository $reportRepository;

    public function __construct()
    {
        $this->reportRepository = new ReportRepository();
    }

    public function exportCsv(array $filters = []): void
    {
        $reports = $this->reportRepository->getAllReports($filters);

        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="daily_work_reports.csv"');
        header('Cache-Control: no-store, no-cache, must-revalidate');

        $output = fopen('php://output', 'w');
        fwrite($output, "\xEF\xBB\xBF");

        fputcsv($output, [
            'Report ID',
            'Employee Name',
            'Username',
            'Work Date',
            'Description',
            'Attachment Count',
            'Attachment Names',
            'Submitted On'
        ]);

        foreach ($reports as $report) {
            fputcsv($output, [
                $report['id'],
                $report['display_name'],
                $report['username'],
                $report['work_date'],
                $report['description'],
                $report['attachment_count'],
                $report['attachment_names'] ?? '',
                $report['created_at']
            ]);
        }

        fclose($output);
        exit;
    }

    public function exportExcel(array $filters = []): void
    {
        $reports = $this->reportRepository->getAllReports($filters);

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setTitle('Work Reports');

        $headers = [
            'Report ID',
            'Employee Name',
            'Username',
            'Work Date',
            'Description',
            'Attachment Count',
            'Attachment Names',
            'Submitted On'
        ];

        $sheet->fromArray($headers, null, 'A1');

        $rowNumber = 2;

        foreach ($reports as $report) {
            $sheet->fromArray([
                $report['id'],
                $report['display_name'],
                $report['username'],
                $report['work_date'],
                $report['description'],
                $report['attachment_count'],
                $report['attachment_names'] ?? '',
                $report['created_at']
            ], null, 'A' . $rowNumber);

            $rowNumber++;
        }

        foreach (range('A', 'H') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        $sheet->getStyle('A1:H1')->getFont()->setBold(true);

        $writer = new Xlsx($spreadsheet);

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="daily_work_reports.xlsx"');
        header('Cache-Control: private, no-store');

        $writer->save('php://output');

        $spreadsheet->disconnectWorksheets();
        exit;
    }
}
