<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Session;

/**
 * Vérifie que l'utilisateur est authentifié
 */
class AuthMiddleware
{
    public static function handle(Session $session): bool
    {
        if (!$session->isAuthenticated()) {
            $session->flash('error', 'Veuillez vous connecter pour accéder à cette page.');
            header('Location: /login');
            exit;
            return false;
        }

        // Vérifier si l'utilisateur doit changer son mot de passe
        $user = $session->getUser();
        if (!empty($user['must_change_password'])) {
            $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
            if ($uri !== '/change-password' && $uri !== '/logout') {
                header('Location: /change-password');
                exit;
                return false;
            }
        }

        return true;
    }
}
