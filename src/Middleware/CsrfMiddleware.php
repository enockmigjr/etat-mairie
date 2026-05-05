<?php

/**
 * Fichier : src/Middleware/CsrfMiddleware.php
 * Description : CsrfMiddleware.php gère le CSRF
 * --------------------------------------------------
 */
declare(strict_types=1);

namespace App\Middleware;

use App\Core\App;

/**
 * Protection CSRF — vérifie le token sur les requêtes POST
 */
class CsrfMiddleware
{
    public static function handle(): bool
    {
        $session = App::getInstance()->getSession();
        $token = $_POST['_csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';

        if (!$session->verifyCsrfToken($token)) {
            http_response_code(403);
            $session->flash('error', 'Token de sécurité invalide. Veuillez réessayer.');
            $referer = $_SERVER['HTTP_REFERER'] ?? '/dashboard';
            header("Location: {$referer}");
            exit;
            return false;
        }

        // Régénérer le token après utilisation
        $session->regenerateCsrfToken();

        return true;
    }
}
