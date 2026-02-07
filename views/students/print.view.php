<?php
use Core\PrintHelper;
$refNumber = PrintHelper::generateRefNumber('STU');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Print Students List</title>
    <link rel="stylesheet" href="assets/css/print.css">
    <style>
        @page { size: A4 landscape; margin: 1cm; }
        table th, table td { font-size: 10px; padding: 4px 6px; }
    </style>
</head>
<body>

<div class="action-buttons no-print">
    <button class="btn-print" onclick="window.print();">Print Report</button>
    <a href="<?= htmlspecialchars($_SERVER['HTTP_REFERER'] ?? '/students') ?>" class="btn btn-back">Back</a>
</div>

<div class="container">
    <div class="print-header">
        <div class="logo">
            <img src="assets/img/school-logo.png" alt="ISU Logo">
        </div>
        <div class="header-text">
            <h1>ISABELA STATE UNIVERSITY - Roxas Campus</h1>
            <h2>LIBRARY</h2>
            <h3>Students List Report</h3>
        </div>
    </div>

    <div class="document-meta">
        <div class="document-ref">REF: <?= $refNumber ?></div>
        <div class="document-date">Generated: <?= date('F j, Y, g:i A') ?></div>
    </div>

    <?php if (!empty($search) || array_filter($filters ?? [])): ?>
        <div class="report-filters">
            <strong>Filters Applied:</strong>
            <?php if (!empty($search)): ?>
                Search: "<?= htmlspecialchars($search) ?>" &nbsp;|&nbsp;
            <?php endif; ?>
            <?php if (!empty($filters['year'])): ?>
                Year: <?= htmlspecialchars($filters['year']) ?> &nbsp;|&nbsp;
            <?php endif; ?>
            <?php if (!empty($filters['course'])): ?>
                Course: <?= htmlspecialchars($filters['course']) ?> &nbsp;|&nbsp;
            <?php endif; ?>
            <?php if (!empty($filters['section'])): ?>
                Section: <?= htmlspecialchars($filters['section']) ?> &nbsp;|&nbsp;
            <?php endif; ?>
            <?php if (!empty($filters['department'])): ?>
                Department: <?= htmlspecialchars($filters['department']) ?> &nbsp;|&nbsp;
            <?php endif; ?>
            <?php if (!empty($filters['sex'])): ?>
                Sex: <?= htmlspecialchars($filters['sex']) ?>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <div class="stats-summary">
        <div class="stat-box primary">
            <div class="stat-value"><?= number_format($count) ?></div>
            <div class="stat-label">Total Students</div>
        </div>
    </div>

    <table class="table-compact">
        <thead>
            <tr>
                <th>#</th>
                <th>Student ID</th>
                <th>First Name</th>
                <th>Middle Name</th>
                <th>Last Name</th>
                <th>Year</th>
                <th>Course</th>
                <th>Section</th>
                <th>Department</th>
                <th>Sex</th>
            </tr>
        </thead>
        <tbody>
        <?php if (!empty($students)): ?>
            <?php $row = 1; ?>
            <?php foreach ($students as $student): ?>
                <tr>
                    <td><?= $row++ ?></td>
                    <td><?= htmlspecialchars($student['rfid']) ?></td>
                    <td><?= htmlspecialchars($student['firstname']) ?></td>
                    <td><?= htmlspecialchars($student['middlename']) ?></td>
                    <td><?= htmlspecialchars($student['lastname']) ?></td>
                    <td class="text-center"><?= htmlspecialchars($student['year']) ?></td>
                    <td><?= htmlspecialchars($student['course_name'] ?? '') ?></td>
                    <td class="text-center"><?= htmlspecialchars($student['section']) ?></td>
                    <td><?= htmlspecialchars($student['department_name'] ?? '') ?></td>
                    <td class="text-center"><?= htmlspecialchars($student['sex']) ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="10" class="text-center">No students found matching the criteria.</td>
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
