<?php
// controllers/logs.php
use Core\Middleware;
use Core\Log;

Middleware::requireAuth();

$config = require('config.php');
$db = new Database($config['database']);
$logModel = new Log($db);

// Get unique programs and departments for filter dropdowns
$programs    = $logModel->getUniquePrograms();
$departments = $logModel->getUniqueDepartments();

$title = 'RFID Logs';
$view = 'views/logs/index.view.php';
require 'views/layout.view.php';
