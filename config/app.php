<?php
/**
 * Configuration générale de l'application
 */

return [
    'name'    => $_ENV['APP_NAME'] ?? 'État Civil Cotonou',
    'env'     => $_ENV['APP_ENV'] ?? 'production',
    'url'     => $_ENV['APP_URL'] ?? 'http://localhost:8000',
    'key'     => $_ENV['APP_KEY'] ?? '',
    'debug'   => ($_ENV['APP_ENV'] ?? 'production') === 'local',

    'database' => [
        'host'     => $_ENV['DB_HOST'] ?? '127.0.0.1',
        'port'     => (int)($_ENV['DB_PORT'] ?? 3306),
        'name'     => $_ENV['DB_NAME'] ?? 'etat_civil',
        'user'     => $_ENV['DB_USER'] ?? 'root',
        'password' => $_ENV['DB_PASS'] ?? '',
        'charset'  => 'utf8mb4',
    ],

    'session' => [
        'lifetime' => (int)($_ENV['SESSION_LIFETIME'] ?? 120),
        'secure'   => filter_var($_ENV['SESSION_SECURE'] ?? false, FILTER_VALIDATE_BOOLEAN),
    ],

    'log' => [
        'level' => $_ENV['LOG_LEVEL'] ?? 'warning',
        'path'  => ROOT_PATH . '/storage/logs/app.log',
    ],

    'pdf' => [
        'output_path' => ROOT_PATH . '/storage/pdfs',
    ],

    'backup' => [
        'enabled' => filter_var($_ENV['BACKUP_ENABLED'] ?? false, FILTER_VALIDATE_BOOLEAN),
        'path'    => ROOT_PATH . '/' . ($_ENV['BACKUP_PATH'] ?? 'storage/backups'),
    ],

    'items_per_page' => 20,
];
