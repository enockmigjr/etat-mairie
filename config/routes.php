<?php
/**
 * Définition des routes de l'application
 * Format : [méthode, chemin, contrôleur@action, middlewares]
 */

use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\BirthController;
use App\Controllers\MarriageController;
use App\Controllers\DeathController;
use App\Controllers\UserController;
use App\Controllers\SearchController;
use App\Controllers\StatsController;
use App\Controllers\PdfController;
use App\Controllers\AuditController;

return [
    // ── Authentification ────────────────────────────────────────
    ['GET',  '/login',            [AuthController::class, 'loginForm'],          []],
    ['POST', '/login',            [AuthController::class, 'login'],             ['csrf']],
    ['POST', '/logout',           [AuthController::class, 'logout'],            ['auth', 'csrf']],
    ['GET',  '/change-password',  [AuthController::class, 'changePasswordForm'],['auth']],
    ['POST', '/change-password',  [AuthController::class, 'changePassword'],    ['auth', 'csrf']],

    // ── Tableau de bord ────────────────────────────────────────
    ['GET',  '/',                 [DashboardController::class, 'index'],        ['auth']],
    ['GET',  '/dashboard',        [DashboardController::class, 'index'],        ['auth']],

    // ── Naissances ─────────────────────────────────────────────
    ['GET',  '/births',           [BirthController::class, 'index'],            ['auth', 'role:admin_mairie,admin_arrondissement,superviseur']],
    ['GET',  '/births/create',    [BirthController::class, 'create'],           ['auth', 'role:admin_mairie,admin_arrondissement,superviseur']],
    ['POST', '/births',           [BirthController::class, 'store'],            ['auth', 'role:admin_mairie,admin_arrondissement,superviseur', 'csrf']],
    ['GET',  '/births/{id}',      [BirthController::class, 'show'],             ['auth', 'role:admin_mairie,admin_arrondissement,superviseur']],
    ['GET',  '/births/{id}/edit', [BirthController::class, 'edit'],             ['auth', 'role:admin_mairie,admin_arrondissement,superviseur']],
    ['POST', '/births/{id}',      [BirthController::class, 'update'],           ['auth', 'role:admin_mairie,admin_arrondissement,superviseur', 'csrf']],
    ['POST', '/births/{id}/validate', [BirthController::class, 'validateRecord'], ['auth', 'role:admin_mairie,admin_arrondissement,superviseur', 'csrf']],

    // ── Mariages ───────────────────────────────────────────────
    ['GET',  '/marriages',           [MarriageController::class, 'index'],      ['auth', 'role:admin_mairie,admin_arrondissement,superviseur']],
    ['GET',  '/marriages/create',    [MarriageController::class, 'create'],     ['auth', 'role:admin_mairie,admin_arrondissement,superviseur']],
    ['POST', '/marriages',           [MarriageController::class, 'store'],      ['auth', 'role:admin_mairie,admin_arrondissement,superviseur', 'csrf']],
    ['GET',  '/marriages/{id}',      [MarriageController::class, 'show'],       ['auth', 'role:admin_mairie,admin_arrondissement,superviseur']],
    ['GET',  '/marriages/{id}/edit', [MarriageController::class, 'edit'],       ['auth', 'role:admin_mairie,admin_arrondissement,superviseur']],
    ['POST', '/marriages/{id}',      [MarriageController::class, 'update'],     ['auth', 'role:admin_mairie,admin_arrondissement,superviseur', 'csrf']],
    ['POST', '/marriages/{id}/validate', [MarriageController::class, 'validateRecord'], ['auth', 'role:admin_mairie,admin_arrondissement,superviseur', 'csrf']],

    // ── Décès ──────────────────────────────────────────────────
    ['GET',  '/deaths',           [DeathController::class, 'index'],            ['auth', 'role:admin_mairie,admin_arrondissement,superviseur']],
    ['GET',  '/deaths/create',    [DeathController::class, 'create'],           ['auth', 'role:admin_mairie,admin_arrondissement,superviseur']],
    ['POST', '/deaths',           [DeathController::class, 'store'],            ['auth', 'role:admin_mairie,admin_arrondissement,superviseur', 'csrf']],
    ['GET',  '/deaths/{id}',      [DeathController::class, 'show'],             ['auth', 'role:admin_mairie,admin_arrondissement,superviseur']],
    ['GET',  '/deaths/{id}/edit', [DeathController::class, 'edit'],             ['auth', 'role:admin_mairie,admin_arrondissement,superviseur']],
    ['POST', '/deaths/{id}',      [DeathController::class, 'update'],           ['auth', 'role:admin_mairie,admin_arrondissement,superviseur', 'csrf']],
    ['POST', '/deaths/{id}/validate', [DeathController::class, 'validateRecord'], ['auth', 'role:admin_mairie,admin_arrondissement,superviseur', 'csrf']],

    // ── Utilisateurs ───────────────────────────────────────────
    ['GET',  '/users',            [UserController::class, 'index'],             ['auth', 'role:admin_mairie']],
    ['GET',  '/users/create',     [UserController::class, 'create'],            ['auth', 'role:admin_mairie']],
    ['POST', '/users',            [UserController::class, 'store'],             ['auth', 'role:admin_mairie', 'csrf']],
    ['GET',  '/users/{id}/edit',  [UserController::class, 'edit'],              ['auth', 'role:admin_mairie']],
    ['POST', '/users/{id}',       [UserController::class, 'update'],            ['auth', 'role:admin_mairie', 'csrf']],
    ['POST', '/users/{id}/toggle',[UserController::class, 'toggleStatus'],      ['auth', 'role:admin_mairie', 'csrf']],

    // ── Recherche ──────────────────────────────────────────────
    ['GET',  '/search',           [SearchController::class, 'index'],           ['auth', 'role:admin_mairie,admin_arrondissement,superviseur']],

    // ── Statistiques ───────────────────────────────────────────
    ['GET',  '/stats',            [StatsController::class, 'index'],            ['auth']],
    ['GET',  '/stats/data',       [StatsController::class, 'getData'],          ['auth']],

    // ── Génération PDF ─────────────────────────────────────────
    ['GET',  '/pdf/{id}',         [PdfController::class, 'generate'],           ['auth', 'role:admin_mairie,admin_arrondissement,superviseur']],
    ['GET',  '/pdf/{id}/download',[PdfController::class, 'download'],           ['auth', 'role:admin_mairie,admin_arrondissement,superviseur']],

    // ── Journal d'audit ────────────────────────────────────────
    ['GET',  '/audit',            [AuditController::class, 'index'],            ['auth', 'role:admin_mairie']],
];
