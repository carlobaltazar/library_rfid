<?php
use Core\PrintHelper;
$refNumber = PrintHelper::generateRefNumber('DSH');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Dashboard Report' ?></title>
    <link rel="stylesheet" href="assets/css/print.css">
    <style>
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-bottom: 25px;
        }
        .stat-card {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            border-left: 4px solid #3498db;
            text-align: center;
        }
        .stat-card.primary { border-left-color: #3498db; }
        .stat-card.success { border-left-color: #27ae60; }
        .stat-card.warning { border-left-color: #f39c12; }
        .stat-card.info { border-left-color: #9b59b6; }
        .stat-value { font-size: 24px; font-weight: bold; color: #2c3e50; }
        .stat-label { font-size: 11px; color: #7f8c8d; text-transform: uppercase; margin-top: 5px; }

        .two-column { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .three-column { display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; }

        .bar-chart { background: white; border: 1px solid #dee2e6; border-radius: 5px; padding: 10px; margin-bottom: 10px; }
        .bar-item { display: flex; align-items: center; margin-bottom: 8px; }
        .bar-label { width: 120px; font-size: 10px; color: #495057; }
        .bar-fill { flex: 1; height: 20px; background: #e9ecef; border-radius: 10px; overflow: hidden; margin: 0 10px; }
        .bar-progress { height: 100%; background: linear-gradient(90deg, #3498db, #2980b9); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: white; font-size: 9px; font-weight: bold; }
        .bar-value { width: 40px; text-align: right; font-size: 10px; font-weight: bold; color: #495057; }

        .attendance-summary { background: #e8f5e8; padding: 15px; border-radius: 8px; border-left: 4px solid #27ae60; margin-bottom: 20px; }
        .attendance-title { font-weight: bold; color: #27ae60; margin-bottom: 8px; }
        .attendance-stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; text-align: center; }
        .attendance-stat { background: white; padding: 10px; border-radius: 5px; }
        .attendance-number { font-size: 18px; font-weight: bold; color: #2c3e50; }
        .attendance-label { font-size: 10px; color: #7f8c8d; text-transform: uppercase; }

        .highlight-box { background: #fff3cd; border: 1px solid #ffeaa7; border-radius: 5px; padding: 10px; margin-bottom: 15px; }
        .highlight-title { font-weight: bold; color: #856404; margin-bottom: 5px; }

        @media print {
            body { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .stat-card, .attendance-stat, .bar-chart, .highlight-box { background-color: #f8f9fa !important; }
            .stat-card.primary { border-left-color: #3498db !important; }
            .stat-card.success { border-left-color: #27ae60 !important; }
            .stat-card.warning { border-left-color: #f39c12 !important; }
            .stat-card.info { border-left-color: #9b59b6 !important; }
        }
    </style>
</head>
<body>

<div class="action-buttons no-print">
    <button class="btn-print" onclick="window.print();">Print Report</button>
    <a href="<?= htmlspecialchars($_SERVER['HTTP_REFERER'] ?? '/') ?>" class="btn btn-back">Back</a>
</div>

<div class="print-header-centered">
    <h1>ISABELA STATE UNIVERSITY</h1>
    <h2>Roxas Campus - LIBRARY</h2>
    <h3>Dashboard Analytics Report</h3>
</div>

<div class="document-meta">
    <div class="document-ref">REF: <?= $refNumber ?></div>
    <div class="document-date">Generated: <?= date('F j, Y, g:i A') ?></div>
</div>

<!-- Key Statistics -->
<div class="section">
    <h3 class="section-title">Key Statistics</h3>
    <div class="stats-grid">
        <div class="stat-card primary">
            <span class="stat-value"><?= number_format($data['totalStudents']) ?></span>
            <div class="stat-label">Total Students</div>
        </div>
        <div class="stat-card success">
            <span class="stat-value"><?= number_format($data['totalLogs']) ?></span>
            <div class="stat-label">Total Access Logs</div>
        </div>
        <div class="stat-card warning">
            <span class="stat-value"><?= number_format($data['totalDepartments']) ?></span>
            <div class="stat-label">Departments</div>
        </div>
        <div class="stat-card info">
            <span class="stat-value"><?= number_format($data['attendees']['total']) ?></span>
            <div class="stat-label">Attendance (<?= $data['attendees']['rangeLabel'] ?>)</div>
        </div>
    </div>
</div>

<!-- Gender Distribution -->
<div class="section">
    <h3 class="section-title">Gender Distribution</h3>
    <div class="two-column">
        <div>
            <h4>Student Population</h4>
            <table>
                <thead>
                    <tr>
                        <th>Gender</th>
                        <th>Count</th>
                        <th>Percentage</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Male Students</td>
                        <td><?= number_format($data['totalMaleStudents']) ?></td>
                        <td><?= $data['totalStudents'] > 0 ? number_format(($data['totalMaleStudents'] / $data['totalStudents']) * 100, 1) : 0 ?>%</td>
                    </tr>
                    <tr>
                        <td>Female Students</td>
                        <td><?= number_format($data['totalFemaleStudents']) ?></td>
                        <td><?= $data['totalStudents'] > 0 ? number_format(($data['totalFemaleStudents'] / $data['totalStudents']) * 100, 1) : 0 ?>%</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div>
            <h4>Library Attendance (<?= $data['attendees']['rangeLabel'] ?>)</h4>
            <div class="attendance-summary">
                <div class="attendance-title">Current Attendance Overview</div>
                <div class="attendance-stats">
                    <div class="attendance-stat">
                        <div class="attendance-number"><?= number_format($data['attendees']['male']) ?></div>
                        <div class="attendance-label">Male Visitors</div>
                    </div>
                    <div class="attendance-stat">
                        <div class="attendance-number"><?= number_format($data['attendees']['female']) ?></div>
                        <div class="attendance-label">Female Visitors</div>
                    </div>
                    <div class="attendance-stat">
                        <div class="attendance-number"><?= number_format($data['attendees']['total']) ?></div>
                        <div class="attendance-label">Total Visitors</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Department Summary -->
<div class="section">
    <h3 class="section-title">Students by Department</h3>
    <div class="two-column">
        <div>
            <h4>Department Distribution</h4>
            <div class="bar-chart">
                <?php
                $maxCount = !empty($data['departments']) ? max(array_column($data['departments'], 'count')) : 1;
                foreach ($data['departments'] as $dept):
                    $percentage = $maxCount > 0 ? ($dept['count'] / $maxCount) * 100 : 0;
                ?>
                    <div class="bar-item">
                        <div class="bar-label"><?= htmlspecialchars($dept['department']) ?></div>
                        <div class="bar-fill">
                            <div class="bar-progress" style="width: <?= $percentage ?>%;">
                                <?= $dept['count'] ?>
                            </div>
                        </div>
                        <div class="bar-value"><?= $dept['count'] ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <div>
            <h4>Detailed Department Summary</h4>
            <table>
                <thead>
                    <tr>
                        <th>Department</th>
                        <th>Male</th>
                        <th>Female</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($data['departmentSummary'] as $dept): ?>
                        <tr>
                            <td><?= htmlspecialchars($dept['department']) ?></td>
                            <td><?= number_format($dept['male_students']) ?></td>
                            <td><?= number_format($dept['female_students']) ?></td>
                            <td><strong><?= number_format($dept['total_students']) ?></strong></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Peak Usage Analysis -->
<div class="section">
    <h3 class="section-title">Peak Usage Analysis</h3>
    <div class="two-column">
        <div>
            <div class="highlight-box">
                <div class="highlight-title">Peak Hour (Last 7 Days)</div>
                <div style="font-size: 18px; font-weight: bold; color: #2c3e50;">
                    <?= $data['peakHour'] !== null ? $data['peakHour'] . ':00' : 'N/A' ?>
                </div>
                <div style="font-size: 12px; color: #7f8c8d;">
                    <?= number_format($data['peakHourCount']) ?> access logs
                </div>
            </div>

            <h4>Hourly Usage Pattern (Last 7 Days)</h4>
            <table>
                <thead>
                    <tr>
                        <th>Hour</th>
                        <th>Access Count</th>
                        <th>Usage %</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $totalHourlyAccess = array_sum(array_column($data['usageByHour'], 'count'));
                    foreach ($data['usageByHour'] as $hour):
                        $percentage = $totalHourlyAccess > 0 ? ($hour['count'] / $totalHourlyAccess) * 100 : 0;
                    ?>
                        <tr>
                            <td><?= sprintf('%02d:00', $hour['hour']) ?></td>
                            <td><?= number_format($hour['count']) ?></td>
                            <td><?= number_format($percentage, 1) ?>%</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div>
            <div class="highlight-box">
                <div class="highlight-title">Peak Day (Last Month)</div>
                <div style="font-size: 18px; font-weight: bold; color: #2c3e50;">
                    <?= htmlspecialchars($data['peakDay'] ?? 'N/A') ?>
                </div>
                <div style="font-size: 12px; color: #7f8c8d;">
                    <?= number_format($data['peakDayCount']) ?> access logs
                </div>
            </div>

            <h4>Weekly Usage Pattern (Last Month)</h4>
            <table>
                <thead>
                    <tr>
                        <th>Day</th>
                        <th>Access Count</th>
                        <th>Usage %</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $totalWeeklyAccess = array_sum(array_column($data['usageByDayOfWeek'], 'count'));
                    foreach ($data['usageByDayOfWeek'] as $day):
                        $percentage = $totalWeeklyAccess > 0 ? ($day['count'] / $totalWeeklyAccess) * 100 : 0;
                    ?>
                        <tr>
                            <td><?= htmlspecialchars($day['weekday']) ?></td>
                            <td><?= number_format($day['count']) ?></td>
                            <td><?= number_format($percentage, 1) ?>%</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Page Break for Second Page -->
<div class="page-break"></div>

<!-- Top Active Students -->
<div class="section">
    <h3 class="section-title">Top 10 Most Active Students</h3>
    <table>
        <thead>
            <tr>
                <th>Rank</th>
                <th>Student Name</th>
                <th>Student ID</th>
                <th>Department</th>
                <th>Access Count</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($data['topStudents'] as $index => $student): ?>
                <tr>
                    <td><?= $index + 1 ?></td>
                    <td><?= htmlspecialchars($student['firstname'] . ' ' . $student['lastname']) ?></td>
                    <td><?= htmlspecialchars($student['rfid']) ?></td>
                    <td><?= htmlspecialchars($student['department']) ?></td>
                    <td><strong><?= number_format($student['log_count']) ?></strong></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Monthly Trends -->
<div class="section">
    <h3 class="section-title">Monthly Access Trends (Last 12 Months)</h3>
    <table>
        <thead>
            <tr>
                <th>Month</th>
                <th>Access Count</th>
                <th>Trend</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $previousCount = null;
            foreach ($data['logs'] as $log):
                $trend = '';
                if ($previousCount !== null) {
                    if ($log['count'] > $previousCount) {
                        $trend = '↗ +' . number_format($log['count'] - $previousCount);
                    } elseif ($log['count'] < $previousCount) {
                        $trend = '↘ -' . number_format($previousCount - $log['count']);
                    } else {
                        $trend = '→ No change';
                    }
                }
                $previousCount = $log['count'];
            ?>
                <tr>
                    <td><?= date('F Y', strtotime($log['log_month'] . '-01')) ?></td>
                    <td><?= number_format($log['count']) ?></td>
                    <td><?= $trend ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Recent Activity -->
<div class="section">
    <h3 class="section-title">Recent Activity (Last 24 Hours)</h3>
    <?php if (!empty($data['recentActivity'])): ?>
        <table>
            <thead>
                <tr>
                    <th>Timestamp</th>
                    <th>Student Name</th>
                    <th>Student ID</th>
                    <th>Department</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($data['recentActivity'] as $activity): ?>
                    <tr>
                        <td><?= date('Y-m-d H:i:s', strtotime($activity['timestamp'])) ?></td>
                        <td><?= htmlspecialchars($activity['firstname'] . ' ' . $activity['lastname']) ?></td>
                        <td><?= htmlspecialchars($activity['rfid']) ?></td>
                        <td><?= htmlspecialchars($activity['department']) ?></td>
                        <td>
                            <span style="padding: 2px 6px; border-radius: 3px; font-size: 10px; font-weight: bold;
                                  background-color: <?= $activity['type'] === 'in' ? '#d4edda' : '#f8d7da' ?>;
                                  color: <?= $activity['type'] === 'in' ? '#155724' : '#721c24' ?>;">
                                <?= strtoupper($activity['type']) ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p class="text-center" style="color: #6c757d; font-style: italic; padding: 20px;">
            No recent activity in the last 24 hours.
        </p>
    <?php endif; ?>
</div>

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
    <div>Printed by: <?= htmlspecialchars($_SESSION['user_name'] ?? 'System Administrator') ?></div>
    <div><?= date('F j, Y, g:i A') ?></div>
</div>

<script>
    // Auto-print when page loads
    window.onload = function() {
        window.print();
    };
</script>

</body>
</html>
