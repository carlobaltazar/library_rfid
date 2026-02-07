<div class="container-fluid mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Audit Logs</h2>
        <div>
            <a href="<?= BASE_PATH ?>/audit/print" id="printBtn" class="btn btn-outline-secondary" target="_blank">
                <i class="fas fa-print"></i> Print
            </a>
        </div>
    </div>

    <!-- Filters Card -->
    <div class="card mb-4">
        <div class="card-body py-3">
            <div class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small mb-1">Search</label>
                    <input type="text" id="searchInput" class="form-control form-control-sm"
                           placeholder="Search action, description, user...">
                </div>
                <div class="col-md-2">
                    <label class="form-label small mb-1">Date From</label>
                    <input type="date" id="filterDateFrom" class="form-control form-control-sm">
                </div>
                <div class="col-md-2">
                    <label class="form-label small mb-1">Date To</label>
                    <input type="date" id="filterDateTo" class="form-control form-control-sm">
                </div>
                <div class="col-md-2">
                    <label class="form-label small mb-1">User</label>
                    <select id="filterUser" class="form-select form-select-sm">
                        <option value="">All Users</option>
                        <?php foreach ($users as $user): ?>
                            <option value="<?= $user['id'] ?>"><?= htmlspecialchars($user['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small mb-1">Action</label>
                    <select id="filterAction" class="form-select form-select-sm">
                        <option value="">All Actions</option>
                        <?php foreach ($actionTypes as $action): ?>
                            <option value="<?= htmlspecialchars($action) ?>"><?= htmlspecialchars(ucwords(str_replace('_', ' ', $action))) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-1">
                    <button type="button" id="clearFilters" class="btn btn-outline-secondary btn-sm w-100">
                        <i class="fas fa-times"></i> Clear
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Audit Logs Table -->
    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table id="auditTable" class="table table-hover mb-0" style="width: 100%;">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 60px;">ID</th>
                            <th style="width: 120px;">User</th>
                            <th style="width: 140px;">Action</th>
                            <th>Description</th>
                            <th style="width: 160px;">Date & Time</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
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
$basePath = BASE_PATH;
$pageScript = <<<SCRIPT
$(document).ready(function() {
    var searchTimeout;
    var basePath = '{$basePath}';

    var table = $('#auditTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: basePath + '/audit-logs/api',
            data: function(d) {
                d.user_id = $('#filterUser').val();
                d.action = $('#filterAction').val();
                d.date_from = $('#filterDateFrom').val();
                d.date_to = $('#filterDateTo').val();
            },
            error: function(xhr, error, thrown) {
                console.error('DataTables AJAX error:', error, thrown);
                $('#tableInfo').text('Error loading data');
            }
        },
        columns: [
            { data: 'id' },
            { data: 'user_name' },
            { data: 'action', render: function(data) {
                return data.replace(/_/g, ' ').replace(/\b\w/g, function(l) { return l.toUpperCase(); });
            }},
            { data: 'description' },
            { data: 'created_at' }
        ],
        order: [[4, 'desc']],
        pageLength: 25,
        lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
        language: {
            processing: '<div class="spinner-border spinner-border-sm text-primary" role="status"></div> Loading...',
            emptyTable: '<div class="text-center py-4"><i class="fas fa-clipboard-list fa-3x text-muted mb-3"></i><p class="text-muted mb-0">No audit logs found.</p></div>',
            zeroRecords: '<div class="text-center py-4"><i class="fas fa-search fa-3x text-muted mb-3"></i><p class="text-muted mb-0">No matching audit logs found.</p></div>'
        },
        dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6">>rtip',
        drawCallback: function(settings) {
            var info = table.page.info();
            var infoText = 'Showing ' + (info.recordsDisplay > 0 ? (info.start + 1) + ' to ' + info.end : '0') +
                          ' of ' + info.recordsDisplay.toLocaleString() + ' entries';
            if (info.recordsTotal !== info.recordsDisplay) {
                infoText += ' (filtered from ' + info.recordsTotal.toLocaleString() + ' total)';
            }
            $('#tableInfo').text(infoText);
        }
    });

    // Search with debounce (400ms)
    $('#searchInput').on('keyup', function() {
        clearTimeout(searchTimeout);
        var searchValue = this.value;
        searchTimeout = setTimeout(function() {
            table.search(searchValue).draw();
        }, 400);
    });

    // Filter change handlers
    $('#filterUser, #filterAction, #filterDateFrom, #filterDateTo').on('change', function() {
        table.ajax.reload();
        updatePrintLink();
    });

    // Clear filters
    $('#clearFilters').on('click', function() {
        $('#searchInput').val('');
        $('#filterUser').val('');
        $('#filterAction').val('');
        $('#filterDateFrom').val('');
        $('#filterDateTo').val('');
        table.search('').ajax.reload();
        updatePrintLink();
    });

    // Update print link with current filters
    function updatePrintLink() {
        var params = new URLSearchParams();
        if ($('#filterUser').val()) params.append('user_id', $('#filterUser').val());
        if ($('#filterAction').val()) params.append('action', $('#filterAction').val());
        if ($('#filterDateFrom').val()) params.append('date_from', $('#filterDateFrom').val());
        if ($('#filterDateTo').val()) params.append('date_to', $('#filterDateTo').val());
        var printUrl = basePath + '/audit/print';
        if (params.toString()) printUrl += '?' + params.toString();
        $('#printBtn').attr('href', printUrl);
    }
});
SCRIPT;
?>

<style>
#auditTable tbody tr:hover {
    background-color: rgba(0,0,0,.02);
}
.dataTables_processing {
    background: rgba(255,255,255,0.9) !important;
    border: 1px solid #dee2e6 !important;
    border-radius: 4px;
    padding: 1rem !important;
}
#auditTable_length {
    padding: 0.75rem 1rem;
}
</style>
