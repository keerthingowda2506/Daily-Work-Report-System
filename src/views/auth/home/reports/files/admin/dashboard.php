<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$reports = $reports ?? [];
$totalReports = $totalReports ?? count($reports);
$exportFilters = array_filter([
    'employee' => $_GET['employee'] ?? '',
    'from_date' => $_GET['from_date'] ?? '',
    'to_date' => $_GET['to_date'] ?? ''
], static fn($value) => $value !== '');

$exportQuery = http_build_query($exportFilters);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Reports | Daily Work Report</title>
    <link rel="stylesheet" href="/daily-work-report/public/assets/css/style.css">
</head>
<body class="admin-reports-page">

<div class="admin-layout">

    <aside class="sidebar admin-sidebar">
        <h2 class="admin-brand">DailyReport</h2>
        <p class="sidebar-label">ADMIN PANEL</p>

        <nav>
            <a href="/daily-work-report/public/dashboard">Dashboard</a>
            <a href="/daily-work-report/public/admin/reports" class="active">All Reports</a>
            <a href="/daily-work-report/public/admin/users">User Management</a>
            <a href="/daily-work-report/public/admin/exports">Export Reports</a>
        </nav>

        <a href="/daily-work-report/public/logout" class="logout-link">Logout</a>
    </aside>

    <main class="admin-main">

        <header class="admin-topbar">
            <div>
                <p class="breadcrumb">Admin / Reports</p>
                <h1>Employee Reports</h1>
                <p>Monitor and manage daily employee work reports.</p>
            </div>

            <div class="admin-profile">
                <span class="profile-avatar">A</span>
                <span>Administrator</span>
            </div>
        </header>

        <section class="admin-stats">

            <article class="admin-stat-card">
                <span class="stat-icon">📋</span>
                <p>Total Reports</p>
                <h2><?= $totalReports ?></h2>
            </article>

            <article class="admin-stat-card">
                <span class="stat-icon">👥</span>
                <p>Employees</p>
                <h2><?= htmlspecialchars((string)($totalEmployees ?? 0)) ?></h2>
            </article>

            <article class="admin-stat-card">
                <span class="stat-icon">📅</span>
                <p>Today's Reports</p>
                <h2><?= htmlspecialchars((string)($todayReports ?? 0)) ?></h2>
            </article>

        </section>

        <section class="reports-panel">

            <div class="reports-heading">
                <div>
                    <h2>All Work Reports</h2>
                    <p>Search, filter and review submitted reports.</p>
                </div>

                
<?php
$exportFilters = array_filter([
    'employee' => $_GET['employee'] ?? '',
    'from_date' => $_GET['from_date'] ?? '',
    'to_date' => $_GET['to_date'] ?? ''
], static fn($value) => $value !== '');

$exportQuery = http_build_query($exportFilters);
?>

<div class="export-actions">
    <a href="/daily-work-report/public/admin/export/csv?<?= htmlspecialchars($exportQuery, ENT_QUOTES, 'UTF-8') ?>" class="export-btn">
        Export CSV
    </a>

    <a href="/daily-work-report/public/admin/export/excel?<?= htmlspecialchars($exportQuery, ENT_QUOTES, 'UTF-8') ?>" class="export-btn">
        Export Excel
    </a>
</div>

            </div>

            <form method="GET" action="/daily-work-report/public/admin/reports" class="report-filters">

                <input
                    type="text"
                    name="employee"
                    placeholder="Search employee name..."
                    value="<?= htmlspecialchars($_GET['employee'] ?? '') ?>"
                >

                <input
                    type="date"
                    name="from_date"
                    value="<?= htmlspecialchars($_GET['from_date'] ?? '') ?>"
                >

                <input
                    type="date"
                    name="to_date"
                    value="<?= htmlspecialchars($_GET['to_date'] ?? '') ?>"
                >

                <button type="submit" class="filter-btn">Search</button>

                <a href="/daily-work-report/public/admin/reports" class="reset-btn">
                    Reset
                </a>

            </form>

            <div class="table-container admin-table-container">

                <table class="admin-reports-table">
                    <thead>
                        <tr>
                            <th>Report ID</th>
                            <th>Employee</th>
                            <th>Work Date</th>
                            <th>Description</th>
                            <th>Attachments</th>
                            <th>Submitted On</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (!empty($reports)): ?>

                        <?php foreach ($reports as $report): ?>
                            <tr>
                                <td>#<?= htmlspecialchars((string)$report['id']) ?></td>

                                <td>
                                    <strong>
                                        <?= htmlspecialchars($report['display_name']) ?>
                                    </strong>
                                </td>

                                <td><?= htmlspecialchars($report['work_date']) ?></td>

                                <td>
                                    <?= htmlspecialchars(
                                        mb_strimwidth($report['description'], 0, 65, '...')
                                    ) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars((string)($report['attachment_count'] ?? 0)) ?>
                                    files
                                </td>

                                <td><?= htmlspecialchars($report['created_at']) ?></td>

                                <td>
                                    <a class="view-report-btn"
                                       href="/daily-work-report/public/admin/reports/<?= urlencode((string)$report['id']) ?>">
                                        View Details
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="7" class="empty-reports">
                                <span>📂</span>
                                <strong>No reports found</strong>
                                <p>Employee work reports will appear here.</p>
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>
                </table>

            </div>

        </section>

        <footer class="admin-footer">
            Daily Work Report System &copy; <?= date('Y') ?>
        </footer>

    </main>

</div>

</body>
</html>
