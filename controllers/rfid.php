<?php
// controllers/rfid.php

use Core\Student;
use Core\Log;

require_once __DIR__ . '/../core/Student.php';
require_once __DIR__ . '/../core/Log.php';

/**
 * Send a JSON response and exit.
 */
function jsonResponse(string $status, string $message, array $extra = []): void {
    header('Content-Type: application/json');
    echo json_encode(['status' => $status, 'message' => $message] + $extra);
    exit();
}

// REMOVED: Middleware::requireAuth(); to allow access without login

$config = require('config.php');
$db = new Database($config['database']);
$studentModel = new Student($db);
$logModel = new Log($db);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rfid = trim($_POST['rfid'] ?? '');

    // Validate: not empty
    if (empty($rfid)) {
        jsonResponse('error', 'Student ID cannot be empty.');
    }

    // Validate: format and length (max 50 chars, alphanumeric with hyphens)
    if (strlen($rfid) > 50 || !preg_match('/^[a-zA-Z0-9\-]+$/', $rfid)) {
        jsonResponse('error', 'Invalid Student ID format.');
    }

    $student = $studentModel->getByRFID($rfid);

    if (!$student) {
        jsonResponse('error', 'No student found with the provided Student ID.');
    }

    // 10-second buffer
    if ($logModel->withinBuffer((int)$student['id'], 10)) {
        jsonResponse('error', 'Please wait 10 seconds before scanning again.');
    }

    // Check the most recent log for today
    $lastLogToday = $logModel->getMostRecentLogToday((int)$student['id']);

    // If no log yet today or last log was 'out', then time in
    if (!$lastLogToday || $lastLogToday['type'] === 'out') {
        $success = $logModel->createTimeLog((int)$student['id'], 'in');
        if ($success) {
            jsonResponse('success', 'Time In recorded!', [
                'student'   => $student,
                'log_type'  => 'in',
                'date_time' => date('Y-m-d H:i:s')
            ]);
        } else {
            error_log("RFID: Failed to create time-in log for student ID {$student['id']}");
            jsonResponse('error', 'Failed to record time in.');
        }
    } else {
        // Last log was 'in', so time out
        $success = $logModel->createTimeLog((int)$student['id'], 'out');
        if ($success) {
            jsonResponse('success', 'Time Out recorded!', [
                'student'   => $student,
                'log_type'  => 'out',
                'date_time' => date('Y-m-d H:i:s')
            ]);
        } else {
            error_log("RFID: Failed to create time-out log for student ID {$student['id']}");
            jsonResponse('error', 'Failed to record time out.');
        }
    }
}

$title = 'Student ID Scan Interface';
require 'views/rfid/scan.view.php';
