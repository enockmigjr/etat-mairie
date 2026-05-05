<?php
/**
 * Fichier : src/Models/User.php
 * Description : User.php gère les utilisateurs
 * --------------------------------------------------
 */
declare(strict_types=1);

namespace App\Models;

class User extends BaseModel
{
    protected string $table = 'users';

    /**
     * Trouver un utilisateur par username
     */
    public function findByUsername(string $username): ?array
    {
        return $this->db->fetch(
            "SELECT u.*, r.code AS role_code, r.name AS role_name,
                    a.name AS arrondissement_name, a.code AS arrondissement_code
             FROM users u
             JOIN roles r ON r.id = u.role_id
             LEFT JOIN arrondissements a ON a.id = u.arrondissement_id
             WHERE u.username = ?",
            [$username]
        );
    }

    /**
     * Trouver un utilisateur avec ses relations
     */
    public function findWithRelations(string $id): ?array
    {
        return $this->db->fetch(
            "SELECT u.*, r.code AS role_code, r.name AS role_name,
                    a.name AS arrondissement_name, a.code AS arrondissement_code,
                    c.name AS commune_name
             FROM users u
             JOIN roles r ON r.id = u.role_id
             LEFT JOIN arrondissements a ON a.id = u.arrondissement_id
             LEFT JOIN communes c ON c.id = a.commune_id
             WHERE u.id = ?",
            [$id]
        );
    }

    /**
     * Liste paginée des utilisateurs
     */
    public function findPaginated(int $limit, int $offset, ?string $arrondissementId = null, ?string $roleCode = null): array
    {
        $sql = "SELECT u.*, r.code AS role_code, r.name AS role_name,
                       a.name AS arrondissement_name
                FROM users u
                JOIN roles r ON r.id = u.role_id
                LEFT JOIN arrondissements a ON a.id = u.arrondissement_id
                WHERE 1=1";
        $params = [];

        if ($arrondissementId !== null) {
            $sql .= " AND u.arrondissement_id = ?";
            $params[] = $arrondissementId;
        }

        if ($roleCode !== null) {
            $sql .= " AND r.code = ?";
            $params[] = $roleCode;
        }

        $sql .= " ORDER BY u.created_at DESC LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;

        return $this->db->fetchAll($sql, $params);
    }

    /**
     * Compter les utilisateurs avec filtres
     */
    public function countFiltered(?string $arrondissementId = null, ?string $roleCode = null): int
    {
        $sql = "SELECT COUNT(*) FROM users u JOIN roles r ON r.id = u.role_id WHERE 1=1";
        $params = [];

        if ($arrondissementId !== null) {
            $sql .= " AND u.arrondissement_id = ?";
            $params[] = $arrondissementId;
        }

        if ($roleCode !== null) {
            $sql .= " AND r.code = ?";
            $params[] = $roleCode;
        }

        return (int)$this->db->fetchColumn($sql, $params);
    }

    /**
     * Mettre à jour la date de dernière connexion
     */
    public function updateLastLogin(string $id): void
    {
        $this->db->execute(
            "UPDATE users SET last_login_at = NOW() WHERE id = ?",
            [$id]
        );
    }

    /**
     * Mettre à jour le mot de passe
     */
    public function updatePassword(string $id, string $hash): void
    {
        $this->db->execute(
            "UPDATE users SET password_hash = ?, must_change_password = FALSE WHERE id = ?",
            [$hash, $id]
        );
    }
}
