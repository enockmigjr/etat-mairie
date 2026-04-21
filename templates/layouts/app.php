<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'État Civil') ?> — Mairie de Cotonou</title>
    <meta name="description" content="Application de gestion de l'état civil de la Mairie de Cotonou">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="/assets/css/app.css" rel="stylesheet">
</head>
<body>
    <div class="app-layout">
        <?php require ROOT_PATH . '/templates/partials/sidebar.php'; ?>

        <div class="main-content">
            <?php require ROOT_PATH . '/templates/partials/header.php'; ?>

            <main class="page-content">
                <?php require ROOT_PATH . '/templates/partials/flash.php'; ?>
                <?= $content ?>
            </main>

            <footer class="main-footer">
                <p>&copy; <?= date('Y') ?> Mairie de Cotonou — Service État Civil</p>
            </footer>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script src="/assets/js/app.js"></script>
</body>
</html>
