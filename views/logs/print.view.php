<?php
use Core\PrintHelper;
$refNumber = PrintHelper::generateRefNumber('LOG');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Print Filtered Logs</title>
    <link rel="stylesheet" href="assets/css/print.css">
</head>
<body>

<div class="action-buttons no-print">
    <button class="btn-print" onclick="window.print();">Print Report</button>
    <a href="<?= htmlspecialchars($_SERVER['HTTP_REFERER'] ?? '/logs') ?>" class="btn btn-back">Back</a>
</div>

<div class="container">
    <div class="print-header">
        <div class="logo">
            <img src="assets/img/school-logo.png" alt="ISU Logo">
        </div>
        <div class="header-text">
            <h1>ISABELA STATE UNIVERSITY - Roxas Campus</h1>
            <h2>LIBRARY</h2>
            <h3>Filtered Attendance Logs Report</h3>
        </div>
    </div>

    <div class="document-meta">
        <div class="document-ref">REF: <?= $refNumber ?></div>
        <div class="document-date">Generated: <?= date('F j, Y, g:i A') ?></div>
    </div>

    <div class="report-filters">
        <strong>Date Range:</strong>
        <?= htmlspecialchars($_GET['date_from'] ?? 'All') ?> to <?= htmlspecialchars($_GET['date_to'] ?? 'All') ?>
        &nbsp;|&nbsp;
        <strong>Type:</strong>
        <?php
        $logType = $_GET['type'] ?? '';
        echo $logType === 'in' ? 'IN only' : ($logType === 'out' ? 'OUT only' : 'All (IN & OUT)');
        ?>
        <?php if (!empty($_GET['program'])): ?>
            &nbsp;|&nbsp; <strong>Program:</strong> <?= htmlspecialchars($_GET['program']) ?>
        <?php endif; ?>
        <?php if (!empty($_GET['department'])): ?>
            &nbsp;|&nbsp; <strong>Department:</strong> <?= htmlspecialchars($_GET['department']) ?>
        <?php endif; ?>
    </div>

    <div class="stats-summary">
        <div class="stat-box primary">
            <div class="stat-value"><?= number_format($count) ?></div>
            <div class="stat-label">Total Entries</div>
        </div>
        <div class="stat-box success">
            <div class="stat-value"><?= number_format($maleCount) ?></div>
            <div class="stat-label">Male (IN)</div>
        </div>
        <div class="stat-box warning">
            <div class="stat-value"><?= number_format($femaleCount) ?></div>
            <div class="stat-label">Female (IN)</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Date &amp; Time</th>
                <th>Student Name</th>
                <th>Program</th>
                <th>Department</th>
                <th>In/Out</th>
            </tr>
        </thead>
        <tbody>
        <?php if (!empty($logs)): ?>
            <?php $row = 1; ?>
            <?php foreach ($logs as $log): ?>
                <tr>
                    <td><?= $row++ ?></td>
                    <td><?= date('Y-m-d H:i:s', strtotime($log['timestamp'])) ?></td>
                    <td><?= htmlspecialchars($log['firstname'] . ' ' . $log['lastname']) ?></td>
                    <td><?= htmlspecialchars($log['program']) ?></td>
                    <td><?= htmlspecialchars($log['department']) ?></td>
                    <td><?= htmlspecialchars(ucfirst($log['type'])) ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="6" class="text-center">No logs found for the given filters.</td>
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
