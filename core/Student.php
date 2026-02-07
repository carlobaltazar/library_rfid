<?php

namespace Core;

class Student
{
    private $db;

    public function __construct(\Database $db)
    {
        $this->db = $db;
    }

    public function create(array $data)
    {
        $sql = "INSERT INTO students 
                (firstname, middlename, lastname, year, course_id, section, department_id, rfid, image, sex)
                VALUES 
                (:firstname, :middlename, :lastname, :year, :course_id, :section, :department_id, :rfid, :image, :sex)";
        $this->db->query($sql, $data);
    }

    public function update(int $id, array $data)
    {
        $sql = "UPDATE students 
                   SET firstname     = :firstname,
                       middlename    = :middlename,
                       lastname      = :lastname,
                       year          = :year,
                       course_id     = :course_id,
                       section       = :section,
                       department_id = :department_id,
                       rfid          = :rfid,
                       image         = :image,
                       sex           = :sex
                 WHERE id = :id";
        $data['id'] = $id;
        $this->db->query($sql, $data);
    }

    public function delete(int $id)
    {
        $sql = "DELETE FROM students WHERE id = :id";
        $this->db->query($sql, ['id' => $id]);
    }

    /**
     * Update only academic info (year, course, section) for existing students
     * Used during masterlist import to update students who changed year level or shifted programs
     */
    public function updateAcademicInfo(int $id, array $data)
    {
        $sql = "UPDATE students
                SET year = :year,
                    course_id = :course_id,
                    section = :section
                WHERE id = :id";
        $data['id'] = $id;
        $this->db->query($sql, $data);
    }

    // Pull in department/course names via LEFT JOIN for display
    public function getById(int $id)
    {
        $sql = "SELECT s.*, 
                       c.name AS course_name,
                       d.name AS department_name
                  FROM students s
             LEFT JOIN courses c ON s.course_id = c.id
             LEFT JOIN departments d ON s.department_id = d.id
                 WHERE s.id = :id";
        $stmt = $this->db->query($sql, ['id' => $id]);
        return $stmt->fetch();
    }

    // Added getByRFID method to fetch student by RFID with JOINs
    public function getByRFID(string $rfid)
    {
        $sql = "SELECT s.*, 
                       c.name AS course_name,
                       d.name AS department_name
                  FROM students s
             LEFT JOIN courses c ON s.course_id = c.id
             LEFT JOIN departments d ON s.department_id = d.id
                 WHERE s.rfid = :rfid";
        $stmt = $this->db->query($sql, ['rfid' => $rfid]);
        return $stmt->fetch();
    }

    // Use JOIN to show the actual course & department names
    public function getAll(array $filters = [])
    {
        $sql = "SELECT s.*,
                       c.name AS course_name,
                       d.name AS department_name
                  FROM students s
             LEFT JOIN courses c ON s.course_id = c.id
             LEFT JOIN departments d ON s.department_id = d.id
                 WHERE 1=1";
        $params = [];

        if (!empty($filters['year'])) {
            $sql .= " AND s.year = :year";
            $params['year'] = $filters['year'];
        }
        if (!empty($filters['course_id'])) {
            $sql .= " AND s.course_id = :course_id";
            $params['course_id'] = $filters['course_id'];
        }
        if (!empty($filters['department_id'])) {
            $sql .= " AND s.department_id = :department_id";
            $params['department_id'] = $filters['department_id'];
        }
        if (!empty($filters['sex'])) {
            $sql .= " AND s.sex = :sex";
            $params['sex'] = $filters['sex'];
        }

        $sql .= " ORDER BY s.lastname, s.firstname";

        $stmt = $this->db->query($sql, $params);
        return $stmt->fetchAll();
    }

    /**
     * Get paginated students for DataTables server-side processing
     */
    public function getPaginated(array $params): array
    {
        $draw = (int)($params['draw'] ?? 1);
        $start = (int)($params['start'] ?? 0);
        $length = (int)($params['length'] ?? 25);
        $search = $params['search']['value'] ?? '';
        $orderColumn = (int)($params['order'][0]['column'] ?? 2);
        $orderDir = ($params['order'][0]['dir'] ?? 'asc') === 'desc' ? 'DESC' : 'ASC';

        // Filter parameters
        $filters = [
            'year' => $params['year'] ?? '',
            'course_id' => $params['course_id'] ?? '',
            'department_id' => $params['department_id'] ?? '',
            'sex' => $params['sex'] ?? '',
        ];

        // Column mapping for ordering
        $columns = [
            0 => 's.id',
            1 => 's.rfid',
            2 => 's.lastname',
            3 => 's.year',
            4 => 'c.name',
            5 => 's.section',
            6 => 'd.name',
            7 => 's.sex',
        ];
        $orderBy = $columns[$orderColumn] ?? 's.lastname';

        // Base WHERE clause
        $where = "WHERE 1=1";
        $queryParams = [];

        // Apply filters
        if (!empty($filters['year'])) {
            $where .= " AND s.year = :year";
            $queryParams['year'] = $filters['year'];
        }
        if (!empty($filters['course_id'])) {
            $where .= " AND s.course_id = :course_id";
            $queryParams['course_id'] = $filters['course_id'];
        }
        if (!empty($filters['department_id'])) {
            $where .= " AND s.department_id = :department_id";
            $queryParams['department_id'] = $filters['department_id'];
        }
        if (!empty($filters['sex'])) {
            $where .= " AND s.sex = :sex";
            $queryParams['sex'] = $filters['sex'];
        }

        // Apply search (use unique param names since PDO doesn't allow reusing named params)
        if (!empty($search)) {
            $searchPattern = '%' . $search . '%';
            $where .= " AND (
                s.rfid LIKE :search1
                OR s.firstname LIKE :search2
                OR s.middlename LIKE :search3
                OR s.lastname LIKE :search4
                OR c.name LIKE :search5
                OR CONCAT(s.firstname, ' ', s.lastname) LIKE :search6
                OR CONCAT(s.lastname, ', ', s.firstname) LIKE :search7
            )";
            $queryParams['search1'] = $searchPattern;
            $queryParams['search2'] = $searchPattern;
            $queryParams['search3'] = $searchPattern;
            $queryParams['search4'] = $searchPattern;
            $queryParams['search5'] = $searchPattern;
            $queryParams['search6'] = $searchPattern;
            $queryParams['search7'] = $searchPattern;
        }

        // Get total count (without filters)
        $totalSql = "SELECT COUNT(*) FROM students s";
        $totalStmt = $this->db->query($totalSql);
        $totalRecords = (int)$totalStmt->fetchColumn();

        // Get filtered count
        $filteredSql = "SELECT COUNT(*)
                        FROM students s
                        LEFT JOIN courses c ON s.course_id = c.id
                        LEFT JOIN departments d ON s.department_id = d.id
                        $where";
        $filteredStmt = $this->db->query($filteredSql, $queryParams);
        $filteredRecords = (int)$filteredStmt->fetchColumn();

        // Get paginated data
        $dataSql = "SELECT s.*,
                           c.name AS course_name,
                           d.name AS department_name
                    FROM students s
                    LEFT JOIN courses c ON s.course_id = c.id
                    LEFT JOIN departments d ON s.department_id = d.id
                    $where
                    ORDER BY $orderBy $orderDir
                    LIMIT $start, $length";

        $dataStmt = $this->db->query($dataSql, $queryParams);
        $data = $dataStmt->fetchAll();

        return [
            'draw' => $draw,
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $filteredRecords,
            'data' => $data,
        ];
    }

    /**
     * Get count of students matching filters
     */
    public function getCount(array $filters = []): int
    {
        $sql = "SELECT COUNT(*) FROM students s WHERE 1=1";
        $params = [];

        if (!empty($filters['year'])) {
            $sql .= " AND s.year = :year";
            $params['year'] = $filters['year'];
        }
        if (!empty($filters['course_id'])) {
            $sql .= " AND s.course_id = :course_id";
            $params['course_id'] = $filters['course_id'];
        }
        if (!empty($filters['department_id'])) {
            $sql .= " AND s.department_id = :department_id";
            $params['department_id'] = $filters['department_id'];
        }
        if (!empty($filters['sex'])) {
            $sql .= " AND s.sex = :sex";
            $params['sex'] = $filters['sex'];
        }

        $stmt = $this->db->query($sql, $params);
        return (int)$stmt->fetchColumn();
    }
}
