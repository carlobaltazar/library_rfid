<?php
// controllers/logs_api.php - AJAX endpoint for DataTables server-side processing

use Core\Log;

// Set JSON header early
header('Content-Type: application/json');

// Error handler to catch PHP errors and return JSON
set_error_handler(function($severity, $message, $file, $line) {
    throw new ErrorException($message, 0, $severity, $file, $line);
});

try {
    require_once __DIR__ . '/../core/log.php';

    // Auth is already checked by the router for protected routes

    $config = require('config.php');
    $db = new Database($config['database']);
    $logModel = new Log($db);

    // Get DataTables parameters and custom filters
    $params = $_GET;

    // Handle range parameter to set date_from and date_to
    $range = $_GET['range'] ?? '';
    if ($range) {
        switch ($range) {
            case 'day':
                $params['date_from'] = date('Y-m-d');
                $params['date_to'] = date('Y-m-d');
                break;
            case 'week':
                $params['date_from'] = date('Y-m-d', strtotime('-1 week'));
                $params['date_to'] = date('Y-m-d');
                break;
            case 'month':
                $params['date_from'] = date('Y-m-d', strtotime('-1 month'));
                $params['date_to'] = date('Y-m-d');
                break;
        }
    } else {
        // Use provided dates or empty (no date filter = show all)
        $params['date_from'] = $_GET['date_from'] ?? '';
        $params['date_to'] = $_GET['date_to'] ?? '';
    }

    // Add custom filters from request
    $params['program'] = $_GET['program'] ?? '';
    $params['department'] = $_GET['department'] ?? '';
    $params['type'] = $_GET['type'] ?? '';

    $result = $logModel->getPaginated($params);

    // Format data for DataTables
    $formattedData = [];
    foreach ($result['data'] as $log) {
        $formattedData[] = [
            'timestamp' => date('Y-m-d H:i:s', strtotime($log['timestamp'])),
            'student_name' => htmlspecialchars(($log['firstname'] ?? '') . ' ' . ($log['lastname'] ?? '')),
            'rfid' => htmlspecialchars($log['rfid'] ?? ''),
            'program' => htmlspecialchars($log['program'] ?? ''),
            'department' => htmlspecialchars($log['department'] ?? ''),
            'type' => htmlspecialchars(ucfirst($log['type'] ?? ''))
        ];
    }

    echo json_encode([
        'draw' => $result['draw'],
        'recordsTotal' => $result['recordsTotal'],
        'recordsFiltered' => $result['recordsFiltered'],
        'data' => $formattedData,
        'stats' => $result['stats']
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'draw' => (int)($_GET['draw'] ?? 1),
        'recordsTotal' => 0,
        'recordsFiltered' => 0,
        'data' => [],
        'stats' => null,
        'error' => $e->getMessage()
    ]);
} catch (Error $e) {
    http_response_code(500);
    echo json_encode([
        'draw' => (int)($_GET['draw'] ?? 1),
        'recordsTotal' => 0,
        'recordsFiltered' => 0,
        'data' => [],
        'stats' => null,
        'error' => 'Fatal error: ' . $e->getMessage()
    ]);
}

restore_error_handler();
