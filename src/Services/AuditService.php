<?php
/**
 * Fichier : src/Services/AuditService.php
 * Description : AuditService.php gère le journal d'audit
 * --------------------------------------------------
 */
declare(strict_types=1);

namespace App\Services;

use App\Core\App;
use App\Core\Database;

/**
 * Service de journalisation d'audit
 */
class AuditService
{
    private Database $db;

    public function __construct()
    {
        $this->db = App::getInstance()->getDb();
    }

    /**
     * Enregistrer une action dans le journal d'audit
     */
    public function log(
        ?string $userId,
        string $action,
        string $entityType,
        ?string $entityId = null,
        ?array $oldValues = null,
        ?array $newValues = null,
        ?string $arrondissementId = null
    ): void {
        // Récupérer l'arrondissement depuis la session si non fourni
        if ($arrondissementId === null && $userId !== null) {
            $session = App::getInstance()->getSession();
            $arrondissementId = $session->getUserArrondissementId();
        }

        $this->db->execute(
            "INSERT INTO audit_logs (id, user_id, action, entity_type, entity_id, arrondissement_id, ip_address, user_agent, old_values, new_values)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
            [
                $this->generateUuid(),
                $userId,
                $action,
                $entityType,
                $entityId,
                $arrondissementId,
                $_SERVER['REMOTE_ADDR'] ?? null,
                substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255),
                $oldValues ? json_encode($oldValues, JSON_UNESCAPED_UNICODE) : null,
                $newValues ? json_encode($newValues, JSON_UNESCAPED_UNICODE) : null,
            ]
        );
    }

    /**
     * Générer un UUID v4
     */
    private function generateUuid(): string
    {
        $data = random_bytes(16);
        $data[6] = chr(ord($data[6]) & 0x0f | 0x40);
        $data[8] = chr(ord($data[8]) & 0x3f | 0x80);
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }
}
