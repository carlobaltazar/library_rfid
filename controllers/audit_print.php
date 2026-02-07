<?php
use Core\Middleware;
use Core\AuditLog;

Middleware::requireAuth();

$config = require('config.php');
$db = new Database($config['database']);
$auditModel = new AuditLog($db);

// Capture filters from query params
$filters = [
    'user_id' => $_GET['user_id'] ?? '',
    'action' => $_GET['action'] ?? '',
    'date_from' => $_GET['date_from'] ?? '',
    'date_to' => $_GET['date_to'] ?? '',
];

// Get filtered audit logs
$auditLogs = $auditModel->getFiltered($filters);
$count = count($auditLogs);

// Get user name for display if filtered by user
$userName = '';
if (!empty($filters['user_id'])) {
    $user = $db->query("SELECT name FROM users WHERE id = :id", ['id' => $filters['user_id']])->fetch();
    $userName = $user['name'] ?? '';
}

$title = 'Print Audit Logs';
$view = 'views/audit/print.view.php';
require 'views/layout.view.php';
