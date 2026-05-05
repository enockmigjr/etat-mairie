<?php
/**
 * Fichier : src/Services/AuthService.php
 * Description : AuthService.php gère l'authentification
 * --------------------------------------------------
 */
declare(strict_types=1);

namespace App\Services;

use App\Core\App;
use App\Models\User;

/**
 * Service d'authentification
 */
class AuthService
{
    private User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    /**
     * Tenter une connexion
     */
    public function attempt(string $username, string $password): array|false
    {
        $user = $this->userModel->findByUsername($username);

        if (!$user) {
            return false;
        }

        // Vérifier le statut
        if ($user['status'] !== 'active') {
            return false;
        }

        // Vérifier le mot de passe
        if (!password_verify($password, $user['password_hash'])) {
            $this->logAudit(null, 'login', 'user', $user['id'], 'Échec de connexion');
            return false;
        }

        // Mettre à jour la date de dernière connexion
        $this->userModel->updateLastLogin($user['id']);

        // Logger la connexion
        $this->logAudit($user['id'], 'login', 'user', $user['id']);

        // Retourner les données utilisateur (sans le hash)
        unset($user['password_hash']);
        return $user;
    }

    /**
     * Hasher un mot de passe
     */
    public function hashPassword(string $password): string
    {
        return password_hash($password, PASSWORD_ARGON2ID, [
            'memory_cost' => 65536,
            'time_cost'   => 4,
            'threads'     => 3,
        ]);
    }

    /**
     * Changer le mot de passe
     */
    public function changePassword(string $userId, string $currentPassword, string $newPassword): bool
    {
        $user = $this->userModel->find($userId);
        if (!$user) {
            return false;
        }

        if (!password_verify($currentPassword, $user['password_hash'])) {
            return false;
        }

        $hash = $this->hashPassword($newPassword);
        $this->userModel->updatePassword($userId, $hash);

        $this->logAudit($userId, 'update', 'user', $userId);

        return true;
    }

    /**
     * Valider la complexité du mot de passe
     */
    public function validatePassword(string $password): array
    {
        $errors = [];

        if (strlen($password) < 8) {
            $errors[] = 'Le mot de passe doit contenir au moins 8 caractères.';
        }
        if (!preg_match('/[A-Z]/', $password)) {
            $errors[] = 'Le mot de passe doit contenir au moins une majuscule.';
        }
        if (!preg_match('/[a-z]/', $password)) {
            $errors[] = 'Le mot de passe doit contenir au moins une minuscule.';
        }
        if (!preg_match('/[0-9]/', $password)) {
            $errors[] = 'Le mot de passe doit contenir au moins un chiffre.';
        }
        if (!preg_match('/[^A-Za-z0-9]/', $password)) {
            $errors[] = 'Le mot de passe doit contenir au moins un caractère spécial.';
        }

        return $errors;
    }

    private function logAudit(?string $userId, string $action, string $entityType, string $entityId, ?string $detail = null): void
    {
        try {
            $auditService = new AuditService();
            $auditService->log($userId, $action, $entityType, $entityId, null, $detail ? ['detail' => $detail] : null);
        } catch (\Throwable) {
            // Ne pas bloquer le login si l'audit échoue
        }
    }
}
