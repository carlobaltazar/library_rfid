<?php
// controllers/import_sarias.php

use Core\Middleware;
use Core\Student;
use PhpOffice\PhpSpreadsheet\IOFactory;

require 'vendor/autoload.php';

Middleware::requireAuth();

/**
 * Parse Program/Year/Section string into components
 * Handles SARIAS formats like: "BSIT NS (2021-2022) 3A", "BSLEA 4B", "BSA- ORGANIC AGRICULTURE 4a"
 */
function parseSariasProgramYearSection($programStr) {
    // Remove parenthetical info like "(2021-2022)" or "(SY 2021-2022)"
    $cleaned = preg_replace('/\([^)]+\)/', '', $programStr);
    $cleaned = trim($cleaned);

    // Try pattern: COURSE ... YEAR[SECTION] at the end
    if (preg_match('/(\d)([A-Za-z]?)$/', $cleaned, $m)) {
        $year = (int)$m[1];
        $section = strtoupper($m[2] ?: 'A');

        // Extract course from beginning (first word, uppercase)
        preg_match('/^([A-Za-z]+)/', $cleaned, $cm);
        $course = isset($cm[1]) ? strtoupper($cm[1]) : '';

        return [
            'course' => $course,
            'year' => $year,
            'section' => $section
        ];
    }

    // Fallback: extract any number as year
    preg_match('/(\d+)/', $programStr, $ym);
    $year = isset($ym[1]) ? (int)$ym[1] : 1;

    // Try to extract base course from beginning
    preg_match('/^([A-Za-z]+)/', $cleaned, $cm);
    $course = isset($cm[1]) ? strtoupper($cm[1]) : $cleaned;

    return [
        'course' => $course,
        'year' => $year,
        'section' => 'A'
    ];
}

/**
 * Dynamically find column indices by matching header names
 * Supports multiple variations of header names for flexibility
 */
function findSariasColumnIndices(array $headerRow, array $headerMappings): array {
    $indices = [];
    foreach ($headerRow as $colIndex => $headerValue) {
        $headerNormalized = strtolower(trim((string)$headerValue));
        foreach ($headerMappings as $fieldName => $possibleHeaders) {
            // Skip if this field is already found
            if (isset($indices[$fieldName])) continue;

            foreach ($possibleHeaders as $possibleHeader) {
                if (strpos($headerNormalized, strtolower($possibleHeader)) !== false) {
                    $indices[$fieldName] = $colIndex;
                    break 2;
                }
            }
        }
    }
    return $indices;
}

/**
 * Check if a row is a summary/total row that should be skipped
 */
function isSariasSummaryRow(array $row): bool {
    $rowText = strtolower(implode(' ', array_map('strval', $row)));

    // Check for common summary keywords (handle with/without spaces around colon)
    $summaryKeywords = ['total', 'male:', 'male :', 'female:', 'female :', 'summary', 'grand total', 'sub total', 'sub-total'];
    foreach ($summaryKeywords as $keyword) {
        if (strpos($rowText, $keyword) !== false) {
            return true;
        }
    }

    // Check if any cell contains patterns like "Male : 1171" or "Male:1171"
    if (preg_match('/\b(male|female|total)\s*:\s*\d+/i', $rowText)) {
        return true;
    }

    // Check if first column starts with summary keywords
    $firstCol = trim((string)($row[0] ?? ''));
    if (preg_match('/^\s*(male|female|total)/i', $firstCol)) {
        return true;
    }

    return false;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['excelFile'])) {
    try {
        $inputFileName = $_FILES['excelFile']['tmp_name'];
        $spreadsheet = IOFactory::load($inputFileName);
        // Try to get SARIAS sheet by name, fallback to second sheet or first
        $worksheet = $spreadsheet->getSheetByName('SARIAS') ?? $spreadsheet->getSheet(1) ?? $spreadsheet->getSheet(0);
        $rows = $worksheet->toArray();

        // Extract header row for dynamic column detection
        $headerRow = $rows[0];
        array_shift($rows);

        // Define header mappings for SARIAS format
        // Supports multiple variations of header names for flexibility across semesters
        $headerMappings = [
            'student_id' => ['student id', 'student number', 'rfid', 'id number', 'student no'],
            'name' => ['name', 'full name', 'student name'],
            'program' => ['course year', 'program', 'course', 'program/yr', 'course/yr'],
            'sex' => ['sex', 'gender'],
        ];

        // Dynamically find column indices by header names
        $columnIndices = findSariasColumnIndices($headerRow, $headerMappings);

        // Validate required columns are found
        $requiredFields = ['student_id', 'name', 'program'];
        $missingFields = [];
        foreach ($requiredFields as $field) {
            if (!isset($columnIndices[$field])) {
                $missingFields[] = $field;
            }
        }
        if (!empty($missingFields)) {
            throw new Exception("Required columns not found: " . implode(', ', $missingFields) . ". Available headers: " . json_encode($headerRow));
        }

        $config = require('config.php');
        $db = new Database($config['database']);
        
        // Get all courses for matching
        $courses = $db->query('SELECT id, name FROM courses')->fetchAll();
        $courseMap = [];
        foreach ($courses as $course) {
            // Map common course acronyms and variations to their IDs
            $courseMap[strtoupper($course['name'])] = $course['id'];
        }
        
        // Get all departments for matching
        $departments = $db->query('SELECT id, name FROM departments')->fetchAll();
        $deptMap = [];
        foreach ($departments as $dept) {
            $deptMap[strtoupper($dept['name'])] = $dept['id'];
        }
        
        // Default department ID if no match is found
        $defaultDeptId = count($departments) > 0 ? $departments[0]['id'] : 1;

        // Initialize Student model for updates
        $studentModel = new Student($db);

        // Process rows from SARIAS format
        $studentsAdded = 0;
        $studentsUpdated = 0;
        $studentsSkipped = 0;

        foreach ($rows as $row) {
            // Skip summary/total rows (e.g., "Male : 1171 Female : 1107 Total : 2278")
            if (isSariasSummaryRow($row)) continue;

            // Extract data using dynamic column indices
            $studentId = isset($row[$columnIndices['student_id']]) ? trim((string)$row[$columnIndices['student_id']]) : '';
            $fullname = isset($row[$columnIndices['name']]) ? trim((string)$row[$columnIndices['name']]) : '';

            // Skip rows with empty essential fields
            if (empty($studentId) || empty($fullname)) continue;

            try {
                // Extract remaining fields using dynamic indices
                $program = isset($row[$columnIndices['program']]) ? trim((string)$row[$columnIndices['program']]) : '';
                $sex = isset($columnIndices['sex']) && isset($row[$columnIndices['sex']]) ? trim((string)$row[$columnIndices['sex']]) : '';
                
                // Parse name (try to handle various formats)
                $firstname = '';
                $middlename = '';
                $lastname = '';
                
                if (strpos($fullname, ',') !== false) {
                    // Format: "Last, First Middle"
                    $nameParts = explode(',', $fullname);
                    $lastname = trim($nameParts[0]);
                    if (isset($nameParts[1])) {
                        $firstMiddle = trim($nameParts[1]);
                        $firstMiddleParts = explode(' ', $firstMiddle, 2);
                        $firstname = $firstMiddleParts[0];
                        $middlename = count($firstMiddleParts) > 1 ? $firstMiddleParts[1] : '';
                    }
                } else {
                    // Format: "First Middle Last"
                    $nameParts = explode(' ', $fullname);
                    if (count($nameParts) >= 3) {
                        $firstname = $nameParts[0];
                        $lastname = array_pop($nameParts);
                        array_shift($nameParts); // Remove first name which we already handled
                        $middlename = implode(' ', $nameParts);
                    } elseif (count($nameParts) == 2) {
                        $firstname = $nameParts[0];
                        $lastname = $nameParts[1];
                        $middlename = '';
                    } else {
                        $firstname = $fullname;
                        $lastname = '';
                        $middlename = '';
                    }
                }
                
                // Extract year, course, and section using improved parser
                // SARIAS uses combined Course Year column (e.g., "BSIT NS (2021-2022) 3A")
                $parsed = parseSariasProgramYearSection($program);
                $year = $parsed['year'];
                $section = $parsed['section'];
                $courseName = $parsed['course'];

                // Try to determine course_id from parsed course name
                $course_id = 1; // Default
                if (!empty($courseName)) {
                    if (isset($courseMap[$courseName])) {
                        $course_id = $courseMap[$courseName];
                    } else {
                        // Try to find partial match
                        foreach ($courseMap as $key => $id) {
                            if (strpos($courseName, $key) !== false || strpos($key, $courseName) !== false) {
                                $course_id = $id;
                                break;
                            }
                        }
                    }
                }
                
                // Standardize sex value
                if (!empty($sex)) {
                    if (strtolower(substr($sex, 0, 1)) === 'm') {
                        $sex = 'Male';
                    } elseif (strtolower(substr($sex, 0, 1)) === 'f') {
                        $sex = 'Female';
                    } else {
                        $sex = 'Other';
                    }
                } else {
                    $sex = 'Other';
                }
                
                // Check if student with this RFID already exists
                $existingStudent = $db->query('SELECT id FROM students WHERE rfid = ?', [$studentId])->fetch();

                if ($existingStudent) {
                    // UPDATE academic info only (year, course, section)
                    try {
                        $studentModel->updateAcademicInfo($existingStudent['id'], [
                            'year' => $year,
                            'course_id' => $course_id,
                            'section' => $section
                        ]);
                        $studentsUpdated++;
                    } catch (Exception $updateEx) {
                        error_log('Error updating SARIAS student: ' . $updateEx->getMessage());
                        $studentsSkipped++;
                    }
                    continue;
                }

                // Proceed with insertion (new student)
                $stmt = $db->query('INSERT INTO students (
                    firstname, middlename, lastname, year, course_id, 
                    section, department_id, rfid, sex, image
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
                    $firstname,
                    $middlename,
                    $lastname,
                    $year,
                    $course_id,
                    $section,
                    $defaultDeptId,
                    $studentId,
                    $sex,
                    'assets/img/default-avatar.png'  // Default image
                ]);
                
                $studentsAdded++;
                
            } catch (Exception $e) {
                // Log individual row errors but continue processing
                error_log('Error processing SARIAS row: ' . json_encode($row) . '. Error: ' . $e->getMessage());
                continue;
            }
        }
        
        // Redirect with success message
        header('Location: ' . BASE_PATH . '/import-students?success=1&added=' . $studentsAdded . '&updated=' . $studentsUpdated . '&skipped=' . $studentsSkipped);
        exit;
        
    } catch (Exception $e) {
        // Log error and redirect with error message
        error_log('SARIAS Import Error: ' . $e->getMessage());
        header('Location: ' . BASE_PATH . '/import-students?error=' . urlencode($e->getMessage()));
        exit;
    }
}

// If not a POST request or no file uploaded, redirect back
header('Location: ' . BASE_PATH . '/import-students');
exit;