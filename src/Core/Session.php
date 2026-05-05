<?php

/**
 * Fichier : src/Core/Session.php
 * Description : Session.php gère les sessions
 * --------------------------------------------------
 */
declare(strict_types=1);

namespace App\Core;

/**
 * Gestion sécurisée des sessions
 */
class Session
{
    public function __construct(array $config = [])
    {
        if (session_status() === PHP_SESSION_NONE) {
            ini_set('session.cookie_httponly', '1');
            ini_set('session.cookie_samesite', 'Strict');
            ini_set('session.use_strict_mode', '1');
            ini_set('session.use_only_cookies', '1');

            if (!empty($config['secure'])) {
                ini_set('session.cookie_secure', '1');
            }

            $lifetime = ($config['lifetime'] ?? 120) * 60;
            ini_set('session.gc_maxlifetime', (string)$lifetime);
            session_set_cookie_params($lifetime);

            session_start();
        }
    }

    /**
     * Régénérer l'ID de session (après login)
     */
    public function regenerate(): void
    {
        session_regenerate_id(true);
    }

    /**
     * Détruire la session
     */
    public function destroy(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }
        session_destroy();
    }

    public function set(string $key, mixed $value): void
    {
        $_SESSION[$key] = $value;
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return $_SESSION[$key] ?? $default;
    }

    public function has(string $key): bool
    {
        return isset($_SESSION[$key]);
    }

    public function remove(string $key): void
    {
        unset($_SESSION[$key]);
    }

    // ── Utilisateur authentifié ────────────────────────────────

    public function setUser(array $user): void
    {
        $this->set('user', $user);
    }

    public function getUser(): ?array
    {
        return $this->get('user');
    }

    public function isAuthenticated(): bool
    {
        return $this->has('user');
    }

    public function getUserId(): ?string
    {
        return (string)($this->getUser()['id'] ?? null) ?: null;
    }

    public function getUserRole(): ?string
    {
        return $this->getUser()['role_code'] ?? null;
    }

    public function getUserArrondissementId(): ?string
    {
        return (string)($this->getUser()['arrondissement_id'] ?? null) ?: null;
    }

    public function isAdminMairie(): bool
    {
        return $this->getUserRole() === 'admin_mairie';
    }

    public function isAdminArrondissement(): bool
    {
        return $this->getUserRole() === 'admin_arrondissement';
    }

    public function isSuperviseur(): bool
    {
        return $this->getUserRole() === 'superviseur';
    }

    public function isAnalytics(): bool
    {
        return $this->getUserRole() === 'analytics';
    }

    /**
     * Peut écrire des données (CRUD)
     */
    public function canWrite(): bool
    {
        return in_array($this->getUserRole(), ['admin_mairie', 'admin_arrondissement', 'superviseur']);
    }

    /**
     * Peut voir les statistiques (exclut les superviseurs)
     */
    public function canSeeStats(): bool
    {
        return in_array($this->getUserRole(), ['admin_mairie', 'admin_arrondissement', 'analytics']);
    }

    // ── Messages flash ────────────────────────────────────────

    public function flash(string $type, string $message): void
    {
        $_SESSION['_flash'][] = ['type' => $type, 'message' => $message];
    }

    public function getFlashes(): array
    {
        $flashes = $_SESSION['_flash'] ?? [];
        unset($_SESSION['_flash']);
        return $flashes;
    }

    // ── Token CSRF ────────────────────────────────────────────

    public function getCsrfToken(): string
    {
        if (!$this->has('_csrf_token')) {
            $this->set('_csrf_token', bin2hex(random_bytes(32)));
        }
        return $this->get('_csrf_token');
    }

    public function verifyCsrfToken(string $token): bool
    {
        return hash_equals($this->getCsrfToken(), $token);
    }

    public function regenerateCsrfToken(): void
    {
        $this->set('_csrf_token', bin2hex(random_bytes(32)));
    }
}
