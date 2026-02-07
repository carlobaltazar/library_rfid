<?php
use Core\PrintHelper;
$refNumber = PrintHelper::generateRefNumber('AUD');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Print Audit Logs</title>
    <link rel="stylesheet" href="assets/css/print.css">
</head>
<body>

<div class="action-buttons no-print">
    <button class="btn-print" onclick="window.print();">Print Report</button>
    <a href="<?= htmlspecialchars($_SERVER['HTTP_REFERER'] ?? BASE_PATH . '/audit-logs') ?>" class="btn btn-back">Back</a>
</div>

<div class="container">
    <div class="print-header">
        <div class="logo">
            <img src="assets/img/school-logo.png" alt="ISU Logo">
        </div>
        <div class="header-text">
            <h1>ISABELA STATE UNIVERSITY - Roxas Campus</h1>
            <h2>LIBRARY</h2>
            <h3>Audit Logs Report</h3>
        </div>
    </div>

    <div class="document-meta">
        <div class="document-ref">REF: <?= $refNumber ?></div>
        <div class="document-date">Generated: <?= date('F j, Y, g:i A') ?></div>
    </div>

    <?php if (array_filter($filters)): ?>
    <div class="report-filters">
        <strong>Filters Applied:</strong>
        <?php
        $filterParts = [];
        if (!empty($filters['date_from']) || !empty($filters['date_to'])) {
            $dateFrom = !empty($filters['date_from']) ? date('M j, Y', strtotime($filters['date_from'])) : 'Start';
            $dateTo = !empty($filters['date_to']) ? date('M j, Y', strtotime($filters['date_to'])) : 'Present';
            $filterParts[] = "Date Range: {$dateFrom} to {$dateTo}";
        }
        if (!empty($userName)) {
            $filterParts[] = "User: " . htmlspecialchars($userName);
        }
        if (!empty($filters['action'])) {
            $filterParts[] = "Action: " . htmlspecialchars(ucwords(str_replace('_', ' ', $filters['action'])));
        }
        echo implode(' &nbsp;|&nbsp; ', $filterParts);
        ?>
    </div>
    <?php endif; ?>

    <div class="stats-summary">
        <div class="stat-box primary">
            <div class="stat-value"><?= number_format($count) ?></div>
            <div class="stat-label">Total Audit Entries</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>ID</th>
                <th>User</th>
                <th>Action</th>
                <th>Description</th>
                <th>Date & Time</th>
            </tr>
        </thead>
        <tbody>
        <?php if (!empty($auditLogs)): ?>
            <?php $row = 1; ?>
            <?php foreach ($auditLogs as $log): ?>
                <tr>
                    <td><?= $row++ ?></td>
                    <td><?= htmlspecialchars($log['id']) ?></td>
                    <td><?= htmlspecialchars($log['user_name'] ?? 'N/A') ?></td>
                    <td><?= htmlspecialchars($log['action']) ?></td>
                    <td><?= htmlspecialchars($log['description']) ?></td>
                    <td><?= htmlspecialchars($log['created_at']) ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="6" class="text-center">No audit logs found.</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>

    <div class="signature-section">
        <div class="signature-grid">
            <div class="signature-box">
                <div class="signature-line"></div>
                <div class="signature-title">Prepared by</div>
            </div>
            <div class="signature-box">
                <div class="signature-line"></div>
                <div class="signature-title">Noted by</div>
            </div>
            <div class="signature-box">
                <div class="signature-line"></div>
                <div class="signature-title">Approved by</div>
            </div>
        </div>
    </div>

    <div class="print-footer">
        <div>Printed by: <?= htmlspecialchars($_SESSION['user_name'] ?? 'Unknown') ?></div>
        <div><?= date('F j, Y, g:i A') ?></div>
    </div>
</div>

</body>
</html>
