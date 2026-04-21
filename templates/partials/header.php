<header class="main-header">
    <div class="header-left">
        <button class="menu-toggle" id="menuToggle"><i class="fas fa-bars"></i></button>
        <div class="breadcrumb">
            <h1 class="page-title"><?= htmlspecialchars($pageTitle ?? 'Tableau de bord') ?></h1>
        </div>
    </div>
    <div class="header-right">
        <?php if (!$session->isAdminMairie() && $user['arrondissement_name'] ?? null): ?>
        <div class="header-badge">
            <i class="fas fa-map-marker-alt"></i>
            <span><?= htmlspecialchars($user['arrondissement_name']) ?></span>
        </div>
        <?php endif; ?>
        <div class="header-user">
            <span class="header-username"><?= htmlspecialchars(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? '')) ?></span>
            <form method="POST" action="/logout" class="inline-form">
                <input type="hidden" name="_csrf_token" value="<?= $csrf_token ?>">
                <button type="submit" class="btn btn-sm btn-outline" title="Déconnexion">
                    <i class="fas fa-sign-out-alt"></i>
                </button>
            </form>
        </div>
    </div>
</header>
