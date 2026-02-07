<?php
use Core\Middleware;
use Core\AuditLog;

require_once __DIR__ . '/../core/AuditLog.php';

Middleware::requireAuth();

$config = require('config.php');
$db = new Database($config['database']);
$auditLogModel = new AuditLog($db);

// Get data for filter dropdowns
$users = $db->query("SELECT id, name FROM users ORDER BY name")->fetchAll();
$actionTypes = $auditLogModel->getDistinctActions();

$title = 'Audit Logs';
$view = 'views/audit/index.view.php';
require 'views/layout.view.php';
