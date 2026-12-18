<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($report) || !is_array($report)) {
    http_response_code(404);
    exit('Report not found.');
}

$escape = static function ($value): string {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
};
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report Details | Daily Work Report</title>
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
                <p class="breadcrumb">Admin / Reports / Details</p>
                <h1>Report Details</h1>
                <p>Review the employee's submitted work report.</p>
            </div>

            <div class="admin-profile">
                <span class="profile-avatar">A</span>
                <span>Administrator</span>
            </div>
        </header>

        <section class="reports-panel report-details-panel">

            <div class="reports-heading">
                <div>
                    <h2>Report #<?= $escape($report['id']) ?></h2>
                    <p>Complete information about this submission.</p>
                </div>

                <a href="/daily-work-report/public/admin/reports" class="reset-btn">
                    Back to Reports
                </a>
            </div>

            <div class="report-detail-grid">

                <div class="detail-item">
                    <span>Employee Name</span>
                    <strong><?= $escape($report['display_name']) ?></strong>
                </div>

                <div class="detail-item">
                    <span>Username</span>
                    <strong><?= $escape($report['username']) ?></strong>
                </div>

                <div class="detail-item">
                    <span>Email Address</span>
                    <strong><?= $escape($report['email']) ?></strong>
                </div>

                <div class="detail-item">
                    <span>Work Date</span>
                    <strong><?= $escape($report['work_date']) ?></strong>
                </div>

                <div class="detail-item">
                    <span>Submitted On</span>
                    <strong><?= $escape($report['created_at']) ?></strong>
                </div>

            </div>

            <div class="report-description">
                <h3>Work Description</h3>
                <p><?= nl2br($escape($report['description'])) ?></p>
            </div>

            <div class="report-attachments">
                <h3>Attachments</h3>

                <?php if (!empty($files)): ?>

                    <div class="attachment-list">

                        <?php foreach ($files as $file): ?>

                            <div class="attachment-item">

                                <div class="attachment-info">
                                    <span class="attachment-icon">📎</span>

                                    <div>
                                        <strong>
                                            <?= $escape($file['original_filename']) ?>
                                        </strong>

                                        <small>
                                            <?= number_format((int)$file['file_size'] / 1024, 2) ?> KB
                                        </small>
                                    </div>
                                </div>

                                <?php
                                $imageTypes = [
                                    'image/jpeg',
                                    'image/png',
                                    'image/gif'
                                ];
                                ?>

                                <?php if (in_array($file['mime_type'], $imageTypes, true)): ?>

                                    <div class="attachment-preview">
                                        <img
                                            src="/daily-work-report/public/admin/attachments/<?= (int)$file['id'] ?>/preview"
                                            alt="<?= $escape($file['original_filename']) ?>"
                                            loading="lazy"
                                        >
                                    </div>

                                <?php endif; ?>

                                <a
                                    href="/daily-work-report/public/admin/attachments/<?= (int)$file['id'] ?>/download"
                                    class="attachment-download">
                                    Download
                                </a>

                            </div>

                        <?php endforeach; ?>

                    </div>

                <?php else: ?>

                    <p>No attachments were submitted with this report.</p>

                <?php endif; ?>
            </div>

        </section>

        <footer class="admin-footer">
            Daily Work Report System &copy; <?= date('Y') ?>
        </footer>

    </main>
</div>

</body>
</html>
