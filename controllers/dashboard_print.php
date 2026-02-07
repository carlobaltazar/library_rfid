<?php
// controllers/dashboard_print.php

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if the user is authenticated
if (!isset($_SESSION['user_id'])) {
    header('Location: ' . BASE_PATH . '/login');
    exit();
}

$config = require('config.php');
$db = new Database($config['database']);

// Get the range for attendance data
$range = $_GET['range'] ?? 'day';

// Basic stats
$totalStudents = $db->query('SELECT COUNT(*) as count FROM students')->fetch();
$totalLogs = $db->query('SELECT COUNT(*) as count FROM logs')->fetch();
$totalDepartments = $db->query('SELECT COUNT(DISTINCT department_id) as count FROM students')->fetch();
$totalMaleStudents = $db->query("SELECT COUNT(*) as count FROM students WHERE sex='Male'")->fetch();
$totalFemaleStudents = $db->query("SELECT COUNT(*) as count FROM students WHERE sex='Female'")->fetch();

// Department data for chart
$departments = $db->query('
    SELECT d.name as department, COUNT(s.id) as count 
    FROM departments d 
    LEFT JOIN students s ON d.id = s.department_id 
    GROUP BY d.id, d.name 
    ORDER BY count DESC
')->fetchAll();

// Monthly logs data
$logs = $db->query("
    SELECT DATE_FORMAT(timestamp, '%Y-%m') as log_month, COUNT(*) as count 
    FROM logs 
    WHERE timestamp >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
    GROUP BY DATE_FORMAT(timestamp, '%Y-%m')
    ORDER BY DATE_FORMAT(timestamp, '%Y-%m')
")->fetchAll();

// Top 10 active students for print
$topStudents = $db->query("
    SELECT s.firstname, s.lastname, s.rfid, d.name as department, COUNT(l.id) as log_count
    FROM logs l
    JOIN students s ON l.student_id = s.id
    JOIN departments d ON s.department_id = d.id
    GROUP BY l.student_id
    ORDER BY log_count DESC
    LIMIT 10
")->fetchAll();

// Library attendance by range
switch ($range) {
    case 'day':
        $attendanceSql = "
            SELECT s.sex, COUNT(*) as count
            FROM logs l
            JOIN students s ON s.id = l.student_id
            WHERE l.type='in' AND DATE(l.timestamp) = CURDATE()
            GROUP BY s.sex
        ";
        $rangeLabel = "Today";
        break;
    case 'week':
        $attendanceSql = "
            SELECT s.sex, COUNT(*) as count
            FROM logs l
            JOIN students s ON s.id = l.student_id
            WHERE l.type='in' AND l.timestamp >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
            GROUP BY s.sex
        ";
        $rangeLabel = "This Week";
        break;
    case 'month':
        $attendanceSql = "
            SELECT s.sex, COUNT(*) as count
            FROM logs l
            JOIN students s ON s.id = l.student_id
            WHERE l.type='in' AND l.timestamp >= DATE_SUB(CURDATE(), INTERVAL 1 MONTH)
            GROUP BY s.sex
        ";
        $rangeLabel = "This Month";
        break;
    default:
        $range = 'day';
        $rangeLabel = "Today";
        $attendanceSql = "
            SELECT s.sex, COUNT(*) as count
            FROM logs l
            JOIN students s ON s.id = l.student_id
            WHERE l.type='in' AND DATE(l.timestamp) = CURDATE()
            GROUP BY s.sex
        ";
        break;
}

$attendanceResults = $db->query($attendanceSql)->fetchAll();
$maleAttendees = 0;
$femaleAttendees = 0;
$totalAttendees = 0;
foreach ($attendanceResults as $row) {
    if ($row['sex'] === 'Male') {
        $maleAttendees = $row['count'];
    }
    if ($row['sex'] === 'Female') {
        $femaleAttendees = $row['count'];
    }
    $totalAttendees += $row['count'];
}

// Usage by hour (past 7 days)
$usageByHour = $db->query("
    SELECT 
        HOUR(timestamp) AS hour, 
        COUNT(*) AS count
    FROM logs
    WHERE timestamp >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
    GROUP BY HOUR(timestamp)
    ORDER BY hour
")->fetchAll();

$peakHour = null;
$peakHourCount = 0;
foreach ($usageByHour as $row) {
    if ($row['count'] > $peakHourCount) {
        $peakHourCount = $row['count'];
        $peakHour = $row['hour'];
    }
}

// Usage by day of week (past month)
$usageByDayOfWeek = $db->query("
    SELECT 
        DAYNAME(timestamp) AS weekday,
        COUNT(*) AS count
    FROM logs
    WHERE timestamp >= DATE_SUB(CURDATE(), INTERVAL 1 MONTH)
    GROUP BY DAYOFWEEK(timestamp)
    ORDER BY DAYOFWEEK(timestamp)
")->fetchAll();

$peakDay = null;
$peakDayCount = 0;
foreach ($usageByDayOfWeek as $row) {
    if ($row['count'] > $peakDayCount) {
        $peakDayCount = $row['count'];
        $peakDay = $row['weekday'];
    }
}

// Department summary with gender breakdown
$departmentSummary = $db->query("
    SELECT 
        d.name as department,
        COUNT(s.id) as total_students,
        SUM(CASE WHEN s.sex = 'Male' THEN 1 ELSE 0 END) as male_students,
        SUM(CASE WHEN s.sex = 'Female' THEN 1 ELSE 0 END) as female_students
    FROM departments d
    LEFT JOIN students s ON d.id = s.department_id
    GROUP BY d.id, d.name
    ORDER BY total_students DESC
")->fetchAll();

// Recent activity summary (last 24 hours)
$recentActivity = $db->query("
    SELECT 
        s.firstname, s.lastname, s.rfid, d.name as department, 
        l.timestamp, l.type
    FROM logs l
    JOIN students s ON s.id = l.student_id
    JOIN departments d ON s.department_id = d.id
    WHERE l.timestamp >= DATE_SUB(NOW(), INTERVAL 24 HOUR)
    ORDER BY l.timestamp DESC
    LIMIT 20
")->fetchAll();

// Prepare data for the view
$data = [
    'totalStudents' => $totalStudents['count'],
    'totalLogs' => $totalLogs['count'],
    'totalDepartments' => $totalDepartments['count'],
    'totalMaleStudents' => $totalMaleStudents['count'],
    'totalFemaleStudents' => $totalFemaleStudents['count'],
    'departments' => $departments,
    'departmentSummary' => $departmentSummary,
    'logs' => $logs,
    'topStudents' => $topStudents,
    'attendees' => [
        'male' => $maleAttendees,
        'female' => $femaleAttendees,
        'total' => $totalAttendees,
        'range' => $range,
        'rangeLabel' => $rangeLabel
    ],
    'usageByHour' => $usageByHour,
    'usageByDayOfWeek' => $usageByDayOfWeek,
    'peakHour' => $peakHour,
    'peakHourCount' => $peakHourCount,
    'peakDay' => $peakDay,
    'peakDayCount' => $peakDayCount,
    'recentActivity' => $recentActivity
];

$title = "Dashboard Report - " . date('F j, Y');
$view = "views/dashboard/print.view.php";
require $view;
