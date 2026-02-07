<?php
// core/SessionAnalytics.php

namespace Core;

class SessionAnalytics
{
    private $db;

    // Maximum session duration in minutes (8 hours)
    // Sessions exceeding this are likely missing check-outs
    const MAX_SESSION_MINUTES = 480;

    public function __construct(\Database $db)
    {
        $this->db = $db;
    }

    /**
     * Get average session duration for a time period
     * @param string $period 'today', 'week', 'month', or 'custom'
     * @param string|null $dateFrom Start date for custom period
     * @param string|null $dateTo End date for custom period
     * @return float|null Average duration in minutes, or null if no data
     */
    public function getAverageSessionDuration(string $period = 'today', ?string $dateFrom = null, ?string $dateTo = null): ?float
    {
        $dateCondition = $this->getDateCondition($period, $dateFrom, $dateTo);

        $sql = "
            SELECT AVG(duration_minutes) AS avg_duration
            FROM (
                SELECT
                    TIMESTAMPDIFF(MINUTE, l_in.timestamp,
                        (SELECT MIN(l_out.timestamp)
                         FROM logs l_out
                         WHERE l_out.student_id = l_in.student_id
                           AND l_out.type = 'out'
                           AND l_out.timestamp > l_in.timestamp
                           AND DATE(l_out.timestamp) = DATE(l_in.timestamp))
                    ) AS duration_minutes
                FROM logs l_in
                WHERE l_in.type = 'in'
                  AND {$dateCondition['sql']}
                HAVING duration_minutes IS NOT NULL
                   AND duration_minutes > 0
                   AND duration_minutes <= " . self::MAX_SESSION_MINUTES . "
            ) AS sessions
        ";

        $stmt = $this->db->query($sql, $dateCondition['params']);
        $result = $stmt->fetch();

        return $result['avg_duration'] ? (float) $result['avg_duration'] : null;
    }

    /**
     * Get total hours spent by a specific student
     * @param int $studentId Student ID
     * @param string|null $dateFrom Start date filter
     * @param string|null $dateTo End date filter
     * @return float Total hours
     */
    public function getTotalHoursByStudent(int $studentId, ?string $dateFrom = null, ?string $dateTo = null): float
    {
        $params = ['student_id' => $studentId];
        $dateFilter = '';

        if ($dateFrom && $dateTo) {
            $dateFilter = " AND DATE(l_in.timestamp) BETWEEN :date_from AND :date_to";
            $params['date_from'] = $dateFrom;
            $params['date_to'] = $dateTo;
        }

        $sql = "
            SELECT
                COALESCE(SUM(
                    TIMESTAMPDIFF(MINUTE, l_in.timestamp,
                        COALESCE(
                            (SELECT MIN(l_out.timestamp)
                             FROM logs l_out
                             WHERE l_out.student_id = l_in.student_id
                               AND l_out.type = 'out'
                               AND l_out.timestamp > l_in.timestamp
                               AND DATE(l_out.timestamp) = DATE(l_in.timestamp)),
                            DATE_ADD(l_in.timestamp, INTERVAL 120 MINUTE)
                        )
                    )
                ) / 60.0, 0) AS total_hours
            FROM logs l_in
            WHERE l_in.type = 'in'
              AND l_in.student_id = :student_id
              {$dateFilter}
        ";

        $stmt = $this->db->query($sql, $params);
        $result = $stmt->fetch();

        return (float) ($result['total_hours'] ?? 0);
    }

    /**
     * Get session statistics grouped by department
     * @param string $dateFrom Start date
     * @param string $dateTo End date
     * @return array Department stats with session_count, avg_duration, total_hours
     */
    public function getSessionStatsByDepartment(string $dateFrom, string $dateTo): array
    {
        $sql = "
            SELECT
                d.id AS department_id,
                d.name AS department_name,
                COUNT(*) AS session_count,
                AVG(session_data.duration_minutes) AS avg_duration,
                SUM(session_data.duration_minutes) / 60.0 AS total_hours
            FROM (
                SELECT
                    l_in.student_id,
                    TIMESTAMPDIFF(MINUTE, l_in.timestamp,
                        (SELECT MIN(l_out.timestamp)
                         FROM logs l_out
                         WHERE l_out.student_id = l_in.student_id
                           AND l_out.type = 'out'
                           AND l_out.timestamp > l_in.timestamp
                           AND DATE(l_out.timestamp) = DATE(l_in.timestamp))
                    ) AS duration_minutes
                FROM logs l_in
                WHERE l_in.type = 'in'
                  AND DATE(l_in.timestamp) BETWEEN :date_from AND :date_to
                HAVING duration_minutes IS NOT NULL
                   AND duration_minutes > 0
                   AND duration_minutes <= " . self::MAX_SESSION_MINUTES . "
            ) AS session_data
            JOIN students s ON session_data.student_id = s.id
            JOIN departments d ON s.department_id = d.id
            GROUP BY d.id, d.name
            ORDER BY total_hours DESC
        ";

        $stmt = $this->db->query($sql, [
            'date_from' => $dateFrom,
            'date_to' => $dateTo
        ]);

        return $stmt->fetchAll();
    }

    /**
     * Get session statistics grouped by course
     * @param string $dateFrom Start date
     * @param string $dateTo End date
     * @return array Course stats
     */
    public function getSessionStatsByCourse(string $dateFrom, string $dateTo): array
    {
        $sql = "
            SELECT
                c.id AS course_id,
                c.name AS course_name,
                COUNT(*) AS session_count,
                AVG(session_data.duration_minutes) AS avg_duration,
                SUM(session_data.duration_minutes) / 60.0 AS total_hours
            FROM (
                SELECT
                    l_in.student_id,
                    TIMESTAMPDIFF(MINUTE, l_in.timestamp,
                        (SELECT MIN(l_out.timestamp)
                         FROM logs l_out
                         WHERE l_out.student_id = l_in.student_id
                           AND l_out.type = 'out'
                           AND l_out.timestamp > l_in.timestamp
                           AND DATE(l_out.timestamp) = DATE(l_in.timestamp))
                    ) AS duration_minutes
                FROM logs l_in
                WHERE l_in.type = 'in'
                  AND DATE(l_in.timestamp) BETWEEN :date_from AND :date_to
                HAVING duration_minutes IS NOT NULL
                   AND duration_minutes > 0
                   AND duration_minutes <= " . self::MAX_SESSION_MINUTES . "
            ) AS session_data
            JOIN students s ON session_data.student_id = s.id
            JOIN courses c ON s.course_id = c.id
            GROUP BY c.id, c.name
            ORDER BY total_hours DESC
        ";

        $stmt = $this->db->query($sql, [
            'date_from' => $dateFrom,
            'date_to' => $dateTo
        ]);

        return $stmt->fetchAll();
    }

    /**
     * Get top students by total study hours
     * @param int $limit Number of students to return
     * @param string|null $dateFrom Start date
     * @param string|null $dateTo End date
     * @return array Students with total_hours
     */
    public function getTopStudentsByHours(int $limit = 10, ?string $dateFrom = null, ?string $dateTo = null): array
    {
        $params = [];
        $dateFilter = '';

        if ($dateFrom && $dateTo) {
            $dateFilter = " AND DATE(l_in.timestamp) BETWEEN :date_from AND :date_to";
            $params['date_from'] = $dateFrom;
            $params['date_to'] = $dateTo;
        }

        $sql = "
            SELECT
                s.id AS student_id,
                s.firstname,
                s.lastname,
                s.rfid,
                d.name AS department_name,
                c.name AS course_name,
                SUM(
                    TIMESTAMPDIFF(MINUTE, l_in.timestamp,
                        COALESCE(
                            (SELECT MIN(l_out.timestamp)
                             FROM logs l_out
                             WHERE l_out.student_id = l_in.student_id
                               AND l_out.type = 'out'
                               AND l_out.timestamp > l_in.timestamp
                               AND DATE(l_out.timestamp) = DATE(l_in.timestamp)),
                            DATE_ADD(l_in.timestamp, INTERVAL 120 MINUTE)
                        )
                    )
                ) / 60.0 AS total_hours,
                COUNT(*) AS session_count
            FROM logs l_in
            JOIN students s ON l_in.student_id = s.id
            LEFT JOIN departments d ON s.department_id = d.id
            LEFT JOIN courses c ON s.course_id = c.id
            WHERE l_in.type = 'in'
              {$dateFilter}
            GROUP BY s.id, s.firstname, s.lastname, s.rfid, d.name, c.name
            HAVING total_hours > 0
            ORDER BY total_hours DESC
            LIMIT " . (int)$limit;

        $stmt = $this->db->query($sql, $params);
        return $stmt->fetchAll();
    }

    /**
     * Get longest individual sessions
     * @param int $limit Number of sessions to return
     * @param string|null $dateFrom Start date
     * @param string|null $dateTo End date
     * @return array Sessions with duration
     */
    public function getLongestSessions(int $limit = 10, ?string $dateFrom = null, ?string $dateTo = null): array
    {
        $params = [];
        $dateFilter = '';

        if ($dateFrom && $dateTo) {
            $dateFilter = " AND DATE(l_in.timestamp) BETWEEN :date_from AND :date_to";
            $params['date_from'] = $dateFrom;
            $params['date_to'] = $dateTo;
        }

        $sql = "
            SELECT
                s.id AS student_id,
                s.firstname,
                s.lastname,
                s.rfid,
                c.name AS course_name,
                d.name AS department_name,
                l_in.timestamp AS time_in,
                (SELECT MIN(l_out.timestamp)
                 FROM logs l_out
                 WHERE l_out.student_id = l_in.student_id
                   AND l_out.type = 'out'
                   AND l_out.timestamp > l_in.timestamp
                   AND DATE(l_out.timestamp) = DATE(l_in.timestamp)
                ) AS time_out,
                TIMESTAMPDIFF(MINUTE, l_in.timestamp,
                    (SELECT MIN(l_out.timestamp)
                     FROM logs l_out
                     WHERE l_out.student_id = l_in.student_id
                       AND l_out.type = 'out'
                       AND l_out.timestamp > l_in.timestamp
                       AND DATE(l_out.timestamp) = DATE(l_in.timestamp))
                ) AS duration_minutes
            FROM logs l_in
            JOIN students s ON l_in.student_id = s.id
            LEFT JOIN courses c ON s.course_id = c.id
            LEFT JOIN departments d ON s.department_id = d.id
            WHERE l_in.type = 'in'
              {$dateFilter}
            HAVING duration_minutes IS NOT NULL
               AND duration_minutes > 0
               AND duration_minutes <= " . self::MAX_SESSION_MINUTES . "
            ORDER BY duration_minutes DESC
            LIMIT " . (int)$limit;

        $stmt = $this->db->query($sql, $params);
        return $stmt->fetchAll();
    }

    /**
     * Get session duration trend over time
     * @param string $dateFrom Start date
     * @param string $dateTo End date
     * @return array Daily averages with date and avg_duration
     */
    public function getSessionDurationTrend(string $dateFrom, string $dateTo): array
    {
        $sql = "
            SELECT
                DATE(l_in.timestamp) AS date,
                COUNT(*) AS session_count,
                AVG(
                    TIMESTAMPDIFF(MINUTE, l_in.timestamp,
                        (SELECT MIN(l_out.timestamp)
                         FROM logs l_out
                         WHERE l_out.student_id = l_in.student_id
                           AND l_out.type = 'out'
                           AND l_out.timestamp > l_in.timestamp
                           AND DATE(l_out.timestamp) = DATE(l_in.timestamp))
                    )
                ) AS avg_duration_minutes
            FROM logs l_in
            WHERE l_in.type = 'in'
              AND DATE(l_in.timestamp) BETWEEN :date_from AND :date_to
            GROUP BY DATE(l_in.timestamp)
            HAVING avg_duration_minutes IS NOT NULL AND avg_duration_minutes > 0
            ORDER BY date
        ";

        $stmt = $this->db->query($sql, [
            'date_from' => $dateFrom,
            'date_to' => $dateTo
        ]);

        return $stmt->fetchAll();
    }

    /**
     * Get sessions grouped by hour of day
     * @param string $dateFrom Start date
     * @param string $dateTo End date
     * @return array Hours with session count and average duration
     */
    public function getSessionsByHourOfDay(string $dateFrom, string $dateTo): array
    {
        $sql = "
            SELECT
                HOUR(l_in.timestamp) AS hour,
                COUNT(*) AS session_count,
                AVG(
                    TIMESTAMPDIFF(MINUTE, l_in.timestamp,
                        (SELECT MIN(l_out.timestamp)
                         FROM logs l_out
                         WHERE l_out.student_id = l_in.student_id
                           AND l_out.type = 'out'
                           AND l_out.timestamp > l_in.timestamp
                           AND DATE(l_out.timestamp) = DATE(l_in.timestamp))
                    )
                ) AS avg_duration_minutes
            FROM logs l_in
            WHERE l_in.type = 'in'
              AND DATE(l_in.timestamp) BETWEEN :date_from AND :date_to
            GROUP BY HOUR(l_in.timestamp)
            ORDER BY hour
        ";

        $stmt = $this->db->query($sql, [
            'date_from' => $dateFrom,
            'date_to' => $dateTo
        ]);

        return $stmt->fetchAll();
    }

    /**
     * Get total session count for a date range
     * @param string $dateFrom Start date
     * @param string $dateTo End date
     * @return int Total completed sessions
     */
    public function getTotalSessionCount(string $dateFrom, string $dateTo): int
    {
        $sql = "
            SELECT COUNT(*) AS count
            FROM (
                SELECT
                    TIMESTAMPDIFF(MINUTE, l_in.timestamp,
                        (SELECT MIN(l_out.timestamp)
                         FROM logs l_out
                         WHERE l_out.student_id = l_in.student_id
                           AND l_out.type = 'out'
                           AND l_out.timestamp > l_in.timestamp
                           AND DATE(l_out.timestamp) = DATE(l_in.timestamp))
                    ) AS duration_minutes
                FROM logs l_in
                WHERE l_in.type = 'in'
                  AND DATE(l_in.timestamp) BETWEEN :date_from AND :date_to
                HAVING duration_minutes IS NOT NULL
                   AND duration_minutes > 0
                   AND duration_minutes <= " . self::MAX_SESSION_MINUTES . "
            ) AS sessions
        ";

        $stmt = $this->db->query($sql, [
            'date_from' => $dateFrom,
            'date_to' => $dateTo
        ]);
        $result = $stmt->fetch();

        return (int) ($result['count'] ?? 0);
    }

    /**
     * Get total hours for a date range
     * @param string $dateFrom Start date
     * @param string $dateTo End date
     * @return float Total hours
     */
    public function getTotalHours(string $dateFrom, string $dateTo): float
    {
        $sql = "
            SELECT COALESCE(SUM(duration_minutes) / 60.0, 0) AS total_hours
            FROM (
                SELECT
                    TIMESTAMPDIFF(MINUTE, l_in.timestamp,
                        (SELECT MIN(l_out.timestamp)
                         FROM logs l_out
                         WHERE l_out.student_id = l_in.student_id
                           AND l_out.type = 'out'
                           AND l_out.timestamp > l_in.timestamp
                           AND DATE(l_out.timestamp) = DATE(l_in.timestamp))
                    ) AS duration_minutes
                FROM logs l_in
                WHERE l_in.type = 'in'
                  AND DATE(l_in.timestamp) BETWEEN :date_from AND :date_to
                HAVING duration_minutes IS NOT NULL
                   AND duration_minutes > 0
                   AND duration_minutes <= " . self::MAX_SESSION_MINUTES . "
            ) AS sessions
        ";

        $stmt = $this->db->query($sql, [
            'date_from' => $dateFrom,
            'date_to' => $dateTo
        ]);
        $result = $stmt->fetch();

        return (float) ($result['total_hours'] ?? 0);
    }

    /**
     * Get incomplete sessions (check-in without check-out)
     * @param string $dateFrom Start date
     * @param string $dateTo End date
     * @return array Incomplete sessions
     */
    public function getIncompleteSessions(string $dateFrom, string $dateTo): array
    {
        $sql = "
            SELECT
                s.id AS student_id,
                s.firstname,
                s.lastname,
                s.rfid,
                l_in.timestamp AS time_in
            FROM logs l_in
            JOIN students s ON l_in.student_id = s.id
            WHERE l_in.type = 'in'
              AND DATE(l_in.timestamp) BETWEEN :date_from AND :date_to
              AND NOT EXISTS (
                  SELECT 1 FROM logs l_out
                  WHERE l_out.student_id = l_in.student_id
                    AND l_out.type = 'out'
                    AND l_out.timestamp > l_in.timestamp
                    AND DATE(l_out.timestamp) = DATE(l_in.timestamp)
              )
            ORDER BY l_in.timestamp DESC
        ";

        $stmt = $this->db->query($sql, [
            'date_from' => $dateFrom,
            'date_to' => $dateTo
        ]);

        return $stmt->fetchAll();
    }

    /**
     * Helper to build date condition SQL based on period
     */
    private function getDateCondition(string $period, ?string $dateFrom, ?string $dateTo): array
    {
        switch ($period) {
            case 'today':
                return [
                    'sql' => 'DATE(l_in.timestamp) = CURDATE()',
                    'params' => []
                ];
            case 'week':
                return [
                    'sql' => 'l_in.timestamp >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)',
                    'params' => []
                ];
            case 'month':
                return [
                    'sql' => 'l_in.timestamp >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)',
                    'params' => []
                ];
            case 'custom':
            default:
                if ($dateFrom && $dateTo) {
                    return [
                        'sql' => 'DATE(l_in.timestamp) BETWEEN :date_from AND :date_to',
                        'params' => ['date_from' => $dateFrom, 'date_to' => $dateTo]
                    ];
                }
                return [
                    'sql' => 'DATE(l_in.timestamp) = CURDATE()',
                    'params' => []
                ];
        }
    }
}
