<?php
/**
 * Fichier : src/Models/AuditLog.php
 * Description : AuditLog.php gère le journal d'audit
 * --------------------------------------------------
 */
declare(strict_types=1);

namespace App\Models;

class AuditLog extends BaseModel
{
    protected string $table = 'audit_logs';

    /**
     * Liste paginée des logs d'audit
     */
    public function findPaginated(
        int $limit,
        int $offset,
        ?string $userId = null,
        ?string $action = null,
        ?string $entityType = null,
        ?string $dateFrom = null,
        ?string $dateTo = null
    ): array {
        $sql = "SELECT al.*, u.username, u.first_name, u.last_name,
                       a.name AS arrondissement_name
                FROM audit_logs al
                LEFT JOIN users u ON u.id = al.user_id
                LEFT JOIN arrondissements a ON a.id = al.arrondissement_id
                WHERE 1=1";
        $params = [];

        if ($userId !== null) {
            $sql .= " AND al.user_id = ?";
            $params[] = $userId;
        }

        if ($action !== null) {
            $sql .= " AND al.action = ?";
            $params[] = $action;
        }

        if ($entityType !== null) {
            $sql .= " AND al.entity_type = ?";
            $params[] = $entityType;
        }

        if ($dateFrom !== null) {
            $sql .= " AND al.created_at >= ?";
            $params[] = $dateFrom;
        }

        if ($dateTo !== null) {
            $sql .= " AND al.created_at <= ?";
            $params[] = $dateTo . ' 23:59:59';
        }

        $sql .= " ORDER BY al.created_at DESC LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;

        return $this->db->fetchAll($sql, $params);
    }

    /**
     * Compter avec filtres
     */
    public function countFiltered(
        ?string $userId = null,
        ?string $action = null,
        ?string $entityType = null,
        ?string $dateFrom = null,
        ?string $dateTo = null
    ): int {
        $sql = "SELECT COUNT(*) FROM audit_logs al WHERE 1=1";
        $params = [];

        if ($userId !== null) {
            $sql .= " AND al.user_id = ?";
            $params[] = $userId;
        }

        if ($action !== null) {
            $sql .= " AND al.action = ?";
            $params[] = $action;
        }

        if ($entityType !== null) {
            $sql .= " AND al.entity_type = ?";
            $params[] = $entityType;
        }

        if ($dateFrom !== null) {
            $sql .= " AND al.created_at >= ?";
            $params[] = $dateFrom;
        }

        if ($dateTo !== null) {
            $sql .= " AND al.created_at <= ?";
            $params[] = $dateTo . ' 23:59:59';
        }

        return (int)$this->db->fetchColumn($sql, $params);
    }
}
