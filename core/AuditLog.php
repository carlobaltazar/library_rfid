<?php

namespace Core;

class AuditLog
{
    private $db;

    public function __construct(\Database $db)
    {
        $this->db = $db;
    }

    public function log($userId, $action, $description)
    {
        $sql = "INSERT INTO audit_logs (user_id, action, description) 
                VALUES (:user_id, :action, :description)";
        $this->db->query($sql, [
            'user_id'    => $userId,
            'action'     => $action,
            'description'=> $description
        ]);
    }

    public function getAll()
    {
        $sql = "SELECT a.*, u.name AS user_name
                FROM audit_logs a
                LEFT JOIN users u ON a.user_id = u.id
                ORDER BY a.id DESC";
        return $this->db->query($sql)->fetchAll();
    }

    /**
     * Get paginated audit logs for DataTables server-side processing
     */
    public function getPaginated(array $params): array
    {
        $draw = (int)($params['draw'] ?? 1);
        $start = (int)($params['start'] ?? 0);
        $length = (int)($params['length'] ?? 25);
        $search = $params['search']['value'] ?? '';
        $orderColumn = (int)($params['order'][0]['column'] ?? 4);
        $orderDir = ($params['order'][0]['dir'] ?? 'desc') === 'asc' ? 'ASC' : 'DESC';

        // Filter parameters
        $filters = [
            'user_id' => $params['user_id'] ?? '',
            'action' => $params['action'] ?? '',
            'date_from' => $params['date_from'] ?? '',
            'date_to' => $params['date_to'] ?? '',
        ];

        // Column mapping for ordering
        $columns = [
            0 => 'a.id',
            1 => 'u.name',
            2 => 'a.action',
            3 => 'a.description',
            4 => 'a.created_at',
        ];
        $orderBy = $columns[$orderColumn] ?? 'a.created_at';

        // Base WHERE clause
        $where = "WHERE 1=1";
        $queryParams = [];

        // Apply filters
        if (!empty($filters['user_id'])) {
            $where .= " AND a.user_id = :user_id";
            $queryParams['user_id'] = $filters['user_id'];
        }
        if (!empty($filters['action'])) {
            $where .= " AND a.action = :action";
            $queryParams['action'] = $filters['action'];
        }
        if (!empty($filters['date_from'])) {
            $where .= " AND DATE(a.created_at) >= :date_from";
            $queryParams['date_from'] = $filters['date_from'];
        }
        if (!empty($filters['date_to'])) {
            $where .= " AND DATE(a.created_at) <= :date_to";
            $queryParams['date_to'] = $filters['date_to'];
        }

        // Apply search
        if (!empty($search)) {
            $searchPattern = '%' . $search . '%';
            $where .= " AND (
                a.action LIKE :search1
                OR a.description LIKE :search2
                OR u.name LIKE :search3
            )";
            $queryParams['search1'] = $searchPattern;
            $queryParams['search2'] = $searchPattern;
            $queryParams['search3'] = $searchPattern;
        }

        // Get total count (without filters)
        $totalSql = "SELECT COUNT(*) FROM audit_logs a";
        $totalStmt = $this->db->query($totalSql);
        $totalRecords = (int)$totalStmt->fetchColumn();

        // Get filtered count
        $filteredSql = "SELECT COUNT(*)
                        FROM audit_logs a
                        LEFT JOIN users u ON a.user_id = u.id
                        $where";
        $filteredStmt = $this->db->query($filteredSql, $queryParams);
        $filteredRecords = (int)$filteredStmt->fetchColumn();

        // Get paginated data
        $dataSql = "SELECT a.*, u.name AS user_name
                    FROM audit_logs a
                    LEFT JOIN users u ON a.user_id = u.id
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
     * Get filtered audit logs (for print view)
     */
    public function getFiltered(array $filters = []): array
    {
        $sql = "SELECT a.*, u.name AS user_name
                FROM audit_logs a
                LEFT JOIN users u ON a.user_id = u.id
                WHERE 1=1";
        $params = [];

        if (!empty($filters['user_id'])) {
            $sql .= " AND a.user_id = :user_id";
            $params['user_id'] = $filters['user_id'];
        }
        if (!empty($filters['action'])) {
            $sql .= " AND a.action = :action";
            $params['action'] = $filters['action'];
        }
        if (!empty($filters['date_from'])) {
            $sql .= " AND DATE(a.created_at) >= :date_from";
            $params['date_from'] = $filters['date_from'];
        }
        if (!empty($filters['date_to'])) {
            $sql .= " AND DATE(a.created_at) <= :date_to";
            $params['date_to'] = $filters['date_to'];
        }

        $sql .= " ORDER BY a.created_at DESC";
        return $this->db->query($sql, $params)->fetchAll();
    }

    /**
     * Get distinct action types for filter dropdown
     */
    public function getDistinctActions(): array
    {
        $sql = "SELECT DISTINCT action FROM audit_logs ORDER BY action";
        return $this->db->query($sql)->fetchAll(\PDO::FETCH_COLUMN);
    }
}
