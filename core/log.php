<?php
// core/Log.php

namespace Core;

class Log {
    private $db;

    public function __construct(\Database $db) {
        $this->db = $db;
    }

    // Create a time-in or time-out entry
    public function createTimeLog(int $student_id, string $type): bool {
        $sql = 'INSERT INTO logs (student_id, type) VALUES (:student_id, :type)';
        $stmt = $this->db->query($sql, [
            'student_id' => $student_id,
            'type'       => $type
        ]);
        return ($stmt !== false);
    }

    // Get today's log (in or out) for a student
    public function getTodaysLogByType(int $student_id, string $type) {
        $sql = "
            SELECT * FROM logs
            WHERE student_id = :student_id
              AND timestamp >= CURDATE()
              AND timestamp < CURDATE() + INTERVAL 1 DAY
              AND type = :type
            ORDER BY timestamp DESC
            LIMIT 1
        ";
        $stmt = $this->db->query($sql, [
            'student_id' => $student_id,
            'type'       => $type
        ]);
        return $stmt->fetch();
    }

    // Get the most recent log (in or out) for a student (today)
    public function getMostRecentLogToday(int $student_id) {
        $sql = "
            SELECT * FROM logs
            WHERE student_id = :student_id
              AND timestamp >= CURDATE()
              AND timestamp < CURDATE() + INTERVAL 1 DAY
            ORDER BY timestamp DESC
            LIMIT 1
        ";
        $stmt = $this->db->query($sql, [
            'student_id' => $student_id
        ]);
        return $stmt->fetch();
    }

    // Buffer check in seconds
    public function withinBuffer(int $student_id, int $bufferSeconds = 10): bool {
        $sql = "
            SELECT * FROM logs
            WHERE student_id = :student_id
            ORDER BY timestamp DESC
            LIMIT 1
        ";
        $stmt = $this->db->query($sql, [
            'student_id' => $student_id
        ]);
        $lastLog = $stmt->fetch();
        if (!$lastLog) {
            return false;
        }
        $lastTime = strtotime($lastLog['timestamp']);
        $now      = time();
        $diff     = $now - $lastTime;
        return ($diff < $bufferSeconds);
    }

    // Retrieve filtered logs, properly joining courses and departments
    public function getFilteredLogs(array $filters) {
        // We'll JOIN courses (c) and departments (d) to get 'program' and 'department' names
        $sql = "SELECT l.*,
                       s.firstname,
                       s.lastname,
                       s.rfid,
                       s.sex,
                       c.name AS program,
                       d.name AS department
                FROM logs l
                JOIN students s ON l.student_id = s.id
                LEFT JOIN courses c ON s.course_id = c.id
                LEFT JOIN departments d ON s.department_id = d.id
                WHERE DATE(l.timestamp) BETWEEN :date_from AND :date_to";

        $params = [
            'date_from' => $filters['date_from'],
            'date_to'   => $filters['date_to']
        ];

        // Filter by course name if provided
        if (!empty($filters['program'])) {
            $sql .= " AND c.name = :program";
            $params['program'] = $filters['program'];
        }

        // Filter by department name if provided
        if (!empty($filters['department'])) {
            $sql .= " AND d.name = :department";
            $params['department'] = $filters['department'];
        }

        // Filter by type ('in' or 'out')
        if (!empty($filters['type'])) {
            $sql .= " AND l.type = :type";
            $params['type'] = $filters['type'];
        }

        $sql .= " ORDER BY l.timestamp DESC";

        $stmt = $this->db->query($sql, $params);
        return $stmt->fetchAll();
    }

    // Get recent logs (for initial page load without filters)
    public function getRecentLogs(int $limit = 50) {
        $sql = "SELECT l.*,
                       s.firstname,
                       s.lastname,
                       s.rfid,
                       s.sex,
                       c.name AS program,
                       d.name AS department
                FROM logs l
                JOIN students s ON l.student_id = s.id
                LEFT JOIN courses c ON s.course_id = c.id
                LEFT JOIN departments d ON s.department_id = d.id
                ORDER BY l.timestamp DESC
                LIMIT " . (int)$limit;
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    // Get unique programs (based on courses table)
    public function getUniquePrograms() {
        $sql = "SELECT DISTINCT name as program
                FROM courses
                ORDER BY name";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    // Get unique departments (based on departments table)
    public function getUniqueDepartments() {
        $sql = "SELECT DISTINCT name as department
                FROM departments
                ORDER BY name";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    // Get all logs for a specific student
    public function getLogsByStudentId(int $student_id): array {
        $sql = "SELECT * FROM logs
                WHERE student_id = :student_id
                ORDER BY timestamp DESC";
        $stmt = $this->db->query($sql, [ 'student_id' => $student_id ]);
        return $stmt->fetchAll();
    }

    /**
     * Get paginated logs for DataTables server-side processing
     */
    public function getPaginated(array $params): array
    {
        $draw = (int)($params['draw'] ?? 1);
        $start = (int)($params['start'] ?? 0);
        $length = (int)($params['length'] ?? 25);
        $search = $params['search']['value'] ?? '';
        $orderColumn = (int)($params['order'][0]['column'] ?? 0);
        $orderDir = ($params['order'][0]['dir'] ?? 'desc') === 'desc' ? 'DESC' : 'ASC';

        // Filter parameters
        $dateFrom = $params['date_from'] ?? '';
        $dateTo = $params['date_to'] ?? '';
        $program = $params['program'] ?? '';
        $department = $params['department'] ?? '';
        $type = $params['type'] ?? '';

        // Column mapping for ordering
        $columns = [
            0 => 'l.timestamp',
            1 => 's.lastname',
            2 => 's.rfid',
            3 => 'c.name',
            4 => 'd.name',
            5 => 'l.type',
        ];
        $orderBy = $columns[$orderColumn] ?? 'l.timestamp';

        // Base WHERE clause (date filter is optional)
        $where = "WHERE 1=1";
        $queryParams = [];

        // Apply date filter only if both dates are provided
        if (!empty($dateFrom) && !empty($dateTo)) {
            $where .= " AND DATE(l.timestamp) BETWEEN :date_from AND :date_to";
            $queryParams['date_from'] = $dateFrom;
            $queryParams['date_to'] = $dateTo;
        }

        // Apply filters
        if (!empty($program)) {
            $where .= " AND c.name = :program";
            $queryParams['program'] = $program;
        }
        if (!empty($department)) {
            $where .= " AND d.name = :department";
            $queryParams['department'] = $department;
        }
        if (!empty($type)) {
            $where .= " AND l.type = :type";
            $queryParams['type'] = $type;
        }

        // Apply search
        if (!empty($search)) {
            $searchPattern = '%' . $search . '%';
            $where .= " AND (
                s.rfid LIKE :search1
                OR s.firstname LIKE :search2
                OR s.lastname LIKE :search3
                OR c.name LIKE :search4
                OR d.name LIKE :search5
                OR CONCAT(s.firstname, ' ', s.lastname) LIKE :search6
            )";
            $queryParams['search1'] = $searchPattern;
            $queryParams['search2'] = $searchPattern;
            $queryParams['search3'] = $searchPattern;
            $queryParams['search4'] = $searchPattern;
            $queryParams['search5'] = $searchPattern;
            $queryParams['search6'] = $searchPattern;
        }

        // Get total count (all logs, no filters)
        $totalSql = "SELECT COUNT(*) FROM logs";
        $totalStmt = $this->db->query($totalSql);
        $totalRecords = (int)$totalStmt->fetchColumn();

        // Get filtered count
        $filteredSql = "SELECT COUNT(*)
                        FROM logs l
                        JOIN students s ON l.student_id = s.id
                        LEFT JOIN courses c ON s.course_id = c.id
                        LEFT JOIN departments d ON s.department_id = d.id
                        $where";
        $filteredStmt = $this->db->query($filteredSql, $queryParams);
        $filteredRecords = (int)$filteredStmt->fetchColumn();

        // Get summary stats (for all filtered data)
        $statsSql = "SELECT
                        SUM(CASE WHEN l.type = 'in' AND s.sex = 'Male' THEN 1 ELSE 0 END) as male_in,
                        SUM(CASE WHEN l.type = 'in' AND s.sex = 'Female' THEN 1 ELSE 0 END) as female_in,
                        SUM(CASE WHEN l.type = 'out' AND s.sex = 'Male' THEN 1 ELSE 0 END) as male_out,
                        SUM(CASE WHEN l.type = 'out' AND s.sex = 'Female' THEN 1 ELSE 0 END) as female_out,
                        SUM(CASE WHEN l.type = 'in' THEN 1 ELSE 0 END) as total_in,
                        SUM(CASE WHEN l.type = 'out' THEN 1 ELSE 0 END) as total_out
                     FROM logs l
                     JOIN students s ON l.student_id = s.id
                     LEFT JOIN courses c ON s.course_id = c.id
                     LEFT JOIN departments d ON s.department_id = d.id
                     $where";
        $statsStmt = $this->db->query($statsSql, $queryParams);
        $stats = $statsStmt->fetch(\PDO::FETCH_ASSOC);

        // Get paginated data
        $dataSql = "SELECT l.*,
                           s.firstname,
                           s.lastname,
                           s.rfid,
                           s.sex,
                           c.name AS program,
                           d.name AS department
                    FROM logs l
                    JOIN students s ON l.student_id = s.id
                    LEFT JOIN courses c ON s.course_id = c.id
                    LEFT JOIN departments d ON s.department_id = d.id
                    $where
                    ORDER BY $orderBy $orderDir
                    LIMIT $start, $length";
        $dataStmt = $this->db->query($dataSql, $queryParams);
        $data = $dataStmt->fetchAll(\PDO::FETCH_ASSOC);

        return [
            'draw' => $draw,
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $filteredRecords,
            'data' => $data,
            'stats' => $stats
        ];
    }
}
