<?php
/**
 * Fichier : src/Models/Person.php
 * Description : Person.php gère les personnes
 * --------------------------------------------------
 */
declare(strict_types=1);

namespace App\Models;

class Person extends BaseModel
{
    protected string $table = 'persons';

    /**
     * Rechercher une personne par nom
     */
    public function searchByName(string $query, int $limit = 10): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM persons
             WHERE last_name LIKE ? OR first_names LIKE ?
             ORDER BY last_name, first_names LIMIT ?",
            ["%{$query}%", "%{$query}%", $limit]
        );
    }

    /**
     * Trouver par NPI
     */
    public function findByNpi(string $npi): ?array
    {
        return $this->db->fetch("SELECT * FROM persons WHERE npi = ?", [$npi]);
    }

    /**
     * Créer ou mettre à jour une personne
     */
    public function createOrUpdate(array $data): string
    {
        // Chercher par NPI ou identité nationale d'abord
        if (!empty($data['npi'])) {
            $existing = $this->findByNpi($data['npi']);
            if ($existing) {
                $this->update($existing['id'], $data);
                return $existing['id'];
            }
        }

        return $this->create($data);
    }
}
