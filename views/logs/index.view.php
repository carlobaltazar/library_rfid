<!-- views/logs/index.view.php -->
<div class="container mt-4">
    <h2>Student ID Logs</h2>

    <div class="card mb-4">
        <div class="card-body">
            <div class="row g-3">
                <!-- Range selector -->
                <div class="col-md-2">
                    <label class="form-label">Range</label>
                    <select id="filterRange" class="form-select">
                        <option value="" selected>All Time</option>
                        <option value="day">Today</option>
                        <option value="week">Last 7 Days</option>
                        <option value="month">Last 30 Days</option>
                        <option value="custom">Custom</option>
                    </select>
                </div>

                <!-- Date filters -->
                <div class="col-md-2">
                    <label class="form-label">Date From</label>
                    <input type="date" id="filterDateFrom" class="form-control" value="">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Date To</label>
                    <input type="date" id="filterDateTo" class="form-control" value="">
                </div>

                <div class="col-md-2">
                    <label class="form-label">Program</label>
                    <select id="filterProgram" class="form-select">
                        <option value="">All Programs</option>
                        <?php foreach ($programs as $program): ?>
                            <option value="<?= htmlspecialchars($program['program']) ?>">
                                <?= htmlspecialchars($program['program']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label">Department</label>
                    <select id="filterDepartment" class="form-select">
                        <option value="">All Departments</option>
                        <?php foreach ($departments as $dept): ?>
                            <option value="<?= htmlspecialchars($dept['department']) ?>">
                                <?= htmlspecialchars($dept['department']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Filter by IN/OUT -->
                <div class="col-md-2">
                    <label class="form-label">Log Type</label>
                    <select id="filterType" class="form-select">
                        <option value="">All</option>
                        <option value="in">IN</option>
                        <option value="out">OUT</option>
                    </select>
                </div>

                <!-- Print Filtered Button -->
                <div class="col-md-12">
                    <a href="#" id="printFilteredBtn" class="btn btn-secondary">
                       Print Filtered
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Summary Stats -->
    <div class="alert alert-info" id="summaryStats">
        <strong>Total Logs:</strong> <span id="statTotal">0</span> &nbsp;|&nbsp;
        <strong>Male (IN):</strong> <span id="statMaleIn">0</span> &nbsp;|&nbsp;
        <strong>Female (IN):</strong> <span id="statFemaleIn">0</span> &nbsp;|&nbsp;
        <strong>All (IN):</strong> <span id="statAllIn">0</span>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table id="logsTable" class="table table-striped" style="width:100%">
                    <thead>
                        <tr>
                            <th>Date &amp; Time</th>
                            <th>Student Name</th>
                            <th>Student ID</th>
                            <th>Program</th>
                            <th>Department</th>
                            <th>Time In/Out</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php
$basePath = BASE_PATH;
$pageScript = <<<JS
\$(document).ready(function() {
    // Initialize DataTable
    var table = \$('#logsTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '{$basePath}/logs/api',
            data: function(d) {
                d.range = \$('#filterRange').val();
                d.date_from = \$('#filterDateFrom').val();
                d.date_to = \$('#filterDateTo').val();
                d.program = \$('#filterProgram').val();
                d.department = \$('#filterDepartment').val();
                d.type = \$('#filterType').val();
            },
            dataSrc: function(json) {
                // Update summary stats
                if (json.stats) {
                    var maleIn = parseInt(json.stats.male_in) || 0;
                    var femaleIn = parseInt(json.stats.female_in) || 0;
                    \$('#statTotal').text(json.recordsFiltered);
                    \$('#statMaleIn').text(maleIn);
                    \$('#statFemaleIn').text(femaleIn);
                    \$('#statAllIn').text(maleIn + femaleIn);
                }
                return json.data;
            }
        },
        pageLength: 25,
        lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
        order: [[0, 'desc']],
        columns: [
            { data: 'timestamp' },
            { data: 'student_name' },
            { data: 'rfid' },
            { data: 'program' },
            { data: 'department' },
            { data: 'type' }
        ],
        language: {
            processing: '<div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>',
            emptyTable: 'No logs found for the selected filters'
        }
    });

    // Handle range change
    \$('#filterRange').on('change', function() {
        var range = \$(this).val();
        var today = new Date();
        var dateFrom, dateTo;

        if (range === 'day') {
            dateFrom = dateTo = today.toISOString().split('T')[0];
        } else if (range === 'week') {
            dateTo = today.toISOString().split('T')[0];
            var weekAgo = new Date(today);
            weekAgo.setDate(today.getDate() - 7);
            dateFrom = weekAgo.toISOString().split('T')[0];
        } else if (range === 'month') {
            dateTo = today.toISOString().split('T')[0];
            var monthAgo = new Date(today);
            monthAgo.setMonth(today.getMonth() - 1);
            dateFrom = monthAgo.toISOString().split('T')[0];
        }

        if (range) {
            \$('#filterDateFrom').val(dateFrom);
            \$('#filterDateTo').val(dateTo);
        }
        table.ajax.reload();
    });

    // Reload table when filters change
    \$('#filterDateFrom, #filterDateTo, #filterProgram, #filterDepartment, #filterType').on('change', function() {
        // Clear range if custom dates are set
        if (\$(this).attr('id') === 'filterDateFrom' || \$(this).attr('id') === 'filterDateTo') {
            \$('#filterRange').val('');
        }
        table.ajax.reload();
    });

    // Update print link with current filters
    \$('#printFilteredBtn').on('click', function(e) {
        e.preventDefault();
        var params = new URLSearchParams({
            date_from: \$('#filterDateFrom').val(),
            date_to: \$('#filterDateTo').val(),
            program: \$('#filterProgram').val(),
            department: \$('#filterDepartment').val(),
            type: \$('#filterType').val()
        });
        window.open('{$basePath}/logs/print?' + params.toString(), '_blank');
    });
});
JS;
?>
