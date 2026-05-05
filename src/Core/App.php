<?php
/**
 * Fichier : src/Core/App.php
 * Description : App.php gère l'application
 * --------------------------------------------------
 */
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

            // Nettoyer les buffers de sortie
            while (ob_get_level() > 0) {
                ob_end_clean();
            }

            // Déterminer le code HTTP
            $httpCode = 500;
            if ($e instanceof HttpException) {
                $httpCode = $e->getHttpCode();
            }

            http_response_code($httpCode);

            // Préparer le détail pour le mode debug
            $errorDetail = $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine();

            // Charger la page d'erreur unifiée
            require ROOT_PATH . '/templates/errors/error.php';
        }
    }

    public function getConfig(?string $key = null): mixed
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
