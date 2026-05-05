<?php
/**
 * Fichier : src/Models/Role.php
 * Description : Role.php gère les rôles
 * --------------------------------------------------
 */
declare(strict_types=1);

namespace App\Models;

class Role extends BaseModel
{
    protected string $table = 'roles';

    public function findByCode(string $code): ?array
    {
        return $this->db->fetch("SELECT * FROM roles WHERE code = ?", [$code]);
    }

    public function getAll(): array
    {
        return $this->db->fetchAll("SELECT * FROM roles ORDER BY id");
    }
}
