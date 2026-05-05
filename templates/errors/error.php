<?php
/**
 * Template d'erreur générique
 * Utilise la charte graphique du projet (app.css)
 *
 * Variables attendues :
 * - $httpCode    (int)    — Code HTTP (400, 403, 404, 500, etc.)
 * - $errorDetail (string) — Détail technique (affiché seulement en mode local)
 */

$httpCode = $httpCode ?? 500;

// Catalogue des erreurs avec icône, titre, message et couleur
$catalog = [
    400 => [
        'icon'    => 'fas fa-exclamation-circle',
        'title'   => 'Requête invalide',
        'message' => 'La requête envoyée est incorrecte ou mal formée. Veuillez vérifier les données saisies.',
        'color'   => 'var(--color-warning)',
    ],
    401 => [
        'icon'    => 'fas fa-lock',
        'title'   => 'Authentification requise',
        'message' => 'Vous devez être connecté pour accéder à cette ressource.',
        'color'   => 'var(--color-info)',
    ],
    403 => [
        'icon'    => 'fas fa-ban',
        'title'   => 'Accès refusé',
        'message' => 'Vous n\'avez pas les permissions nécessaires pour accéder à cette ressource.',
        'color'   => '#8E44AD',
    ],
    404 => [
        'icon'    => 'fas fa-search',
        'title'   => 'Page introuvable',
        'message' => 'La page que vous recherchez n\'existe pas ou a été déplacée.',
        'color'   => 'var(--color-warning)',
    ],
    405 => [
        'icon'    => 'fas fa-hand-paper',
        'title'   => 'Méthode non autorisée',
        'message' => 'La méthode HTTP utilisée n\'est pas supportée pour cette route.',
        'color'   => 'var(--color-warning)',
    ],
    408 => [
        'icon'    => 'fas fa-clock',
        'title'   => 'Délai d\'attente dépassé',
        'message' => 'Le serveur a mis trop de temps à répondre. Veuillez réessayer.',
        'color'   => 'var(--color-info)',
    ],
    409 => [
        'icon'    => 'fas fa-copy',
        'title'   => 'Conflit de données',
        'message' => 'L\'opération est en conflit avec l\'état actuel de la ressource.',
        'color'   => 'var(--color-warning)',
    ],
    422 => [
        'icon'    => 'fas fa-clipboard-check',
        'title'   => 'Données invalides',
        'message' => 'Les données soumises ne respectent pas les règles de validation.',
        'color'   => 'var(--color-warning)',
    ],
    429 => [
        'icon'    => 'fas fa-tachometer-alt',
        'title'   => 'Trop de requêtes',
        'message' => 'Vous avez envoyé trop de requêtes. Veuillez patienter quelques instants.',
        'color'   => 'var(--color-warning)',
    ],
    500 => [
        'icon'    => 'fas fa-server',
        'title'   => 'Erreur interne du serveur',
        'message' => 'Une erreur inattendue s\'est produite. L\'équipe technique a été notifiée.',
        'color'   => 'var(--color-danger)',
    ],
    502 => [
        'icon'    => 'fas fa-plug',
        'title'   => 'Passerelle incorrecte',
        'message' => 'Le serveur a reçu une réponse invalide d\'un serveur en amont.',
        'color'   => 'var(--color-danger)',
    ],
    503 => [
        'icon'    => 'fas fa-tools',
        'title'   => 'Service indisponible',
        'message' => 'Le service est temporairement indisponible. Veuillez réessayer ultérieurement.',
        'color'   => 'var(--color-danger)',
    ],
];

// Fallback si le code n'est pas dans le catalogue
$info = $catalog[$httpCode] ?? [
    'icon'    => 'fas fa-exclamation-triangle',
    'title'   => 'Erreur',
    'message' => 'Une erreur est survenue.',
    'color'   => 'var(--color-danger)',
];

// Catégorie du code (pour le badge)
$categoryLabel = match (true) {
    $httpCode >= 500 => 'Erreur serveur',
    $httpCode >= 400 => 'Erreur client',
    $httpCode >= 300 => 'Redirection',
    $httpCode >= 200 => 'Succès',
    default          => 'Information',
};

$categoryClass = match (true) {
    $httpCode >= 500 => 'badge-rejected',
    $httpCode >= 400 => 'badge-draft',
    $httpCode >= 300 => 'badge-pending',
    default          => 'badge-validated',
};

$isLocal = ($_ENV['APP_ENV'] ?? 'production') === 'local';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $httpCode ?> — <?= htmlspecialchars($info['title']) ?> | État Civil Cotonou</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/assets/css/app.css">
    <style>
        /* ── Styles spécifiques à la page d'erreur ── */
        .error-page {
            min-height: 50vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--bg-body);
            padding: 24px;
        }
        .error-card {
            text-align: center;
            max-width: 520px;
            width: 100%;
            background: var(--bg-card);
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow-lg);
            border: 1px solid var(--border-color);
            padding: 48px 36px;
            animation: errorFadeIn 0.4s ease-out;
        }
        @keyframes errorFadeIn {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .error-icon-wrapper {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            font-size: 32px;
        }
        .error-http-code {
            font-size: 40px;
            font-weight: 800;
            line-height: 1;
            margin-bottom: 8px;
        }
        .error-title {
            font-size: 20px;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 8px;
        }
        .error-message {
            color: var(--text-secondary);
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 28px;
        }
        .error-category {
            margin-bottom: 20px;
        }
        .error-debug {
            text-align: left;
            background: #FDF2F2;
            border: 1px solid #F5C6CB;
            border-radius: var(--border-radius);
            padding: 14px 16px;
            margin-bottom: 24px;
            font-size: 12px;
            color: #721C24;
            word-break: break-word;
            max-height: 180px;
            overflow-y: auto;
        }
        .error-debug code {
            font-family: 'Consolas', 'Courier New', monospace;
            font-size: 12px;
        }
        .error-debug strong {
            display: block;
            margin-bottom: 6px;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .error-actions {
            display: flex;
            gap: 12px;
            justify-content: center;
            flex-wrap: wrap;
        }
    </style>
</head>
<body>
    <div class="error-page">
        <div class="error-card">
            <div class="error-icon-wrapper" style="background: color-mix(in srgb, <?= $info['color'] ?> 12%, transparent); color: <?= $info['color'] ?>;">
                <i class="<?= $info['icon'] ?>"></i>
            </div>

            <div class="error-http-code" style="color: <?= $info['color'] ?>;"><?= $httpCode ?></div>

            <div class="error-category">
                <span class="badge <?= $categoryClass ?>"><?= $categoryLabel ?></span>
            </div>

            <h1 class="error-title"><?= htmlspecialchars($info['title']) ?></h1>
            <p class="error-message"><?= htmlspecialchars($info['message']) ?></p>

            <?php if ($isLocal && !empty($errorDetail)): ?>
            <div class="error-debug">
                <strong><i class="fas fa-bug"></i> Détail (mode développement)</strong>
                <code><?= htmlspecialchars($errorDetail) ?></code>
            </div>
            <?php endif; ?>

            <div class="error-actions">
                <a href="/dashboard" class="btn btn-primary">
                    <i class="fas fa-home"></i> Tableau de bord
                </a>
                <button onclick="history.back()" class="btn btn-outline">
                    <i class="fas fa-arrow-left"></i> Page précédente
                </button>
            </div>
        </div>
    </div>
</body>
</html>
