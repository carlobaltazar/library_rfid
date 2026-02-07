<?php
use Core\Middleware;
use Core\Student;

Middleware::requireAuth();

$config = require('config.php');
$db = new Database($config['database']);
$studentModel = new Student($db);

// Capture the same filters as in students.php for consistency
$search = $_GET['search'] ?? '';
$filters = [
    'year' => $_GET['year'] ?? '',
    'course' => $_GET['course'] ?? '',
    'section' => $_GET['section'] ?? '',
    'department' => $_GET['department'] ?? '',
    'sex' => $_GET['sex'] ?? ''
];

// Get filtered students
$students = $studentModel->getAll($filters, $search);
$count = count($students);

$title = 'Print Students List';
$view = 'views/students/print.view.php';
require 'views/layout.view.php';
