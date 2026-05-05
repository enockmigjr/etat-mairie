<?php

/**
 * Fichier : src/Core/Controller.php
 * Description : Controller.php gère les contrôleurs
 * --------------------------------------------------
 */
declare(strict_types=1);

namespace App\Core;

/**
 * Classe de base pour tous les contrôleurs
 */
abstract class Controller
{
    protected Database $db;
    protected Session $session;
    protected array $config;

    public function __construct()
    {
        $app = App::getInstance();
        $this->db = $app->getDb();
        $this->session = $app->getSession();
        $this->config = $app->getConfig();
    }

    /**
     * Rendre une vue avec un layout
     */
    protected function render(string $view, array $data = [], string $layout = 'app'): void
    {
        // Variables toujours disponibles dans les vues
        $data['session'] = $this->session;
        $data['user'] = $this->session->getUser();
        $data['flashes'] = $this->session->getFlashes();
        $data['csrf_token'] = $this->session->getCsrfToken();
        $data['config'] = $this->config;

        // Extraire les variables pour les rendre accessibles
        extract($data);

        // Capturer le contenu de la vue
        ob_start();
        $viewPath = ROOT_PATH . '/templates/' . str_replace('.', '/', $view) . '.php';
        if (!file_exists($viewPath)) {
            throw new \RuntimeException("Vue introuvable : {$viewPath}");
        }
        require $viewPath;
        $content = ob_get_clean();

        // Rendre dans le layout
        $layoutPath = ROOT_PATH . '/templates/layouts/' . $layout . '.php';
        if (!file_exists($layoutPath)) {
            throw new \RuntimeException("Layout introuvable : {$layoutPath}");
        }
        require $layoutPath;
    }

    /**
     * Rediriger vers une URL
     */
    protected function redirect(string $url, int $code = 302): void
    {
        header("Location: {$url}", true, $code);
        exit;
    }

    /**
     * Rediriger avec un message flash
     */
    protected function redirectWithFlash(string $url, string $type, string $message): void
    {
        $this->session->flash($type, $message);
        $this->redirect($url);
    }

    /**
     * Réponse JSON
     */
    protected function json(array $data, int $code = 200): void
    {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    /**
     * Obtenir l'ID de l'arrondissement courant pour le filtrage
     * Les admins mairie n'ont pas de filtre (retourne null)
     */
    protected function getCurrentArrondissementId(): ?string
    {
        if ($this->session->isAdminMairie()) {
            return null; // Accès à tout
        }
        return $this->session->getUserArrondissementId();
    }

    /**
     * Vérifier qu'un enregistrement appartient à l'arrondissement de l'utilisateur
     */
    protected function assertArrondissementAccess(string $arrondissementId): void
    {
        if ($this->session->isAdminMairie()) {
            return; // Admin mairie a accès à tout
        }

        $userArrondId = $this->session->getUserArrondissementId();
        if ($userArrondId !== $arrondissementId) {
            $this->session->flash('error', 'Vous n\'avez pas accès à cet arrondissement.');
            $this->redirect('/dashboard');
        }
    }

    /**
     * Récupérer et valider les données POST
     */
    protected function getPostData(array $fields): array
    {
        $data = [];
        foreach ($fields as $field) {
            $value = $_POST[$field] ?? null;
            if (is_string($value)) {
                $value = trim($value);
                if ($value === '') {
                    $value = null;
                }
            }
            $data[$field] = $value;
        }
        return $data;
    }

    /**
     * Pagination helper
     */
    protected function paginate(int $total, int $page, int $perPage = 20): array
    {
        $totalPages = max(1, (int)ceil($total / $perPage));
        $page = max(1, min($page, $totalPages));
        $offset = ($page - 1) * $perPage;

        return [
            'total'       => $total,
            'per_page'    => $perPage,
            'current_page'=> $page,
            'total_pages' => $totalPages,
            'offset'      => $offset,
            'has_prev'    => $page > 1,
            'has_next'    => $page < $totalPages,
        ];
    }

    /**
     * Générer un UUID v4
     */
    protected function generateUuid(): string
    {
        $data = random_bytes(16);
        $data[6] = chr(ord($data[6]) & 0x0f | 0x40);
        $data[8] = chr(ord($data[8]) & 0x3f | 0x80);
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }
}
