<!-- views/analytics/index.view.php -->

<?php
// Helper function to format duration
function formatDuration(int $minutes): string {
    if ($minutes < 60) {
        return $minutes . ' min';
    }
    $hours = floor($minutes / 60);
    $mins = $minutes % 60;
    if ($mins === 0) {
        return $hours . ' hr' . ($hours > 1 ? 's' : '');
    }
    return $hours . ' hr ' . $mins . ' min';
}
?>

<div class="content">
    <div class="container">
        <div class="row">
            <div class="col-md-12 page-header">
                <div class="page-pretitle">Reports</div>
                <h2 class="page-title">Session Analytics</h2>
            </div>
        </div>

        <!-- Date Range Filter -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="content">
                        <form method="GET" class="row g-3 align-items-end">
                            <div class="col-auto">
                                <label class="form-label">Quick Range</label>
                                <select name="range" class="form-select" onchange="if(this.value!='custom') this.form.submit()">
                                    <option value="today" <?= $data['range'] == 'today' ? 'selected' : '' ?>>Today</option>
                                    <option value="week" <?= $data['range'] == 'week' ? 'selected' : '' ?>>Past 7 Days</option>
                                    <option value="month" <?= $data['range'] == 'month' ? 'selected' : '' ?>>Past 30 Days</option>
                                    <option value="year" <?= $data['range'] == 'year' ? 'selected' : '' ?>>Past Year</option>
                                    <option value="custom" <?= $data['range'] == 'custom' ? 'selected' : '' ?>>Custom</option>
                                </select>
                            </div>
                            <div class="col-auto">
                                <label class="form-label">From</label>
                                <input type="date" name="date_from" class="form-control"
                                       value="<?= htmlspecialchars($data['dateFrom']) ?>">
                            </div>
                            <div class="col-auto">
                                <label class="form-label">To</label>
                                <input type="date" name="date_to" class="form-control"
                                       value="<?= htmlspecialchars($data['dateTo']) ?>">
                            </div>
                            <div class="col-auto">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-filter"></i> Apply
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Summary Cards -->
        <div class="row mb-4">
            <div class="col-sm-6 col-lg-3 mt-3">
                <div class="card">
                    <div class="content">
                        <div class="row">
                            <div class="col-4 text-center">
                                <i class="fas fa-stopwatch fa-2x text-primary"></i>
                            </div>
                            <div class="col-8">
                                <p class="detail-subtitle">Avg Duration</p>
                                <span class="number">
                                    <?= $data['avgDuration']
                                        ? round($data['avgDuration']) . ' min'
                                        : 'N/A' ?>
                                </span>
                            </div>
                        </div>
                        <hr />
                        <div class="stats">
                            <i class="fas fa-clock"></i> Average session length
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-lg-3 mt-3">
                <div class="card">
                    <div class="content">
                        <div class="row">
                            <div class="col-4 text-center">
                                <i class="fas fa-door-open fa-2x text-success"></i>
                            </div>
                            <div class="col-8">
                                <p class="detail-subtitle">Total Sessions</p>
                                <span class="number"><?= number_format($data['totalSessions']) ?></span>
                            </div>
                        </div>
                        <hr />
                        <div class="stats">
                            <i class="fas fa-check-circle"></i> Completed check-in/out pairs
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-lg-3 mt-3">
                <div class="card">
                    <div class="content">
                        <div class="row">
                            <div class="col-4 text-center">
                                <i class="fas fa-hourglass fa-2x text-info"></i>
                            </div>
                            <div class="col-8">
                                <p class="detail-subtitle">Total Hours</p>
                                <span class="number"><?= number_format($data['totalHours'], 1) ?></span>
                            </div>
                        </div>
                        <hr />
                        <div class="stats">
                            <i class="fas fa-book-reader"></i> Combined study time
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-lg-3 mt-3">
                <div class="card">
                    <div class="content">
                        <div class="row">
                            <div class="col-4 text-center">
                                <i class="fas fa-exclamation-triangle fa-2x text-warning"></i>
                            </div>
                            <div class="col-8">
                                <p class="detail-subtitle">Incomplete</p>
                                <span class="number"><?= number_format($data['incompleteSessions']) ?></span>
                            </div>
                        </div>
                        <hr />
                        <div class="stats">
                            <i class="fas fa-sign-out-alt"></i> Missing check-outs
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Row 1: Duration Trend & Sessions by Hour -->
        <div class="row">
            <div class="col-md-8 mt-3">
                <div class="card">
                    <div class="content">
                        <div class="head">
                            <h5 class="mb-0">Average Session Duration Trend</h5>
                            <p class="text-muted">Daily average session length over time</p>
                        </div>
                        <div class="canvas-wrapper">
                            <canvas id="durationTrendChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mt-3">
                <div class="card">
                    <div class="content">
                        <div class="head">
                            <h5 class="mb-0">Sessions by Hour</h5>
                            <p class="text-muted">When students check in</p>
                        </div>
                        <div class="canvas-wrapper">
                            <canvas id="sessionsByHourChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Row 2: Department & Course Comparison -->
        <div class="row">
            <div class="col-md-6 mt-3">
                <div class="card">
                    <div class="content">
                        <div class="head">
                            <h5 class="mb-0">Study Hours by Department</h5>
                            <p class="text-muted">Total hours per department</p>
                        </div>
                        <div class="canvas-wrapper">
                            <canvas id="departmentChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mt-3">
                <div class="card">
                    <div class="content">
                        <div class="head">
                            <h5 class="mb-0">Study Hours by Course</h5>
                            <p class="text-muted">Total hours per program</p>
                        </div>
                        <div class="canvas-wrapper">
                            <canvas id="courseChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Leaderboards -->
        <div class="row">
            <div class="col-md-6 mt-3">
                <div class="card">
                    <div class="content">
                        <div class="head">
                            <h5 class="mb-0">Longest Sessions</h5>
                            <p class="text-muted">Top 10 longest study sessions</p>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-striped table-sm">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Student</th>
                                        <th>Date</th>
                                        <th>Duration</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($data['longestSessions'])): ?>
                                        <?php foreach ($data['longestSessions'] as $index => $session): ?>
                                        <tr>
                                            <td><?= $index + 1 ?></td>
                                            <td><?= htmlspecialchars($session['firstname'] . ' ' . $session['lastname']) ?></td>
                                            <td><?= date('M d, Y', strtotime($session['time_in'])) ?></td>
                                            <td>
                                                <span class="badge bg-success">
                                                    <?= formatDuration((int)$session['duration_minutes']) ?>
                                                </span>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="4" class="text-muted text-center">No data available</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mt-3">
                <div class="card">
                    <div class="content">
                        <div class="head">
                            <h5 class="mb-0">Top Students by Total Hours</h5>
                            <p class="text-muted">Most time spent in library</p>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-striped table-sm">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Student</th>
                                        <th>Department</th>
                                        <th>Total Hours</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($data['topStudentsByHours'])): ?>
                                        <?php foreach ($data['topStudentsByHours'] as $index => $student): ?>
                                        <tr>
                                            <td><?= $index + 1 ?></td>
                                            <td><?= htmlspecialchars($student['firstname'] . ' ' . $student['lastname']) ?></td>
                                            <td><?= htmlspecialchars($student['department_name'] ?? 'N/A') ?></td>
                                            <td>
                                                <span class="badge bg-primary">
                                                    <?= number_format((float)$student['total_hours'], 1) ?> hrs
                                                </span>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="4" class="text-muted text-center">No data available</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Department Details Table -->
        <div class="row">
            <div class="col-12 mt-3">
                <div class="card">
                    <div class="content">
                        <div class="head">
                            <h5 class="mb-0">Department Statistics</h5>
                            <p class="text-muted">Detailed breakdown by department</p>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Department</th>
                                        <th class="text-center">Sessions</th>
                                        <th class="text-center">Avg Duration</th>
                                        <th class="text-center">Total Hours</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($data['departmentStats'])): ?>
                                        <?php foreach ($data['departmentStats'] as $dept): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($dept['department_name']) ?></td>
                                            <td class="text-center"><?= number_format((int)$dept['session_count']) ?></td>
                                            <td class="text-center"><?= round((float)$dept['avg_duration']) ?> min</td>
                                            <td class="text-center">
                                                <strong><?= number_format((float)$dept['total_hours'], 1) ?></strong> hrs
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="4" class="text-muted text-center">No data available</td>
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

    <!-- Chart.js Scripts -->
    <script>
        // Duration Trend Chart
        const trendData = <?= json_encode($data['durationTrend']) ?>;
        if (trendData.length > 0) {
            const trendCtx = document.getElementById('durationTrendChart').getContext('2d');
            new Chart(trendCtx, {
                type: 'line',
                data: {
                    labels: trendData.map(d => d.date),
                    datasets: [{
                        label: 'Avg Duration (min)',
                        data: trendData.map(d => Math.round(d.avg_duration_minutes)),
                        borderColor: 'rgba(75, 192, 192, 1)',
                        backgroundColor: 'rgba(75, 192, 192, 0.2)',
                        fill: true,
                        tension: 0.3
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: { display: true, text: 'Minutes' }
                        }
                    }
                }
            });
        }

        // Sessions by Hour Chart
        const hourData = <?= json_encode($data['sessionsByHour']) ?>;
        if (hourData.length > 0) {
            const hourCtx = document.getElementById('sessionsByHourChart').getContext('2d');
            new Chart(hourCtx, {
                type: 'bar',
                data: {
                    labels: hourData.map(d => d.hour + ':00'),
                    datasets: [{
                        label: 'Sessions',
                        data: hourData.map(d => d.session_count),
                        backgroundColor: 'rgba(255, 159, 64, 0.6)',
                        borderColor: 'rgba(255, 159, 64, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        y: { beginAtZero: true }
                    }
                }
            });
        }

        // Department Hours Chart
        const deptData = <?= json_encode($data['departmentStats']) ?>;
        if (deptData.length > 0) {
            const deptCtx = document.getElementById('departmentChart').getContext('2d');
            new Chart(deptCtx, {
                type: 'bar',
                data: {
                    labels: deptData.map(d => d.department_name),
                    datasets: [{
                        label: 'Total Hours',
                        data: deptData.map(d => parseFloat(d.total_hours).toFixed(1)),
                        backgroundColor: 'rgba(54, 162, 235, 0.6)',
                        borderColor: 'rgba(54, 162, 235, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    indexAxis: 'y',
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        x: { beginAtZero: true }
                    }
                }
            });
        }

        // Course Hours Chart
        const courseData = <?= json_encode($data['courseStats']) ?>;
        if (courseData.length > 0) {
            const courseCtx = document.getElementById('courseChart').getContext('2d');
            new Chart(courseCtx, {
                type: 'bar',
                data: {
                    labels: courseData.map(d => d.course_name),
                    datasets: [{
                        label: 'Total Hours',
                        data: courseData.map(d => parseFloat(d.total_hours).toFixed(1)),
                        backgroundColor: 'rgba(153, 102, 255, 0.6)',
                        borderColor: 'rgba(153, 102, 255, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    indexAxis: 'y',
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        x: { beginAtZero: true }
                    }
                }
            });
        }
    </script>
</div>
