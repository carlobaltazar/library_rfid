<?php
// controllers/analytics.php

use Core\Middleware;

Middleware::requireAuth();

$config = require('config.php');
$db = new Database($config['database']);

require_once __DIR__ . '/../core/SessionAnalytics.php';
$analytics = new \Core\SessionAnalytics($db);

// Date range from GET params or defaults
$range = $_GET['range'] ?? 'month';
$dateFrom = $_GET['date_from'] ?? null;
$dateTo = $_GET['date_to'] ?? null;

// Handle quick range selections
switch ($range) {
    case 'today':
        $dateFrom = $dateTo = date('Y-m-d');
        break;
    case 'week':
        $dateFrom = date('Y-m-d', strtotime('-7 days'));
        $dateTo = date('Y-m-d');
        break;
    case 'month':
        $dateFrom = date('Y-m-d', strtotime('-30 days'));
        $dateTo = date('Y-m-d');
        break;
    case 'year':
        $dateFrom = date('Y-m-d', strtotime('-1 year'));
        $dateTo = date('Y-m-d');
        break;
    case 'custom':
        // Use provided dates or default to last month
        if (!$dateFrom || !$dateTo) {
            $dateFrom = date('Y-m-d', strtotime('-30 days'));
            $dateTo = date('Y-m-d');
            $range = 'month';
        }
        break;
    default:
        $range = 'month';
        $dateFrom = date('Y-m-d', strtotime('-30 days'));
        $dateTo = date('Y-m-d');
        break;
}

// Gather all analytics data
$data = [
    'dateFrom' => $dateFrom,
    'dateTo' => $dateTo,
    'range' => $range,

    // Summary cards
    'avgDuration' => $analytics->getAverageSessionDuration('custom', $dateFrom, $dateTo),
    'totalSessions' => $analytics->getTotalSessionCount($dateFrom, $dateTo),
    'totalHours' => $analytics->getTotalHours($dateFrom, $dateTo),
    'incompleteSessions' => count($analytics->getIncompleteSessions($dateFrom, $dateTo)),

    // Charts data
    'durationTrend' => $analytics->getSessionDurationTrend($dateFrom, $dateTo),
    'sessionsByHour' => $analytics->getSessionsByHourOfDay($dateFrom, $dateTo),
    'departmentStats' => $analytics->getSessionStatsByDepartment($dateFrom, $dateTo),
    'courseStats' => $analytics->getSessionStatsByCourse($dateFrom, $dateTo),

    // Leaderboards
    'longestSessions' => $analytics->getLongestSessions(10, $dateFrom, $dateTo),
    'topStudentsByHours' => $analytics->getTopStudentsByHours(10, $dateFrom, $dateTo),
];

$title = 'Session Analytics';
$view = 'views/analytics/index.view.php';
require 'views/layout.view.php';
