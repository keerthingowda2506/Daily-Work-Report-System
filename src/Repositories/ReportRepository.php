<?php

namespace App\Repositories;

use App\Config\Database;
use PDO;

class ReportRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function getAllReports(array $filters = []): array
    {
        $sql = "SELECT
                    wr.id,
                    wr.user_id,
                    wr.work_date,
                    wr.description,
                    wr.created_at,
                    u.display_name,
                    u.username,
                    (
                        SELECT COUNT(*)
                        FROM work_report_files f
                        WHERE f.work_report_id = wr.id
                    ) AS attachment_count,
                    (
                        SELECT GROUP_CONCAT(f.original_filename SEPARATOR ', ')
                        FROM work_report_files f
                        WHERE f.work_report_id = wr.id
                    ) AS attachment_names
                FROM work_reports wr
                INNER JOIN users u ON u.id = wr.user_id
                WHERE 1=1";

        $params = [];

        if (!empty($filters['employee'])) {
            $sql .= " AND (
                u.display_name LIKE :employee
                OR u.username LIKE :employee_username
            )";

            $search = '%' . trim($filters['employee']) . '%';

            $params['employee'] = $search;
            $params['employee_username'] = $search;
        }

        if (!empty($filters['from_date'])) {
            $sql .= " AND wr.work_date >= :from_date";
            $params['from_date'] = $filters['from_date'];
        }

        if (!empty($filters['to_date'])) {
            $sql .= " AND wr.work_date <= :to_date";
            $params['to_date'] = $filters['to_date'];
        }

        $sql .= " ORDER BY wr.work_date DESC, wr.id DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getTotalReports(): int
    {
        $stmt = $this->db->query(
            "SELECT COUNT(*) FROM work_reports"
        );

        return (int) $stmt->fetchColumn();
    }

    public function getTotalEmployees(): int
    {
        $stmt = $this->db->query(
            "SELECT COUNT(*) FROM users
             WHERE role = 'employee' AND status = 'approved'"
        );

        return (int) $stmt->fetchColumn();
    }

    public function getTodayReports(): int
    {
        $stmt = $this->db->query(
            "SELECT COUNT(*) FROM work_reports
             WHERE work_date = CURDATE()"
        );

        return (int) $stmt->fetchColumn();
    }

    public function getReportById(int $id): ?array
    {
        $sql = "SELECT
                    wr.id,
                    wr.user_id,
                    wr.work_date,
                    wr.description,
                    wr.created_at,
                    u.display_name,
                    u.username,
                    u.email
                FROM work_reports wr
                INNER JOIN users u ON u.id = wr.user_id
                WHERE wr.id = :id
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);

        $report = $stmt->fetch(PDO::FETCH_ASSOC);

        return $report ?: null;
    }
}
