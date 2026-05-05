<?php
/**
 * Fichier : src/Controllers/DashboardController.php
 * Description : DashboardController.php gère le tableau de bord
 * --------------------------------------------------
 */
declare(strict_types=1);
namespace App\Controllers;

use App\Core\Controller;
use App\Services\StatsService;

class DashboardController extends Controller
{
    public function index(): void
    {
        $statsService = new StatsService();
        $arrondId = $this->getCurrentArrondissementId();

        $stats = [];
        if ($this->session->canSeeStats()) {
            $stats = $statsService->getDashboardStats($arrondId);
        }
        
        $recentRecords = $statsService->getRecentRecords($arrondId, 10);

        $this->render('dashboard/index', [
            'stats' => $stats,
            'recentRecords' => $recentRecords,
            'pageTitle' => 'Tableau de bord',
        ]);
    }
}
