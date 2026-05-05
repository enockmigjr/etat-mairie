<?php
/**
 * Fichier : src/Controllers/SearchController.php
 * Description : SearchController.php gère la recherche des actes
 * --------------------------------------------------
 */
declare(strict_types=1);
namespace App\Controllers;

use App\Core\Controller;
use App\Models\CivilRecord;

class SearchController extends Controller
{
    public function index(): void
    {
        $query = trim($_GET['q'] ?? '');
        $type = !empty($_GET['type']) ? $_GET['type'] : null;
        $results = [];

        if (!empty($query)) {
            $recordModel = new CivilRecord();
            $arrondId = $this->getCurrentArrondissementId();
            $results = $recordModel->search($query, $arrondId, $type);
        }

        $this->render('search/index', [
            'query' => $query, 'type' => $type, 'results' => $results,
            'pageTitle' => 'Recherche',
        ]);
    }
}
