<?php
use Core\PrintHelper;
$refNumber = PrintHelper::generateRefNumber('SUM');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Print Logs Summary</title>
    <link rel="stylesheet" href="assets/css/print.css">
</head>
<body>

<div class="action-buttons no-print">
    <button class="btn-print" onclick="window.print();">Print Report</button>
    <a href="<?= htmlspecialchars($_SERVER['HTTP_REFERER'] ?? '/logs/summary') ?>" class="btn btn-back">Back</a>
</div>

<div class="print-header-centered">
    <h1>ISABELA STATE UNIVERSITY</h1>
    <h2>Roxas Campus - LIBRARY</h2>
    <h3>LOGS SUMMARY REPORT</h3>
    <p style="margin-top: 10px;">
        Date Range: <?= htmlspecialchars($dateFrom ?: 'All') ?> - <?= htmlspecialchars($dateTo ?: 'All') ?>
    </p>
</div>

<div class="document-meta">
    <div class="document-ref">REF: <?= $refNumber ?></div>
    <div class="document-date">Generated: <?= date('F j, Y, g:i A') ?></div>
</div>

<?php
$totalMale = 0;
$totalFemale = 0;
$grandTotal = 0;
foreach ($logSummary as $row) {
    $totalMale += (int)$row['male'];
    $totalFemale += (int)$row['female'];
    $grandTotal += (int)$row['total'];
}
?>

<div class="stats-summary">
    <div class="stat-box primary">
        <div class="stat-value"><?= number_format($grandTotal) ?></div>
        <div class="stat-label">Total Visitors</div>
    </div>
    <div class="stat-box success">
        <div class="stat-value"><?= number_format($totalMale) ?></div>
        <div class="stat-label">Male</div>
    </div>
    <div class="stat-box warning">
        <div class="stat-value"><?= number_format($totalFemale) ?></div>
        <div class="stat-label">Female</div>
    </div>
    <div class="stat-box info">
        <div class="stat-value"><?= count($logSummary) ?></div>
        <div class="stat-label">Departments</div>
    </div>
</div>

<table>
    <thead>
        <tr>
            <th>#</th>
            <th>College/Department</th>
            <th>Male</th>
            <th>Female</th>
            <th>Total</th>
        </tr>
    </thead>
    <tbody>
    <?php $row = 1; ?>
    <?php foreach ($logSummary as $item): ?>
        <tr>
            <td><?= $row++ ?></td>
            <td><?= htmlspecialchars($item['college']) ?></td>
            <td class="text-center"><?= number_format((int)$item['male']) ?></td>
            <td class="text-center"><?= number_format((int)$item['female']) ?></td>
            <td class="text-center"><strong><?= number_format((int)$item['total']) ?></strong></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
    <tfoot>
        <tr class="summary-row">
            <td colspan="2"><strong>GRAND TOTAL</strong></td>
            <td class="text-center"><strong><?= number_format($totalMale) ?></strong></td>
            <td class="text-center"><strong><?= number_format($totalFemale) ?></strong></td>
            <td class="text-center"><strong><?= number_format($grandTotal) ?></strong></td>
        </tr>
    </tfoot>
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
    <div>Printed by: <?= htmlspecialchars($_SESSION['user_name'] ?? 'Unknown User') ?></div>
    <div><?= date('F j, Y, g:i A') ?></div>
</div>

</body>
</html>
