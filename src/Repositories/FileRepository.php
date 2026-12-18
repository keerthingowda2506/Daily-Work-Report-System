<?php

namespace App\Repositories;

use App\Config\Database;
use PDO;

class FileRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    // Get attachment details for one report.
    // File contents are not loaded in this listing.
    public function getFilesByReportId(int $reportId): array
    {
        $sql = "SELECT id, work_report_id, original_filename,
                       mime_type, file_size, created_at
                FROM work_report_files
                WHERE work_report_id = :report_id
                ORDER BY id ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['report_id' => $reportId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Retrieve one attachment, including its stored file data.
    public function getFileById(int $fileId): ?array
    {
        $sql = "SELECT id, work_report_id, original_filename,
                       mime_type, file_size, file_data
                FROM work_report_files
                WHERE id = :file_id
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['file_id' => $fileId]);

        $file = $stmt->fetch(PDO::FETCH_ASSOC);

        return $file ?: null;
    }
}
