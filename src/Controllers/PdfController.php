<?php
/**
 * Fichier : src/Controllers/PdfController.php
 * Description : PdfController.php gère la génération des PDF
 * --------------------------------------------------
 */
declare(strict_types=1);
namespace App\Controllers;

use App\Core\Controller;
use App\Models\CivilRecord;
use App\Services\AuditService;
use Dompdf\Dompdf;
use Dompdf\Options;

class PdfController extends Controller
{
    public function generate(string $id): void
    {
        $recordModel = new CivilRecord();
        $record = $recordModel->findWithRelations($id);

        if (!$record) {
            $this->redirectWithFlash('/dashboard', 'error', 'Acte introuvable.');
            return;
        }
        $this->assertArrondissementAccess($record['arrondissement_id']);

        $participants = $recordModel->getParticipants($id);

        // Charger les détails spécifiques
        $details = match ($record['record_type']) {
            'birth' => $this->db->fetch("SELECT * FROM birth_records WHERE record_id = ?", [$id]),
            'marriage' => $this->db->fetch("SELECT * FROM marriage_records WHERE record_id = ?", [$id]),
            'death' => $this->db->fetch("SELECT * FROM death_records WHERE record_id = ?", [$id]),
            default => null,
        };

        // Construire le HTML du PDF
        $templateFile = match ($record['record_type']) {
            'birth' => 'pdf/birth-certificate',
            'marriage' => 'pdf/marriage-certificate',
            'death' => 'pdf/death-certificate',
        };

        // Rendre le template
        extract(['record' => $record, 'details' => $details, 'participants' => $participants]);
        ob_start();
        require ROOT_PATH . '/templates/' . $templateFile . '.php';
        $html = ob_get_clean();

        // Générer le PDF
        $options = new Options();
        $options->set('isRemoteEnabled', false);
        $options->set('defaultFont', 'DejaVu Sans');
        $options->set('isHtml5ParserEnabled', true);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        // Sauvegarder le fichier
        $fileName = sprintf('acte_%s_%s.pdf', $record['record_type'], $record['record_number']);
        $fileName = str_replace('/', '-', $fileName);
        $filePath = ROOT_PATH . '/storage/pdfs/' . $fileName;

        if (!is_dir(dirname($filePath))) {
            mkdir(dirname($filePath), 0755, true);
        }

        $pdfContent = $dompdf->output();
        file_put_contents($filePath, $pdfContent);

        // Mettre à jour le record avec le chemin du PDF
        $hash = hash('sha256', $pdfContent);
        $recordModel->update($id, [
            'pdf_file_path' => $filePath,
            'pdf_hash' => $hash,
        ]);

        (new AuditService())->log($this->session->getUserId(), 'print', 'civil_record', $id);

        // Envoyer le PDF au navigateur
        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="' . $fileName . '"');
        header('Content-Length: ' . strlen($pdfContent));
        echo $pdfContent;
        exit;
    }

    public function download(string $id): void
    {
        $recordModel = new CivilRecord();
        $record = $recordModel->find($id);

        if (!$record || empty($record['pdf_file_path']) || !file_exists($record['pdf_file_path'])) {
            // Générer si pas encore fait
            $this->generate($id);
            return;
        }

        $this->assertArrondissementAccess($record['arrondissement_id']);

        $fileName = basename($record['pdf_file_path']);
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . $fileName . '"');
        header('Content-Length: ' . filesize($record['pdf_file_path']));
        readfile($record['pdf_file_path']);
        exit;
    }
}
