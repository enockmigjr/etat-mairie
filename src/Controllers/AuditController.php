<?php
/**
 * Fichier : src/Controllers/AuditController.php
 * Description : AuditController.php gère le journal d'audit
 * --------------------------------------------------
 */
declare(strict_types=1);
namespace App\Controllers;

use App\Core\Controller;
use App\Models\AuditLog;

class AuditController extends Controller
{
    public function index(): void
    {
        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = $this->config['items_per_page'] ?? 20;
        $action = !empty($_GET['action']) ? $_GET['action'] : null;
        $entityType = !empty($_GET['entity_type']) ? $_GET['entity_type'] : null;
        $dateFrom = !empty($_GET['date_from']) ? $_GET['date_from'] : null;
        $dateTo = !empty($_GET['date_to']) ? $_GET['date_to'] : null;

        $auditModel = new AuditLog();
        $total = $auditModel->countFiltered(null, $action, $entityType, $dateFrom, $dateTo);
        $pagination = $this->paginate($total, $page, $perPage);
        $logs = $auditModel->findPaginated($perPage, $pagination['offset'], null, $action, $entityType, $dateFrom, $dateTo);

        // Construire le query string pour la pagination
        $queryParams = array_filter([
            'action' => $action,
            'entity_type' => $entityType,
            'date_from' => $dateFrom,
            'date_to' => $dateTo,
        ], fn($v) => $v !== null && $v !== '');

        $this->render('audit/index', [
            'logs' => $logs, 'pagination' => $pagination,
            'filters' => compact('action', 'entityType', 'dateFrom', 'dateTo'),
            'queryString' => http_build_query($queryParams),
            'pageTitle' => 'Journal d\'Audit',
        ]);
    }
}
