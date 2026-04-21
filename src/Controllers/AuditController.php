<?php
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
        $action = $_GET['action'] ?? null;
        $entityType = $_GET['entity_type'] ?? null;
        $dateFrom = $_GET['date_from'] ?? null;
        $dateTo = $_GET['date_to'] ?? null;

        $auditModel = new AuditLog();
        $total = $auditModel->countFiltered(null, $action, $entityType, $dateFrom, $dateTo);
        $pagination = $this->paginate($total, $page, $perPage);
        $logs = $auditModel->findPaginated($perPage, $pagination['offset'], null, $action, $entityType, $dateFrom, $dateTo);

        $this->render('audit/index', [
            'logs' => $logs, 'pagination' => $pagination,
            'filters' => compact('action', 'entityType', 'dateFrom', 'dateTo'),
            'pageTitle' => 'Journal d\'Audit',
        ]);
    }
}
