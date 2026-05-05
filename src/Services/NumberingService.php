<?php
/**
 * Fichier : src/Services/NumberingService.php
 * Description : NumberingService.php gère la numérotation des actes
 * --------------------------------------------------
 */
declare(strict_types=1);

namespace App\Services;

use App\Core\App;
use App\Core\Database;

/**
 * Service de numérotation automatique des actes
 * Format : {TYPE}/{ARROND_CODE}/{ANNÉE}/{SÉQUENCE}
 */
class NumberingService
{
    private Database $db;

    public function __construct()
    {
        $this->db = App::getInstance()->getDb();
    }

    /**
     * Générer le prochain numéro d'acte
     * Utilise SELECT ... FOR UPDATE pour garantir l'unicité en concurrence
     */
    public function getNextNumber(string $communeId, string $arrondissementId, string $recordType): string
    {
        $year = (int)date('Y');
        $prefix = $this->getPrefix($recordType);

        // Récupérer le code de l'arrondissement
        $arrond = $this->db->fetch(
            "SELECT code FROM arrondissements WHERE id = ?",
            [$arrondissementId]
        );
        $arrondCode = $arrond['code'] ?? 'XXX';

        $this->db->beginTransaction();

        try {
            // Verrouiller la ligne de séquence
            $seq = $this->db->fetch(
                "SELECT id, last_sequence FROM numbering_sequences 
                 WHERE commune_id = ? AND arrondissement_id = ? AND record_type = ? AND fiscal_year = ?
                 FOR UPDATE",
                [$communeId, $arrondissementId, $recordType, $year]
            );

            if ($seq) {
                $nextSeq = (int)$seq['last_sequence'] + 1;
                $this->db->execute(
                    "UPDATE numbering_sequences SET last_sequence = ? WHERE id = ?",
                    [$nextSeq, $seq['id']]
                );
            } else {
                // Créer la séquence pour cette année
                $nextSeq = 1;
                $uuid = $this->generateUuid();
                $this->db->execute(
                    "INSERT INTO numbering_sequences (id, commune_id, arrondissement_id, record_type, fiscal_year, last_sequence)
                     VALUES (?, ?, ?, ?, ?, ?)",
                    [$uuid, $communeId, $arrondissementId, $recordType, $year, $nextSeq]
                );
            }

            $this->db->commit();

            // Format : N/COT-03/2026/00042
            return sprintf('%s/%s/%d/%05d', $prefix, $arrondCode, $year, $nextSeq);

        } catch (\Throwable $e) {
            $this->db->rollback();
            throw $e;
        }
    }

    private function getPrefix(string $recordType): string
    {
        return match ($recordType) {
            'birth'    => 'N',
            'marriage' => 'M',
            'death'    => 'D',
            default    => 'X',
        };
    }

    private function generateUuid(): string
    {
        $data = random_bytes(16);
        $data[6] = chr(ord($data[6]) & 0x0f | 0x40);
        $data[8] = chr(ord($data[8]) & 0x3f | 0x80);
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }
}
