<?php
/**
 * Front Controller — Point d'entrée unique de l'application
 * État Civil — Mairie de Cotonou
 */

declare(strict_types=1);

// Définir le chemin racine du projet
define('ROOT_PATH', dirname(__DIR__));
define('PUBLIC_PATH', __DIR__);

// Charger l'autoloader Composer
require ROOT_PATH . '/vendor/autoload.php';

// Charger les variables d'environnement
$dotenv = Dotenv\Dotenv::createImmutable(ROOT_PATH);
$dotenv->load();

// Charger la configuration
$config = require ROOT_PATH . '/config/app.php';

// ── Gestion globale des erreurs ────────────────────────────
// Convertir les erreurs PHP en exceptions
set_error_handler(function (int $severity, string $message, string $file, int $line): bool {
    if (!(error_reporting() & $severity)) {
        return false;
    }
    throw new \ErrorException($message, 0, $severity, $file, $line);
});

// Gestionnaire d'exceptions non capturées
set_exception_handler(function (\Throwable $e): void {
    // Nettoyer tout buffer de sortie en cours
    while (ob_get_level() > 0) {
        ob_end_clean();
    }

    // Logger l'erreur
    error_log(sprintf(
        "[%s] %s in %s:%d\nStack trace:\n%s",
        date('Y-m-d H:i:s'),
        $e->getMessage(),
        $e->getFile(),
        $e->getLine(),
        $e->getTraceAsString()
    ));

    // Déterminer le code HTTP
    $httpCode = 500;
    if ($e instanceof \App\Core\HttpException) {
        $httpCode = $e->getHttpCode();
    }

    // Envoyer le code HTTP approprié
    if (!headers_sent()) {
        http_response_code($httpCode);
    }

    // Afficher la page d'erreur
    $errorDetail = $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine();
    require ROOT_PATH . '/templates/errors/error.php';
    exit;
});

// ── Lancement de l'application ─────────────────────────────
$app = new App\Core\App($config);
$app->run();
