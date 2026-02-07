<?php
// controllers/students_api.php - AJAX endpoint for DataTables server-side processing

use Core\Student;

// Set JSON header early
header('Content-Type: application/json');

// Error handler to catch PHP errors and return JSON
set_error_handler(function($severity, $message, $file, $line) {
    throw new ErrorException($message, 0, $severity, $file, $line);
});

try {
    require_once __DIR__ . '/../core/Student.php';

    // Auth is already checked by the router for protected routes

    $config = require('config.php');
    $db = new Database($config['database']);
    $studentModel = new Student($db);

    // Get DataTables parameters and custom filters
    $params = $_GET;

    // Add custom filters from request
    $params['year'] = $_GET['year'] ?? '';
    $params['course_id'] = $_GET['course_id'] ?? '';
    $params['department_id'] = $_GET['department_id'] ?? '';
    $params['sex'] = $_GET['sex'] ?? '';

    $result = $studentModel->getPaginated($params);

    // Format data for DataTables
    $formattedData = [];
    foreach ($result['data'] as $s) {
        $imgPath = $s['image'] ?? '';
        if (empty($imgPath) || !file_exists($imgPath)) {
            $imgPath = 'assets/img/default-avatar.png';
        }

        $fullName = htmlspecialchars(trim(($s['firstname'] ?? '') . ' ' . ($s['middlename'] ?? '') . ' ' . ($s['lastname'] ?? '')));

        $formattedData[] = [
            'id' => $s['id'],
            'image' => '<img src="' . BASE_PATH . '/' . htmlspecialchars($imgPath) . '" alt="" class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover;">',
            'rfid' => htmlspecialchars($s['rfid'] ?? ''),
            'fullname' => $fullName,
            'year' => htmlspecialchars($s['year'] ?? ''),
            'course_name' => htmlspecialchars($s['course_name'] ?? '-'),
            'section' => htmlspecialchars($s['section'] ?: '-'),
            'department_name' => htmlspecialchars($s['department_name'] ?? '-'),
            'sex' => htmlspecialchars($s['sex'] ?? ''),
            'actions' => '
                <div class="btn-group btn-group-sm" role="group">
                    <a href="' . BASE_PATH . '/students?action=view&id=' . $s['id'] . '" class="btn btn-outline-info" title="View">
                        <i class="fas fa-eye"></i>
                    </a>
                    <a href="' . BASE_PATH . '/students?action=edit&id=' . $s['id'] . '" class="btn btn-outline-warning" title="Edit">
                        <i class="fas fa-pencil"></i>
                    </a>
                    <a href="' . BASE_PATH . '/students?action=delete&id=' . $s['id'] . '" class="btn btn-outline-danger btn-delete" title="Delete" data-id="' . $s['id'] . '">
                        <i class="fas fa-trash"></i>
                    </a>
                </div>
            '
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
