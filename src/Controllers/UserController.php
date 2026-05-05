<?php
/**
 * Fichier : src/Controllers/UserController.php
 * Description : UserController.php gère les utilisateurs
 * --------------------------------------------------
 */
declare(strict_types=1);
namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;
use App\Models\Role;
use App\Models\Arrondissement;
use App\Services\AuthService;
use App\Services\AuditService;

class UserController extends Controller
{
    private User $userModel;

    public function __construct()
    {
        parent::__construct();
        $this->userModel = new User();
    }

    public function index(): void
    {
        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = $this->config['items_per_page'] ?? 20;
        $arrondId = !empty($_GET['arrondissement_id']) ? $_GET['arrondissement_id'] : null;
        $roleCode = !empty($_GET['role']) ? $_GET['role'] : null;

        $total = $this->userModel->countFiltered($arrondId, $roleCode);
        $pagination = $this->paginate($total, $page, $perPage);
        $users = $this->userModel->findPaginated($perPage, $pagination['offset'], $arrondId, $roleCode);

        $arrondModel = new Arrondissement();
        $arrondissements = $arrondModel->getAllActive();
        $roles = (new Role())->getAll();

        // Construire le query string pour la pagination
        $queryParams = array_filter([
            'arrondissement_id' => $arrondId,
            'role' => $roleCode,
        ], fn($v) => $v !== null && $v !== '');

        $this->render('users/index', [
            'users' => $users, 'pagination' => $pagination,
            'arrondissements' => $arrondissements, 'roles' => $roles,
            'filters' => compact('arrondId', 'roleCode'),
            'queryString' => http_build_query($queryParams),
            'pageTitle' => 'Gestion des Utilisateurs',
        ]);
    }

    public function create(): void
    {
        $arrondissements = (new Arrondissement())->getAllActive();
        $roles = (new Role())->getAll();

        $this->render('users/create', [
            'arrondissements' => $arrondissements, 'roles' => $roles,
            'pageTitle' => 'Nouvel Utilisateur',
        ]);
    }

    public function store(): void
    {
        $authService = new AuthService();

        // Validation
        $errors = [];
        if (empty($_POST['username'])) $errors[] = 'Le nom d\'utilisateur est requis.';
        if (empty($_POST['first_name'])) $errors[] = 'Le prénom est requis.';
        if (empty($_POST['last_name'])) $errors[] = 'Le nom est requis.';
        if (empty($_POST['password'])) $errors[] = 'Le mot de passe est requis.';
        if (empty($_POST['role_id'])) $errors[] = 'Le rôle est requis.';

        if (!empty($_POST['password'])) {
            $pwdErrors = $authService->validatePassword($_POST['password']);
            $errors = array_merge($errors, $pwdErrors);
        }

        // Vérifier que le rôle nécessite un arrondissement
        if (!empty($_POST['role_id'])) {
            $role = (new Role())->find($_POST['role_id']);
            if ($role && $role['code'] !== 'admin_mairie' && empty($_POST['arrondissement_id'])) {
                $errors[] = 'L\'arrondissement est requis pour ce rôle.';
            }
        }

        if (!empty($errors)) {
            $this->session->flash('error', implode('<br>', $errors));
            $this->redirect('/users/create');
            return;
        }

        try {
            $userId = $this->userModel->create([
                'role_id' => $_POST['role_id'],
                'arrondissement_id' => !empty($_POST['arrondissement_id']) ? $_POST['arrondissement_id'] : null,
                'username' => trim($_POST['username']),
                'email' => !empty($_POST['email']) ? trim($_POST['email']) : null,
                'phone' => !empty($_POST['phone']) ? trim($_POST['phone']) : null,
                'first_name' => trim($_POST['first_name']),
                'last_name' => trim($_POST['last_name']),
                'password_hash' => $authService->hashPassword($_POST['password']),
                'status' => 'active',
                'must_change_password' => true,
                'created_by' => $this->session->getUserId(),
            ]);

            (new AuditService())->log($this->session->getUserId(), 'create', 'user', $userId);
            $this->redirectWithFlash('/users', 'success', 'Utilisateur créé avec succès.');
        } catch (\Throwable $e) {
            $this->redirectWithFlash('/users/create', 'error', 'Erreur : ' . $e->getMessage());
        }
    }

    public function edit(string $id): void
    {
        $user = $this->userModel->findWithRelations($id);
        if (!$user) { $this->redirectWithFlash('/users', 'error', 'Utilisateur introuvable.'); return; }

        $arrondissements = (new Arrondissement())->getAllActive();
        $roles = (new Role())->getAll();

        $this->render('users/edit', [
            'editUser' => $user, 'arrondissements' => $arrondissements, 'roles' => $roles,
            'pageTitle' => 'Modifier — ' . $user['first_name'] . ' ' . $user['last_name'],
        ]);
    }

    public function update(string $id): void
    {
        $user = $this->userModel->find($id);
        if (!$user) { $this->redirectWithFlash('/users', 'error', 'Utilisateur introuvable.'); return; }

        $data = [
            'first_name' => trim($_POST['first_name']),
            'last_name' => trim($_POST['last_name']),
            'email' => !empty($_POST['email']) ? trim($_POST['email']) : null,
            'phone' => !empty($_POST['phone']) ? trim($_POST['phone']) : null,
            'role_id' => $_POST['role_id'],
            'arrondissement_id' => !empty($_POST['arrondissement_id']) ? $_POST['arrondissement_id'] : null,
        ];

        if (!empty($_POST['password'])) {
            $authService = new AuthService();
            $pwdErrors = $authService->validatePassword($_POST['password']);
            if (!empty($pwdErrors)) {
                $this->session->flash('error', implode('<br>', $pwdErrors));
                $this->redirect('/users/' . $id . '/edit');
                return;
            }
            $data['password_hash'] = $authService->hashPassword($_POST['password']);
            $data['must_change_password'] = true;
        }

        $this->userModel->update($id, $data);
        (new AuditService())->log($this->session->getUserId(), 'update', 'user', $id);
        $this->redirectWithFlash('/users', 'success', 'Utilisateur modifié.');
    }

    public function toggleStatus(string $id): void
    {
        $user = $this->userModel->find($id);
        if (!$user) { $this->redirectWithFlash('/users', 'error', 'Utilisateur introuvable.'); return; }

        $newStatus = $user['status'] === 'active' ? 'suspended' : 'active';
        $this->userModel->update($id, ['status' => $newStatus]);
        (new AuditService())->log($this->session->getUserId(), 'update', 'user', $id, ['status' => $user['status']], ['status' => $newStatus]);

        $label = $newStatus === 'active' ? 'activé' : 'suspendu';
        $this->redirectWithFlash('/users', 'success', "Utilisateur {$label}.");
    }
}
