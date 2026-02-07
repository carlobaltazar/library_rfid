<div class="container-fluid mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Students</h2>
        <div>
            <a href="<?= BASE_PATH ?>/students?action=create" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add Student
            </a>
            <a href="<?= BASE_PATH ?>/students/print" id="printBtn" class="btn btn-outline-secondary" target="_blank">
                <i class="fas fa-print"></i> Print
            </a>
        </div>
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body py-3">
            <div class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small mb-1">Search</label>
                    <input type="text" id="searchInput" class="form-control form-control-sm" placeholder="Search by name, ID, or course...">
                </div>
                <div class="col-md-2">
                    <label class="form-label small mb-1">Year</label>
                    <select id="filterYear" class="form-select form-select-sm">
                        <option value="">All Years</option>
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <option value="<?= $i ?>">Year <?= $i ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small mb-1">Course</label>
                    <select id="filterCourse" class="form-select form-select-sm">
                        <option value="">All Courses</option>
                        <?php foreach ($courses as $c): ?>
                            <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small mb-1">Department</label>
                    <select id="filterDepartment" class="form-select form-select-sm">
                        <option value="">All Departments</option>
                        <?php foreach ($departments as $d): ?>
                            <option value="<?= $d['id'] ?>"><?= htmlspecialchars($d['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-1">
                    <label class="form-label small mb-1">Sex</label>
                    <select id="filterSex" class="form-select form-select-sm">
                        <option value="">All</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="button" id="clearFilters" class="btn btn-outline-secondary btn-sm w-100">
                        <i class="fas fa-times"></i> Clear
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Students Table -->
    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table id="studentsTable" class="table table-hover mb-0" style="width: 100%;">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 60px;"></th>
                            <th>Student ID</th>
                            <th>Full Name</th>
                            <th style="width: 80px;">Year</th>
                            <th>Course</th>
                            <th style="width: 80px;">Section</th>
                            <th>Department</th>
                            <th style="width: 80px;">Sex</th>
                            <th style="width: 120px;" class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-light">
            <small class="text-muted">
                <i class="fas fa-info-circle"></i>
                <span id="tableInfo">Loading...</span>
            </small>
        </div>
    </div>
</div>

<?php
// Define page script to be loaded after jQuery/DataTables in foot.php
$basePath = BASE_PATH;
$pageScript = <<<SCRIPT
$(document).ready(function() {
    var searchTimeout;
    var basePath = '{$basePath}';

    // Initialize DataTable with server-side processing
    var table = $('#studentsTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: basePath + '/students/api',
            data: function(d) {
                d.year = $('#filterYear').val();
                d.course_id = $('#filterCourse').val();
                d.department_id = $('#filterDepartment').val();
                d.sex = $('#filterSex').val();
            },
            error: function(xhr, error, thrown) {
                console.error('DataTables AJAX error:', error, thrown);
                console.error('Response:', xhr.responseText);
                $('#tableInfo').text('Error loading data: ' + (thrown || error));
                try {
                    var resp = JSON.parse(xhr.responseText);
                    if (resp.error) alert('Error: ' + resp.error);
                } catch(e) {
                    alert('Error loading students. Check console for details.');
                }
            }
        },
        columns: [
            { data: 'image', orderable: false, searchable: false },
            { data: 'rfid' },
            { data: 'fullname' },
            { data: 'year', className: 'text-center' },
            { data: 'course_name' },
            { data: 'section', className: 'text-center' },
            { data: 'department_name' },
            { data: 'sex', className: 'text-center' },
            { data: 'actions', orderable: false, searchable: false, className: 'text-center' }
        ],
        order: [[2, 'asc']],
        pageLength: 25,
        lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
        language: {
            processing: '<div class="spinner-border spinner-border-sm text-primary" role="status"><span class="visually-hidden">Loading...</span></div> Loading...',
            emptyTable: '<div class="text-center py-4 text-muted"><i class="fas fa-users fa-2x mb-2 d-block"></i>No students found.</div>',
            zeroRecords: '<div class="text-center py-4 text-muted"><i class="fas fa-search fa-2x mb-2 d-block"></i>No matching students found.</div>',
            lengthMenu: 'Show _MENU_ entries',
            info: 'Showing _START_ to _END_ of _TOTAL_ students',
            infoEmpty: 'No students available',
            infoFiltered: '(filtered from _MAX_ total)',
            paginate: {
                first: '<i class="fas fa-angle-double-left"></i>',
                previous: '<i class="fas fa-angle-left"></i>',
                next: '<i class="fas fa-angle-right"></i>',
                last: '<i class="fas fa-angle-double-right"></i>'
            }
        },
        dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6">>rtip',
        drawCallback: function(settings) {
            var info = table.page.info();
            var filterText = '';
            if ($('#filterYear').val()) filterText += ' Year ' + $('#filterYear').val();
            if ($('#filterCourse').val()) filterText += ' | ' + $('#filterCourse option:selected').text();
            if ($('#filterDepartment').val()) filterText += ' | ' + $('#filterDepartment option:selected').text();
            if ($('#filterSex').val()) filterText += ' | ' + $('#filterSex').val();

            var infoText = 'Showing ' + (info.recordsDisplay > 0 ? (info.start + 1) + ' to ' + info.end : '0') +
                          ' of ' + info.recordsDisplay.toLocaleString() + ' students';
            if (info.recordsTotal !== info.recordsDisplay) {
                infoText += ' (filtered from ' + info.recordsTotal.toLocaleString() + ' total)';
            }
            if (filterText) infoText += ' -' + filterText;
            $('#tableInfo').text(infoText);
        }
    });

    $('#searchInput').on('keyup', function() {
        clearTimeout(searchTimeout);
        var searchValue = this.value;
        searchTimeout = setTimeout(function() {
            table.search(searchValue).draw();
        }, 400);
    });

    $('#filterYear, #filterCourse, #filterDepartment, #filterSex').on('change', function() {
        table.ajax.reload();
        updatePrintLink();
    });

    $('#clearFilters').on('click', function() {
        $('#searchInput').val('');
        $('#filterYear').val('');
        $('#filterCourse').val('');
        $('#filterDepartment').val('');
        $('#filterSex').val('');
        table.search('').ajax.reload();
        updatePrintLink();
    });

    function updatePrintLink() {
        var params = new URLSearchParams();
        if ($('#filterYear').val()) params.append('year', $('#filterYear').val());
        if ($('#filterCourse').val()) params.append('course_id', $('#filterCourse').val());
        if ($('#filterDepartment').val()) params.append('department_id', $('#filterDepartment').val());
        if ($('#filterSex').val()) params.append('sex', $('#filterSex').val());
        var printUrl = basePath + '/students/print';
        if (params.toString()) printUrl += '?' + params.toString();
        $('#printBtn').attr('href', printUrl);
    }

    $(document).on('click', '.btn-delete', function(e) {
        e.preventDefault();
        var deleteUrl = $(this).attr('href');
        if (confirm('Delete this student?')) {
            window.location.href = deleteUrl;
        }
    });
});
SCRIPT;
?>

<style>
#studentsTable tbody tr:hover {
    background-color: rgba(0,0,0,.02);
}
.btn-group-sm > .btn {
    padding: 0.25rem 0.5rem;
}
.dataTables_processing {
    background: rgba(255,255,255,0.9) !important;
    border: 1px solid #dee2e6 !important;
    border-radius: 4px;
    padding: 1rem !important;
}
.dataTables_length select {
    padding: 0.25rem 2rem 0.25rem 0.5rem;
}
.dataTables_paginate .paginate_button {
    padding: 0.25rem 0.5rem !important;
    margin: 0 2px;
}
.dataTables_paginate .paginate_button.current {
    background: #0d6efd !important;
    border-color: #0d6efd !important;
    color: white !important;
}
.dataTables_info {
    padding-top: 0.75rem;
}
</style>
