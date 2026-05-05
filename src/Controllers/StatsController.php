<?php
/**
 * Fichier : src/Controllers/StatsController.php
 * Description : StatsController.php gère les statistiques
 * --------------------------------------------------
 */
declare(strict_types=1);
namespace App\Controllers;

use App\Core\Controller;
use App\Services\StatsService;
use App\Models\Arrondissement;

class StatsController extends Controller
{
    public function index(): void
    {
        if (!$this->session->canSeeStats()) {
            $this->redirectWithFlash('/dashboard', 'error', 'Accès refusé aux statistiques.');
            return;
        }

        $statsService = new StatsService();
        $arrondId = $this->getCurrentArrondissementId();

        $stats = $statsService->getDashboardStats($arrondId);
        $byArrondissement = $this->session->isAdminMairie() ? $statsService->getStatsByArrondissement() : [];
        $monthly = $statsService->getMonthlyStats($arrondId);

        $this->render('stats/index', [
            'stats' => $stats, 'byArrondissement' => $byArrondissement, 'monthly' => $monthly,
            'pageTitle' => 'Statistiques',
        ]);
    }

    public function getData(): void
    {
        if (!$this->session->canSeeStats()) {
            $this->json(['error' => 'Accès refusé'], 403);
            return;
        }

        $statsService = new StatsService();
        $arrondId = $this->getCurrentArrondissementId();

        $this->json([
            'stats' => $statsService->getDashboardStats($arrondId),
            'monthly' => $statsService->getMonthlyStats($arrondId),
            'byArrondissement' => $this->session->isAdminMairie() ? $statsService->getStatsByArrondissement() : [],
        ]);
    }
}
