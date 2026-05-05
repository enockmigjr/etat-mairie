<?php

/**
 * Fichier : src/Middleware/RoleMiddleware.php
 * Description : RoleMiddleware.php gère les rôles
 * --------------------------------------------------
 */
declare(strict_types=1);

namespace App\Middleware;

use App\Core\Session;

/**
 * Vérifie que l'utilisateur a le bon rôle
 */
class RoleMiddleware
{
    public static function handle(Session $session, array $allowedRoles): bool
    {
        $userRole = $session->getUserRole();

        if (!in_array($userRole, $allowedRoles, true)) {
            http_response_code(403);
            $session->flash('error', 'Vous n\'avez pas les permissions nécessaires pour accéder à cette page.');
            header('Location: /dashboard');
            exit;
            return false;
        }

        return true;
    }
}
