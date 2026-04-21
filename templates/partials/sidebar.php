<?php
$currentUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$userRole = $session->getUserRole();
?>
<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="sidebar-logo">
            <div class="logo-icon"><i class="fas fa-landmark"></i></div>
            <div class="logo-text">
                <span class="logo-title">État Civil</span>
                <span class="logo-subtitle">Mairie de Cotonou</span>
            </div>
        </div>
        <button class="sidebar-close" id="sidebarClose"><i class="fas fa-times"></i></button>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-section">
            <span class="nav-section-title">Principal</span>
            <a href="/dashboard" class="nav-link <?= $currentUri === '/' || $currentUri === '/dashboard' ? 'active' : '' ?>">
                <i class="fas fa-chart-pie"></i><span>Tableau de bord</span>
            </a>
        </div>

        <?php if ($session->canWrite()): ?>
        <div class="nav-section">
            <span class="nav-section-title">Actes</span>
            <a href="/births" class="nav-link <?= str_starts_with($currentUri, '/births') ? 'active' : '' ?>">
                <i class="fas fa-baby"></i><span>Naissances</span>
            </a>
            <a href="/marriages" class="nav-link <?= str_starts_with($currentUri, '/marriages') ? 'active' : '' ?>">
                <i class="fas fa-ring"></i><span>Mariages</span>
            </a>
            <a href="/deaths" class="nav-link <?= str_starts_with($currentUri, '/deaths') ? 'active' : '' ?>">
                <i class="fas fa-cross"></i><span>Décès</span>
            </a>
            <a href="/search" class="nav-link <?= $currentUri === '/search' ? 'active' : '' ?>">
                <i class="fas fa-search"></i><span>Recherche</span>
            </a>
        </div>
        <?php endif; ?>

        <?php if ($session->canSeeStats()): ?>
        <div class="nav-section">
            <span class="nav-section-title">Analyses</span>
            <a href="/stats" class="nav-link <?= $currentUri === '/stats' ? 'active' : '' ?>">
                <i class="fas fa-chart-bar"></i><span>Statistiques</span>
            </a>
        </div>
        <?php endif; ?>

        <?php if ($session->isAdminMairie()): ?>
        <div class="nav-section">
            <span class="nav-section-title">Administration</span>
            <a href="/users" class="nav-link <?= str_starts_with($currentUri, '/users') ? 'active' : '' ?>">
                <i class="fas fa-users-cog"></i><span>Utilisateurs</span>
            </a>
            <a href="/audit" class="nav-link <?= $currentUri === '/audit' ? 'active' : '' ?>">
                <i class="fas fa-history"></i><span>Journal d'audit</span>
            </a>
        </div>
        <?php endif; ?>
    </nav>

    <div class="sidebar-footer">
        <div class="user-info-compact">
            <div class="user-avatar"><i class="fas fa-user"></i></div>
            <div class="user-details">
                <span class="user-name"><?= htmlspecialchars($user['first_name'] ?? '') ?></span>
                <span class="user-role"><?= htmlspecialchars($user['role_name'] ?? '') ?></span>
            </div>
        </div>
    </div>
</aside>
