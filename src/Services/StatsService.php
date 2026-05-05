<?php
/**
 * Fichier : src/Services/StatsService.php
 * Description : StatsService.php gère les statistiques
 * --------------------------------------------------
 */
declare(strict_types=1);
namespace App\Services;

use App\Core\App;
use App\Core\Database;

class StatsService
{
    private Database $db;

    public function __construct()
    {
        $this->db = App::getInstance()->getDb();
    }

    public function getDashboardStats(?string $arrondissementId = null): array
    {
        $filter = '';
        $params = [];
        if ($arrondissementId !== null) {
            $filter = ' AND cr.arrondissement_id = ?';
            $params[] = $arrondissementId;
        }

        $totals = $this->db->fetch(
            "SELECT COUNT(*) AS total,
                SUM(CASE WHEN cr.record_type='birth' THEN 1 ELSE 0 END) AS total_births,
                SUM(CASE WHEN cr.record_type='marriage' THEN 1 ELSE 0 END) AS total_marriages,
                SUM(CASE WHEN cr.record_type='death' THEN 1 ELSE 0 END) AS total_deaths,
                SUM(CASE WHEN cr.status='draft' THEN 1 ELSE 0 END) AS total_drafts,
                SUM(CASE WHEN cr.status='validated' THEN 1 ELSE 0 END) AS total_validated
             FROM civil_records cr WHERE 1=1 {$filter}", $params
        );

        $userFilter = '';
        $userParams = [];
        if ($arrondissementId !== null) {
            $userFilter = ' WHERE arrondissement_id = ?';
            $userParams[] = $arrondissementId;
        }
        $totalUsers = (int)$this->db->fetchColumn("SELECT COUNT(*) FROM users{$userFilter}", $userParams);

        $monthTotal = (int)$this->db->fetchColumn(
            "SELECT COUNT(*) FROM civil_records cr
             WHERE MONTH(cr.created_at)=MONTH(CURRENT_DATE()) AND YEAR(cr.created_at)=YEAR(CURRENT_DATE()) {$filter}", $params
        );

        return [
            'total' => (int)($totals['total'] ?? 0),
            'total_births' => (int)($totals['total_births'] ?? 0),
            'total_marriages' => (int)($totals['total_marriages'] ?? 0),
            'total_deaths' => (int)($totals['total_deaths'] ?? 0),
            'total_drafts' => (int)($totals['total_drafts'] ?? 0),
            'total_validated' => (int)($totals['total_validated'] ?? 0),
            'total_users' => $totalUsers,
            'month_total' => $monthTotal,
        ];
    }

    public function getStatsByArrondissement(): array
    {
        return $this->db->fetchAll(
            "SELECT a.name AS arrondissement_name, a.code,
                    COUNT(cr.id) AS total,
                    SUM(CASE WHEN cr.record_type='birth' THEN 1 ELSE 0 END) AS births,
                    SUM(CASE WHEN cr.record_type='marriage' THEN 1 ELSE 0 END) AS marriages,
                    SUM(CASE WHEN cr.record_type='death' THEN 1 ELSE 0 END) AS deaths
             FROM arrondissements a
             LEFT JOIN civil_records cr ON cr.arrondissement_id = a.id
             GROUP BY a.id, a.name, a.code ORDER BY a.code"
        );
    }

    public function getMonthlyStats(?string $arrondissementId = null, int $months = 12): array
    {
        $filter = '';
        $params = [$months];
        if ($arrondissementId !== null) {
            $filter = ' AND cr.arrondissement_id = ?';
            $params[] = $arrondissementId;
        }

        return $this->db->fetchAll(
            "SELECT DATE_FORMAT(cr.created_at,'%Y-%m') AS month, cr.record_type, COUNT(*) AS total
             FROM civil_records cr
             WHERE cr.created_at >= DATE_SUB(CURRENT_DATE(), INTERVAL ? MONTH) {$filter}
             GROUP BY month, cr.record_type ORDER BY month", $params
        );
    }

    public function getRecentRecords(?string $arrondissementId = null, int $limit = 10): array
    {
        $filter = '';
        $params = [];
        if ($arrondissementId !== null) {
            $filter = ' AND cr.arrondissement_id = ?';
            $params[] = $arrondissementId;
        }
        $params[] = $limit;

        return $this->db->fetchAll(
            "SELECT cr.*, a.name AS arrondissement_name
             FROM civil_records cr JOIN arrondissements a ON a.id = cr.arrondissement_id
             WHERE 1=1 {$filter} ORDER BY cr.created_at DESC LIMIT ?", $params
        );
    }
}
