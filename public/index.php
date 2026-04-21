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

// Initialiser l'application
$app = new App\Core\App($config);
$app->run();
