<!-- views/index.view.php -->

<div class="content">
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="row">
            <div class="col-md-12 page-header">
                <div class="page-pretitle">Overview</div>
                <h2 class="page-title">Dashboard</h2>
                <div class="mt-3">
                    <a href="<?= BASE_PATH ?>/dashboard/print?range=<?= urlencode($data['attendees']['range']) ?>"
                       class="btn btn-primary" target="_blank">
                        <i class="fas fa-print me-1"></i> Print Report
                    </a>
                    <button class="btn btn-light ms-2" onclick="showPrintPreview()">
                        <i class="fas fa-eye me-1"></i> Quick Print
                    </button>
                </div>
            </div>
        </div>

        <!-- Row 1: Key Metrics -->
        <div class="row g-3 mt-2">
            <div class="col-sm-6 col-lg-3">
                <div class="card stat-card h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="stat-icon bg-primary-soft">
                                <i class="fas fa-user-graduate"></i>
                            </div>
                            <div class="ms-3">
                                <div class="stat-label">Total Students</div>
                                <div class="stat-value"><?= htmlspecialchars($data['totalStudents']) ?></div>
                            </div>
                        </div>
                        <div class="stat-footer mt-3 pt-3 border-top">
                            <i class="fas fa-database me-1"></i> Total Registered
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-lg-3">
                <div class="card stat-card h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="stat-icon bg-success-soft">
                                <i class="fas fa-clipboard-list"></i>
                            </div>
                            <div class="ms-3">
                                <div class="stat-label">Access Logs</div>
                                <div class="stat-value"><?= htmlspecialchars($data['totalLogs']) ?></div>
                            </div>
                        </div>
                        <div class="stat-footer mt-3 pt-3 border-top">
                            <i class="fas fa-history me-1"></i> Total Logs
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-lg-3">
                <div class="card stat-card h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="stat-icon bg-info-soft">
                                <i class="fas fa-building"></i>
                            </div>
                            <div class="ms-3">
                                <div class="stat-label">Departments</div>
                                <div class="stat-value"><?= htmlspecialchars($data['totalDepartments']) ?></div>
                            </div>
                        </div>
                        <div class="stat-footer mt-3 pt-3 border-top">
                            <i class="fas fa-sitemap me-1"></i> Active Depts
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-lg-3">
                <div class="card stat-card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div class="stat-label">Attendance</div>
                            <select class="form-select form-select-sm" style="width: auto;"
                                    onchange="location.href='?range='+this.value">
                                <option value="day" <?= $data['attendees']['range']=='day'?'selected':'' ?>>Day</option>
                                <option value="week" <?= $data['attendees']['range']=='week'?'selected':'' ?>>Week</option>
                                <option value="month" <?= $data['attendees']['range']=='month'?'selected':'' ?>>Month</option>
                            </select>
                        </div>
                        <div class="stat-value"><?= $data['attendees']['total'] ?></div>
                        <div class="stat-footer mt-3 pt-3 border-top">
                            <span class="me-3"><i class="fas fa-male me-1"></i> <?= $data['attendees']['male'] ?></span>
                            <span><i class="fas fa-female me-1"></i> <?= $data['attendees']['female'] ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Row 2: Gender & Peak Stats -->
        <div class="row g-3 mt-1">
            <div class="col-sm-6 col-lg-3">
                <div class="card stat-card h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="stat-icon bg-primary-soft">
                                <i class="fas fa-male"></i>
                            </div>
                            <div class="ms-3">
                                <div class="stat-label">Male Students</div>
                                <div class="stat-value"><?= htmlspecialchars($data['totalMaleStudents']) ?></div>
                            </div>
                        </div>
                        <div class="stat-footer mt-3 pt-3 border-top">
                            <i class="fas fa-users me-1"></i> Total Males
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-lg-3">
                <div class="card stat-card h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="stat-icon bg-danger-soft">
                                <i class="fas fa-female"></i>
                            </div>
                            <div class="ms-3">
                                <div class="stat-label">Female Students</div>
                                <div class="stat-value"><?= htmlspecialchars($data['totalFemaleStudents']) ?></div>
                            </div>
                        </div>
                        <div class="stat-footer mt-3 pt-3 border-top">
                            <i class="fas fa-users me-1"></i> Total Females
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-lg-3">
                <div class="card stat-card h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="stat-icon bg-warning-soft">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="ms-3">
                                <div class="stat-label">Peak Hour (7d)</div>
                                <div class="stat-value">
                                    <?= ($data['peakHour'] !== null) ? htmlspecialchars($data['peakHour'] . ":00") : "N/A" ?>
                                </div>
                            </div>
                        </div>
                        <div class="stat-footer mt-3 pt-3 border-top">
                            <i class="fas fa-chart-line me-1"></i> Logs: <?= (int)$data['peakHourCount'] ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-lg-3">
                <div class="card stat-card h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="stat-icon bg-info-soft">
                                <i class="fas fa-calendar-day"></i>
                            </div>
                            <div class="ms-3">
                                <div class="stat-label">Peak Day (30d)</div>
                                <div class="stat-value"><?= htmlspecialchars($data['peakDay'] ?? 'N/A') ?></div>
                            </div>
                        </div>
                        <div class="stat-footer mt-3 pt-3 border-top">
                            <i class="fas fa-chart-bar me-1"></i> Logs: <?= (int)$data['peakDayCount'] ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Row 3: Session Duration Stats -->
        <div class="row g-3 mt-1">
            <div class="col-sm-6 col-lg-3">
                <div class="card stat-card h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="stat-icon bg-success-soft">
                                <i class="fas fa-stopwatch"></i>
                            </div>
                            <div class="ms-3">
                                <div class="stat-label">Avg Session (Today)</div>
                                <div class="stat-value">
                                    <?= $data['sessionStats']['avgToday'] ? round($data['sessionStats']['avgToday']) . ' min' : 'N/A' ?>
                                </div>
                            </div>
                        </div>
                        <div class="stat-footer mt-3 pt-3 border-top">
                            <i class="fas fa-hourglass-start me-1"></i> Avg time in library
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-lg-3">
                <div class="card stat-card h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="stat-icon bg-info-soft">
                                <i class="fas fa-hourglass-half"></i>
                            </div>
                            <div class="ms-3">
                                <div class="stat-label">Avg Session (7d)</div>
                                <div class="stat-value">
                                    <?= $data['sessionStats']['avgWeek'] ? round($data['sessionStats']['avgWeek']) . ' min' : 'N/A' ?>
                                </div>
                            </div>
                        </div>
                        <div class="stat-footer mt-3 pt-3 border-top">
                            <i class="fas fa-calendar-week me-1"></i> Past 7 days
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-lg-3">
                <div class="card stat-card h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="stat-icon bg-warning-soft">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <div class="ms-3">
                                <div class="stat-label">Avg Session (30d)</div>
                                <div class="stat-value">
                                    <?= $data['sessionStats']['avgMonth'] ? round($data['sessionStats']['avgMonth']) . ' min' : 'N/A' ?>
                                </div>
                            </div>
                        </div>
                        <div class="stat-footer mt-3 pt-3 border-top">
                            <i class="fas fa-calendar me-1"></i> Past 30 days
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-lg-3">
                <div class="card stat-card h-100">
                    <div class="card-body">
                        <div class="stat-label mb-3">Session Analytics</div>
                        <a href="<?= BASE_PATH ?>/analytics" class="btn btn-primary w-100">
                            <i class="fas fa-chart-bar me-1"></i> View Full Analytics
                        </a>
                        <div class="stat-footer mt-3 pt-3 border-top">
                            <i class="fas fa-info-circle me-1"></i> Detailed session reports
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Row 4: Charts -->
        <div class="row g-3 mt-1">
            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-header">
                        <h6 class="mb-0">Students per Department</h6>
                        <small class="text-muted">Number of students in each department</small>
                    </div>
                    <div class="card-body">
                        <canvas id="departmentChart"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-header">
                        <h6 class="mb-0">Monthly Access Logs</h6>
                        <small class="text-muted">Access logs aggregated monthly</small>
                    </div>
                    <div class="card-body">
                        <canvas id="logsChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Row 5: Tables -->
        <div class="row g-3 mt-1">
            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-header">
                        <h6 class="mb-0">Top 5 Active Students</h6>
                        <small class="text-muted">Students with the most access logs</small>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Student Name</th>
                                        <th class="text-end">Log Count</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php for ($i = 0; $i < 5; $i++): ?>
                                        <?php if (isset($data['topStudents'][$i])): ?>
                                            <tr>
                                                <td><?= htmlspecialchars($data['topStudents'][$i]['firstname'] . ' ' . $data['topStudents'][$i]['lastname']) ?></td>
                                                <td class="text-end">
                                                    <span class="badge bg-primary"><?= htmlspecialchars($data['topStudents'][$i]['log_count']) ?></span>
                                                </td>
                                            </tr>
                                        <?php else: ?>
                                            <tr>
                                                <td class="text-muted">--</td>
                                                <td class="text-end text-muted">--</td>
                                            </tr>
                                        <?php endif; ?>
                                    <?php endfor; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-header">
                        <h6 class="mb-0">Latest 5 Logs</h6>
                        <small class="text-muted">Most recent scans</small>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Date/Time</th>
                                        <th>Student</th>
                                        <th>Type</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($data['latestLogs'] as $log): ?>
                                        <tr>
                                            <td><?= date('Y-m-d H:i', strtotime($log['timestamp'])) ?></td>
                                            <td><?= htmlspecialchars($log['firstname'] . ' ' . $log['lastname']) ?></td>
                                            <td>
                                                <?php if ($log['type'] === 'in'): ?>
                                                    <span class="badge bg-success">In</span>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary">Out</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Row 6: Hourly & Day-of-Week Charts -->
        <div class="row g-3 mt-1">
            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-header">
                        <h6 class="mb-0">Hourly Usage (Past 7 Days)</h6>
                        <small class="text-muted">Logs grouped by hour</small>
                    </div>
                    <div class="card-body">
                        <canvas id="hourlyUsageChart"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-header">
                        <h6 class="mb-0">Day-of-Week Usage (Past Month)</h6>
                        <small class="text-muted">Logs by weekday</small>
                    </div>
                    <div class="card-body">
                        <canvas id="dayOfWeekChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Row 7: Study Hours Analytics -->
        <div class="row g-3 mt-1 mb-4">
            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-header">
                        <h6 class="mb-0">Study Hours by Department (30d)</h6>
                        <small class="text-muted">Total hours per department</small>
                    </div>
                    <div class="card-body">
                        <canvas id="deptHoursChart"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-header">
                        <h6 class="mb-0">Top 5 Students by Study Hours (7d)</h6>
                        <small class="text-muted">Most time spent in library</small>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Student Name</th>
                                        <th>Department</th>
                                        <th class="text-end">Hours</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($data['sessionStats']['topStudentsByHours'])): ?>
                                        <?php foreach ($data['sessionStats']['topStudentsByHours'] as $student): ?>
                                            <tr>
                                                <td><?= htmlspecialchars($student['firstname'] . ' ' . $student['lastname']) ?></td>
                                                <td><?= htmlspecialchars($student['department_name'] ?? 'N/A') ?></td>
                                                <td class="text-end">
                                                    <span class="badge bg-success"><?= number_format((float)$student['total_hours'], 1) ?></span>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="3" class="text-muted text-center py-4">No data available</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart Scripts with ISU Brand Colors -->
    <script>
        // ISU Brand Color Palette
        const isuColors = {
            primary: '#2F5C3B',
            primaryLight: 'rgba(47, 92, 59, 0.2)',
            secondary: '#FFCC29',
            secondaryLight: 'rgba(255, 204, 41, 0.3)',
            green: '#40B553',
            greenLight: 'rgba(64, 181, 83, 0.2)',
            blue: '#60C7CE',
            blueLight: 'rgba(96, 199, 206, 0.2)',
            red: '#ED3237',
            redLight: 'rgba(237, 50, 55, 0.2)'
        };

        // Chart.js default options
        Chart.defaults.font.family = "'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif";
        Chart.defaults.color = '#6b7280';

        // Students per Department
        const deptCtx = document.getElementById('departmentChart').getContext('2d');
        new Chart(deptCtx, {
            type: 'bar',
            data: {
                labels: <?= json_encode(array_column($data['departments'], 'department')) ?>,
                datasets: [{
                    label: 'Number of Students',
                    data: <?= json_encode(array_column($data['departments'], 'count')) ?>,
                    backgroundColor: isuColors.primaryLight,
                    borderColor: isuColors.primary,
                    borderWidth: 2,
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.05)' } },
                    x: { grid: { display: false } }
                }
            }
        });

        // Monthly Access Logs
        const logsCtx = document.getElementById('logsChart').getContext('2d');
        new Chart(logsCtx, {
            type: 'line',
            data: {
                labels: <?= json_encode(array_column($data['logs'], 'log_month')) ?>,
                datasets: [{
                    label: 'Access Logs',
                    data: <?= json_encode(array_column($data['logs'], 'count')) ?>,
                    borderColor: isuColors.green,
                    backgroundColor: isuColors.greenLight,
                    fill: true,
                    tension: 0.4,
                    borderWidth: 2,
                    pointBackgroundColor: isuColors.green,
                    pointRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.05)' } },
                    x: { grid: { display: false } }
                }
            }
        });

        // Hourly Usage
        const hourlyCtx = document.getElementById('hourlyUsageChart').getContext('2d');
        new Chart(hourlyCtx, {
            type: 'bar',
            data: {
                labels: <?= json_encode(array_column($data['usageByHour'], 'hour')) ?>.map(h => h + ":00"),
                datasets: [{
                    label: 'Logs',
                    data: <?= json_encode(array_column($data['usageByHour'], 'count')) ?>,
                    backgroundColor: isuColors.secondaryLight,
                    borderColor: isuColors.secondary,
                    borderWidth: 2,
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.05)' } },
                    x: { grid: { display: false } }
                }
            }
        });

        // Day-of-Week Usage
        const dayOfWeekCtx = document.getElementById('dayOfWeekChart').getContext('2d');
        new Chart(dayOfWeekCtx, {
            type: 'bar',
            data: {
                labels: <?= json_encode(array_column($data['usageByDayOfWeek'], 'weekday')) ?>,
                datasets: [{
                    label: 'Logs',
                    data: <?= json_encode(array_column($data['usageByDayOfWeek'], 'count')) ?>,
                    backgroundColor: isuColors.blueLight,
                    borderColor: isuColors.blue,
                    borderWidth: 2,
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.05)' } },
                    x: { grid: { display: false } }
                }
            }
        });

        // Study Hours by Department
        const deptHoursCtx = document.getElementById('deptHoursChart').getContext('2d');
        new Chart(deptHoursCtx, {
            type: 'bar',
            data: {
                labels: <?= json_encode(array_column($data['sessionStats']['sessionsByDepartment'], 'department_name')) ?>,
                datasets: [{
                    label: 'Hours',
                    data: <?= json_encode(array_map(function($d) { return round((float)$d['total_hours'], 1); }, $data['sessionStats']['sessionsByDepartment'])) ?>,
                    backgroundColor: isuColors.greenLight,
                    borderColor: isuColors.green,
                    borderWidth: 2,
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                indexAxis: 'y',
                plugins: { legend: { display: false } },
                scales: {
                    x: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.05)' } },
                    y: { grid: { display: false } }
                }
            }
        });

        // Quick print functionality
        function showPrintPreview() {
            window.open('<?= BASE_PATH ?>/dashboard/print?range=<?= urlencode($data['attendees']['range']) ?>', '_blank').focus();
        }
    </script>
</div>
