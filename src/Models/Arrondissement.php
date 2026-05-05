<?php
/**
 * Fichier : src/Models/Arrondissement.php
 * Description : Arrondissement.php gère les arrondissements
 * --------------------------------------------------
 */
declare(strict_types=1);

namespace App\Models;

class Arrondissement extends BaseModel
{
    protected string $table = 'arrondissements';

    /**
     * Trouver un arrondissement par ID avec sa commune
     */
    public function find(string $id): ?array
    {
        return $this->db->fetch(
            "SELECT a.*, c.name AS commune_name 
             FROM arrondissements a
             JOIN communes c ON c.id = a.commune_id
             WHERE a.id = ?",
            [$id]
        );
    }

    /**
     * Liste de tous les arrondissements actifs
     */
    public function getAllActive(): array
    {
        return $this->db->fetchAll(
            "SELECT a.*, c.name AS commune_name 
             FROM arrondissements a
             JOIN communes c ON c.id = a.commune_id
             WHERE a.status = 'active'
             ORDER BY c.name, a.name"
        );
    }

    /**
     * Liste par commune
     */
    public function findByCommune(string $communeId): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM arrondissements WHERE commune_id = ? AND status = 'active' ORDER BY name",
            [$communeId]
        );
    }
}
