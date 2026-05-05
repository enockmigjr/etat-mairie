<?php
/**
 * Fichier : src/Models/CivilRecord.php
 * Description : CivilRecord.php gère les actes civils
 * --------------------------------------------------
 */
declare(strict_types=1);

namespace App\Models;

class CivilRecord extends BaseModel
{
    protected string $table = 'civil_records';

    /**
     * Trouver un acte avec ses relations
     */
    public function findWithRelations(string $id): ?array
    {
        return $this->db->fetch(
            "SELECT cr.*,
                    a.name AS arrondissement_name, a.code AS arrondissement_code,
                    c.name AS commune_name,
                    du.first_name AS declared_by_first_name, du.last_name AS declared_by_last_name,
                    vu.first_name AS validated_by_first_name, vu.last_name AS validated_by_last_name
             FROM civil_records cr
             JOIN arrondissements a ON a.id = cr.arrondissement_id
             JOIN communes c ON c.id = cr.commune_id
             LEFT JOIN users du ON du.id = cr.declared_by_user_id
             LEFT JOIN users vu ON vu.id = cr.validated_by_user_id
             WHERE cr.id = ?",
            [$id]
        );
    }

    /**
     * Liste paginée des actes avec filtres
     */
    public function findPaginated(
        string $recordType,
        int $limit,
        int $offset,
        ?string $arrondissementId = null,
        ?string $status = null,
        ?string $search = null,
        ?string $dateFrom = null,
        ?string $dateTo = null
    ): array {
        $sql = "SELECT cr.*,
                       a.name AS arrondissement_name,
                       du.first_name AS declared_by_first_name, du.last_name AS declared_by_last_name
                FROM civil_records cr
                JOIN arrondissements a ON a.id = cr.arrondissement_id
                LEFT JOIN users du ON du.id = cr.declared_by_user_id
                WHERE cr.record_type = ?";
        $params = [$recordType];

        if ($arrondissementId !== null) {
            $sql .= " AND cr.arrondissement_id = ?";
            $params[] = $arrondissementId;
        }

        if ($status !== null) {
            $sql .= " AND cr.status = ?";
            $params[] = $status;
        }

        if ($search !== null) {
            $sql .= " AND (cr.record_number LIKE ? OR cr.remarks LIKE ?)";
            $searchParam = "%{$search}%";
            $params[] = $searchParam;
            $params[] = $searchParam;
        }

        if ($dateFrom !== null) {
            $sql .= " AND cr.registration_date >= ?";
            $params[] = $dateFrom;
        }

        if ($dateTo !== null) {
            $sql .= " AND cr.registration_date <= ?";
            $params[] = $dateTo;
        }

        $sql .= " ORDER BY cr.created_at DESC LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;

        return $this->db->fetchAll($sql, $params);
    }

    /**
     * Compter avec filtres
     */
    public function countFiltered(
        string $recordType,
        ?string $arrondissementId = null,
        ?string $status = null,
        ?string $search = null,
        ?string $dateFrom = null,
        ?string $dateTo = null
    ): int {
        $sql = "SELECT COUNT(*) FROM civil_records cr WHERE cr.record_type = ?";
        $params = [$recordType];

        if ($arrondissementId !== null) {
            $sql .= " AND cr.arrondissement_id = ?";
            $params[] = $arrondissementId;
        }

        if ($status !== null) {
            $sql .= " AND cr.status = ?";
            $params[] = $status;
        }

        if ($search !== null) {
            $sql .= " AND (cr.record_number LIKE ? OR cr.remarks LIKE ?)";
            $searchParam = "%{$search}%";
            $params[] = $searchParam;
            $params[] = $searchParam;
        }

        if ($dateFrom !== null) {
            $sql .= " AND cr.registration_date >= ?";
            $params[] = $dateFrom;
        }

        if ($dateTo !== null) {
            $sql .= " AND cr.registration_date <= ?";
            $params[] = $dateTo;
        }

        return (int)$this->db->fetchColumn($sql, $params);
    }

    /**
     * Récupérer les participants d'un acte
     */
    public function getParticipants(string $recordId): array
    {
        return $this->db->fetchAll(
            "SELECT rp.*, p.*
             FROM record_participants rp
             LEFT JOIN persons p ON p.id = rp.person_id
             WHERE rp.record_id = ?
             ORDER BY rp.display_order, rp.role",
            [$recordId]
        );
    }

    /**
     * Recherche globale dans les actes
     */
    public function search(string $query, ?string $arrondissementId = null, ?string $recordType = null, int $limit = 50): array
    {
        $sql = "SELECT cr.*, a.name AS arrondissement_name,
                       br.birth_date, br.birth_place,
                       mr.marriage_date, mr.marriage_place,
                       dr.death_date, dr.death_place
                FROM civil_records cr
                JOIN arrondissements a ON a.id = cr.arrondissement_id
                LEFT JOIN birth_records br ON br.record_id = cr.id AND cr.record_type = 'birth'
                LEFT JOIN marriage_records mr ON mr.record_id = cr.id AND cr.record_type = 'marriage'
                LEFT JOIN death_records dr ON dr.record_id = cr.id AND cr.record_type = 'death'
                WHERE (cr.record_number LIKE ? OR cr.remarks LIKE ?)";

        $searchParam = "%{$query}%";
        $params = [$searchParam, $searchParam];

        if ($arrondissementId !== null) {
            $sql .= " AND cr.arrondissement_id = ?";
            $params[] = $arrondissementId;
        }

        if ($recordType !== null) {
            $sql .= " AND cr.record_type = ?";
            $params[] = $recordType;
        }

        $sql .= " ORDER BY cr.created_at DESC LIMIT ?";
        $params[] = $limit;

        return $this->db->fetchAll($sql, $params);
    }
}
