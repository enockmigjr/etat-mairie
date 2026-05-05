<?php

/**
 * Fichier : src/Core/HttpException.php
 * Description : HttpException.php gère les exceptions HTTP
 * 
 */
declare(strict_types=1);

namespace App\Core;

/**
 * Exception HTTP avec code de statut
 * Permet de lever des erreurs 403, 404, 500, etc.
 */
class HttpException extends \RuntimeException
{
    private int $httpCode;

    public function __construct(int $httpCode, string $message = '', ?\Throwable $previous = null)
    {
        $defaultMessages = [
            400 => 'Requête invalide',
            401 => 'Authentification requise',
            403 => 'Accès refusé',
            404 => 'Page introuvable',
            405 => 'Méthode non autorisée',
            409 => 'Conflit de données',
            422 => 'Données invalides',
            429 => 'Trop de requêtes',
            500 => 'Erreur interne du serveur',
            503 => 'Service temporairement indisponible',
        ];

        $this->httpCode = $httpCode;
        $message = $message ?: ($defaultMessages[$httpCode] ?? 'Erreur');

        parent::__construct($message, $httpCode, $previous);
    }

    public function getHttpCode(): int
    {
        return $this->httpCode;
    }
}
