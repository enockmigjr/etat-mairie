<?php
/**
 * Fichier : src/Controllers/AuthController.php
 * Description : AuthController.php gère l'authentification des utilisateurs
 * --------------------------------------------------
 */
declare(strict_types=1);
namespace App\Controllers;

use App\Core\Controller;
use App\Services\AuthService;

class AuthController extends Controller
{
    private AuthService $authService;

    public function __construct()
    {
        parent::__construct();
        $this->authService = new AuthService();
    }

    public function loginForm(): void
    {
        if ($this->session->isAuthenticated()) {
            $this->redirect('/dashboard');
        }
        $this->render('auth/login', [], 'auth');
    }

    public function login(): void
    {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($username) || empty($password)) {
            $this->session->flash('error', 'Veuillez remplir tous les champs.');
            $this->redirect('/login');
            return;
        }

        $user = $this->authService->attempt($username, $password);

        if ($user === false) {
            $this->session->flash('error', 'Identifiants incorrects ou compte inactif.');
            $this->redirect('/login');
            return;
        }

        $this->session->regenerate();
        $this->session->setUser($user);

        if (!empty($user['must_change_password'])) {
            $this->redirect('/change-password');
            return;
        }

        $this->session->flash('success', 'Bienvenue, ' . htmlspecialchars($user['first_name']) . ' !');
        $this->redirect('/dashboard');
    }

    public function logout(): void
    {
        $userId = $this->session->getUserId();
        if ($userId) {
            try {
                $auditService = new \App\Services\AuditService();
                $auditService->log($userId, 'logout', 'user', $userId);
            } catch (\Exception $e) {
                // On ignore l'erreur si l'ID de session est invalide après migration
            }
        }
        $this->session->destroy();
        session_start();
        $this->session->flash('success', 'Vous avez été déconnecté avec succès.');
        $this->redirect('/login');
    }

    public function changePasswordForm(): void
    {
        $this->render('auth/change-password');
    }

    public function changePassword(): void
    {
        $current = $_POST['current_password'] ?? '';
        $new = $_POST['new_password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        if ($new !== $confirm) {
            $this->session->flash('error', 'Les mots de passe ne correspondent pas.');
            $this->redirect('/change-password');
            return;
        }

        $errors = $this->authService->validatePassword($new);
        if (!empty($errors)) {
            $this->session->flash('error', implode(' ', $errors));
            $this->redirect('/change-password');
            return;
        }

        $userId = $this->session->getUserId();
        if (!$this->authService->changePassword($userId, $current, $new)) {
            $this->session->flash('error', 'Le mot de passe actuel est incorrect.');
            $this->redirect('/change-password');
            return;
        }

        // Mettre à jour la session
        $user = $this->session->getUser();
        $user['must_change_password'] = false;
        $this->session->setUser($user);

        $this->session->flash('success', 'Mot de passe modifié avec succès.');
        $this->redirect('/dashboard');
    }
}
