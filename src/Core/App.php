<?php

declare(strict_types=1);

namespace App\Core;

use Monolog\Logger;
use Monolog\Handler\RotatingFileHandler;
use Monolog\Level;

/**
 * Classe principale de l'application
 */
class App
{
    private static ?self $instance = null;
    private array $config;
    private Router $router;
    private Database $db;
    private Session $session;
    private Logger $logger;

    public function __construct(array $config)
    {
        $this->config = $config;
        self::$instance = $this;

        // Initialiser le logger
        $this->logger = new Logger('etat_civil');
        $level = Level::fromName(ucfirst($config['log']['level'] ?? 'warning'));
        $this->logger->pushHandler(
            new RotatingFileHandler($config['log']['path'], 30, $level)
        );

        // Initialiser la base de données
        $this->db = Database::getInstance($config['database']);

        // Initialiser la session
        $this->session = new Session($config['session']);

        // Initialiser le routeur
        $this->router = new Router();
    }

    public static function getInstance(): self
    {
        return self::$instance;
    }

    public function run(): void
    {
        try {
            // Charger les routes
            $routes = require ROOT_PATH . '/config/routes.php';
            foreach ($routes as $route) {
                $this->router->addRoute($route[0], $route[1], $route[2], $route[3] ?? []);
            }

            // Résoudre et exécuter la route
            $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
            $method = $_SERVER['REQUEST_METHOD'];

            $this->router->dispatch($method, $uri);
        } catch (\Throwable $e) {
            $this->logger->error($e->getMessage(), [
                'file'  => $e->getFile(),
                'line'  => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);

            if ($this->config['debug']) {
                echo '<h1>Erreur</h1>';
                echo '<p>' . htmlspecialchars($e->getMessage()) . '</p>';
                echo '<pre>' . htmlspecialchars($e->getTraceAsString()) . '</pre>';
            } else {
                http_response_code(500);
                echo '<h1>Erreur interne du serveur</h1>';
                echo '<p>Une erreur est survenue. Veuillez réessayer plus tard.</p>';
            }
        }
    }

    public function getConfig(string $key = null): mixed
    {
        if ($key === null) {
            return $this->config;
        }

        $keys = explode('.', $key);
        $value = $this->config;
        foreach ($keys as $k) {
            if (!isset($value[$k])) {
                return null;
            }
            $value = $value[$k];
        }
        return $value;
    }

    public function getDb(): Database
    {
        return $this->db;
    }

    public function getSession(): Session
    {
        return $this->session;
    }

    public function getLogger(): Logger
    {
        return $this->logger;
    }

    public function getRouter(): Router
    {
        return $this->router;
    }
}
