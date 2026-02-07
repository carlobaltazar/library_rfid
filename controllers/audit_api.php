<?php
// controllers/audit_api.php - AJAX endpoint for DataTables server-side processing

use Core\AuditLog;

// Set JSON header early
header('Content-Type: application/json');

// Error handler to catch PHP errors and return JSON
set_error_handler(function($severity, $message, $file, $line) {
    throw new ErrorException($message, 0, $severity, $file, $line);
});

try {
    require_once __DIR__ . '/../core/AuditLog.php';

    // Auth is already checked by the router for protected routes

    $config = require('config.php');
    $db = new Database($config['database']);
    $auditModel = new AuditLog($db);

    // Get DataTables parameters and custom filters
    $params = $_GET;

    // Add custom filters from request
    $params['user_id'] = $_GET['user_id'] ?? '';
    $params['action'] = $_GET['action'] ?? '';
    $params['date_from'] = $_GET['date_from'] ?? '';
    $params['date_to'] = $_GET['date_to'] ?? '';

    $result = $auditModel->getPaginated($params);

    // Format data for DataTables
    $formattedData = [];
    foreach ($result['data'] as $log) {
        $formattedData[] = [
            'id' => $log['id'],
            'user_name' => htmlspecialchars($log['user_name'] ?? 'System'),
            'action' => htmlspecialchars($log['action']),
            'description' => htmlspecialchars($log['description']),
            'created_at' => date('Y-m-d H:i:s', strtotime($log['created_at'])),
        ];
    }

    echo json_encode([
        'draw' => $result['draw'],
        'recordsTotal' => $result['recordsTotal'],
        'recordsFiltered' => $result['recordsFiltered'],
        'data' => $formattedData
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'draw' => (int)($_GET['draw'] ?? 1),
        'recordsTotal' => 0,
        'recordsFiltered' => 0,
        'data' => [],
        'error' => $e->getMessage()
    ]);
} catch (Error $e) {
    http_response_code(500);
    echo json_encode([
        'draw' => (int)($_GET['draw'] ?? 1),
        'recordsTotal' => 0,
        'recordsFiltered' => 0,
        'data' => [],
        'error' => 'Fatal error: ' . $e->getMessage()
    ]);
}

restore_error_handler();
