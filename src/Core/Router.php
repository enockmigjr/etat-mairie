<?php

/**
 * Fichier : src/Core/Router.php
 * Description : Router.php gère le routage des requêtes vers les contrôleurs
 * --------------------------------------------------
 */
declare(strict_types=1);

namespace App\Core;

use App\Middleware\AuthMiddleware;
use App\Middleware\RoleMiddleware;
use App\Middleware\CsrfMiddleware;

/**
 * Routeur simple — résolution des URL vers les contrôleurs
 */
class Router
{
    private array $routes = [];

    /**
     * Ajouter une route
     */
    public function addRoute(string $method, string $path, array $handler, array $middlewares = []): void
    {
        $this->routes[] = [
            'method'      => strtoupper($method),
            'path'        => $path,
            'handler'     => $handler,
            'middlewares'  => $middlewares,
        ];
    }

    /**
     * Dispatcher la requête vers le bon contrôleur
     */
    public function dispatch(string $method, string $uri): void
    {
        $method = strtoupper($method);

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }

            $params = $this->matchPath($route['path'], $uri);
            if ($params === false) {
                continue;
            }

            // Exécuter les middlewares
            if (!$this->runMiddlewares($route['middlewares'])) {
                return;
            }

            // Instancier le contrôleur et appeler la méthode
            [$controllerClass, $action] = $route['handler'];
            $controller = new $controllerClass();
            call_user_func_array([$controller, $action], $params);
            return;
        }

        // Route non trouvée
        $httpCode = 404;
        $errorDetail = "Aucune route ne correspond à : {$method} {$uri}";
        http_response_code(404);
        require ROOT_PATH . '/templates/errors/error.php';
    }

    /**
     * Vérifier si un chemin correspond à un pattern et extraire les paramètres
     */
    private function matchPath(string $pattern, string $uri): array|false
    {
        // Supprimer les slashes en fin
        $uri = rtrim($uri, '/');
        $pattern = rtrim($pattern, '/');

        if ($uri === '' && $pattern === '') {
            return [];
        }

        // Convertir les {param} en regex
        $regex = preg_replace('/\{([a-zA-Z_]+)\}/', '(?P<$1>[^/]+)', $pattern);
        $regex = '#^' . $regex . '$#';

        if (preg_match($regex, $uri, $matches)) {
            // Ne garder que les paramètres nommés
            $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
            return array_values($params);
        }

        return false;
    }

    /**
     * Exécuter la chaîne de middlewares
     */
    private function runMiddlewares(array $middlewares): bool
    {
        $app = App::getInstance();
        $session = $app->getSession();

        foreach ($middlewares as $middleware) {
            // Middleware avec paramètres (ex: role:admin_mairie,superviseur)
            $parts = explode(':', $middleware, 2);
            $name = $parts[0];
            $params = isset($parts[1]) ? explode(',', $parts[1]) : [];

            switch ($name) {
                case 'auth':
                    if (!AuthMiddleware::handle($session)) {
                        return false;
                    }
                    break;

                case 'role':
                    if (!RoleMiddleware::handle($session, $params)) {
                        return false;
                    }
                    break;

                case 'csrf':
                    if ($_SERVER['REQUEST_METHOD'] !== 'GET' && !CsrfMiddleware::handle()) {
                        return false;
                    }
                    break;
            }
        }

        return true;
    }

    /**
     * Générer une URL pour une route donnée
     */
    public function url(string $path, array $params = []): string
    {
        $url = $path;
        foreach ($params as $key => $value) {
            $url = str_replace('{' . $key . '}', (string)$value, $url);
        }
        return $url;
    }
}
