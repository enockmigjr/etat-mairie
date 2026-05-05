<?php
/**
 * Fichier : src/Controllers/BirthController.php
 * Description : BirthController.php gère les actes de naissance
 * --------------------------------------------------
 */
declare(strict_types=1);
namespace App\Controllers;

use App\Core\Controller;
use App\Models\CivilRecord;
use App\Models\Person;
use App\Models\Arrondissement;
use App\Services\NumberingService;
use App\Services\AuditService;

class BirthController extends Controller
{
    private CivilRecord $recordModel;
    private Person $personModel;

    public function __construct()
    {
        parent::__construct();
        $this->recordModel = new CivilRecord();
        $this->personModel = new Person();
    }

    public function index(): void
    {
        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = $this->config['items_per_page'] ?? 20;
        $arrondId = $this->getCurrentArrondissementId();
        $status = !empty($_GET['status']) ? $_GET['status'] : null;
        $search = !empty($_GET['search']) ? $_GET['search'] : null;
        $dateFrom = !empty($_GET['date_from']) ? $_GET['date_from'] : null;
        $dateTo = !empty($_GET['date_to']) ? $_GET['date_to'] : null;

        $total = $this->recordModel->countFiltered('birth', $arrondId, $status, $search, $dateFrom, $dateTo);
        $pagination = $this->paginate($total, $page, $perPage);
        $records = $this->recordModel->findPaginated('birth', $perPage, $pagination['offset'], $arrondId, $status, $search, $dateFrom, $dateTo);

        // Construire le query string pour la pagination
        $queryParams = array_filter([
            'status' => $status,
            'search' => $search,
            'date_from' => $dateFrom,
            'date_to' => $dateTo,
        ], fn($v) => $v !== null && $v !== '');

        $this->render('births/index', [
            'records' => $records,
            'pagination' => $pagination,
            'filters' => compact('status', 'search', 'dateFrom', 'dateTo'),
            'queryString' => http_build_query($queryParams),
            'pageTitle' => 'Actes de Naissance',
        ]);
    }

    public function create(): void
    {
        $arrondModel = new Arrondissement();
        $arrondissements = $this->session->isAdminMairie()
            ? $arrondModel->getAllActive()
            : [$arrondModel->find($this->session->getUserArrondissementId())];

        $this->render('births/create', [
            'arrondissements' => $arrondissements,
            'pageTitle' => 'Nouvel Acte de Naissance',
        ]);
    }

    public function store(): void
    {
        $this->db->beginTransaction();
        try {
            $arrondId = $_POST['arrondissement_id'] ?? $this->session->getUserArrondissementId();
            $this->assertArrondissementAccess($arrondId);

            // Obtenir commune_id
            $arrond = (new Arrondissement())->find($arrondId);
            $communeId = $arrond['commune_id'];

            // Générer le numéro d'acte
            $numbering = new NumberingService();
            $recordNumber = $numbering->getNextNumber($communeId, $arrondId, 'birth');

            // Créer le civil_record
            $recordId = $this->recordModel->create([
                'record_type' => 'birth',
                'record_number' => $recordNumber,
                'commune_id' => $communeId,
                'arrondissement_id' => $arrondId,
                'status' => 'draft',
                'declaration_date' => $_POST['declaration_date'] ?? date('Y-m-d'),
                'registration_date' => date('Y-m-d'),
                'declared_by_user_id' => $this->session->getUserId(),
                'qr_token' => bin2hex(random_bytes(32)),
                'remarks' => $_POST['remarks'] ?? null,
            ]);

            // Créer le birth_record
            $this->db->execute(
                "INSERT INTO birth_records (record_id, birth_mode, birth_date, birth_time, birth_place, birth_place_detail, delivery_type, multiple_birth, twin_order, notes)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
                [
                    $recordId,
                    $_POST['birth_mode'] ?? 'declaration',
                    $_POST['birth_date'],
                    $_POST['birth_time'] ?? null,
                    $_POST['birth_place'],
                    $_POST['birth_place_detail'] ?? null,
                    $_POST['delivery_type'] ?? null,
                    isset($_POST['multiple_birth']) ? 1 : 0,
                    $_POST['twin_order'] ?? null,
                    $_POST['notes'] ?? null,
                ]
            );

            // Créer l'enfant (personne)
            $childId = $this->personModel->create([
                'last_name' => $_POST['child_last_name'],
                'first_names' => $_POST['child_first_names'],
                'sex' => $_POST['child_sex'] ?? 'unknown',
                'date_of_birth' => $_POST['birth_date'],
                'place_of_birth' => $_POST['birth_place'],
                'nationality' => $_POST['child_nationality'] ?? 'Béninoise',
                'father_full_name' => trim(($_POST['father_last_name'] ?? '') . ' ' . ($_POST['father_first_names'] ?? '')),
                'mother_full_name' => trim(($_POST['mother_last_name'] ?? '') . ' ' . ($_POST['mother_first_names'] ?? '')),
            ]);

            // Participant : enfant
            $this->db->execute(
                "INSERT INTO record_participants (id, record_id, person_id, role, display_order, is_primary) VALUES (?, ?, ?, 'child', 1, TRUE)",
                [$this->generateUuid(), $recordId, $childId]
            );

            // Père
            if (!empty($_POST['father_last_name'])) {
                $fatherId = $this->personModel->create([
                    'last_name' => $_POST['father_last_name'],
                    'first_names' => $_POST['father_first_names'] ?? null,
                    'sex' => 'M',
                    'profession' => $_POST['father_profession'] ?? null,
                    'domicile' => $_POST['father_domicile'] ?? null,
                    'nationality' => $_POST['father_nationality'] ?? 'Béninoise',
                ]);
                $this->db->execute(
                    "INSERT INTO record_participants (id, record_id, person_id, role, display_order, occupation, domicile) VALUES (?, ?, ?, 'father', 2, ?, ?)",
                    [$this->generateUuid(), $recordId, $fatherId, $_POST['father_profession'] ?? null, $_POST['father_domicile'] ?? null]
                );
            }

            // Mère
            if (!empty($_POST['mother_last_name'])) {
                $motherId = $this->personModel->create([
                    'last_name' => $_POST['mother_last_name'],
                    'first_names' => $_POST['mother_first_names'] ?? null,
                    'sex' => 'F',
                    'profession' => $_POST['mother_profession'] ?? null,
                    'domicile' => $_POST['mother_domicile'] ?? null,
                    'nationality' => $_POST['mother_nationality'] ?? 'Béninoise',
                ]);
                $this->db->execute(
                    "INSERT INTO record_participants (id, record_id, person_id, role, display_order, occupation, domicile) VALUES (?, ?, ?, 'mother', 3, ?, ?)",
                    [$this->generateUuid(), $recordId, $motherId, $_POST['mother_profession'] ?? null, $_POST['mother_domicile'] ?? null]
                );
            }

            // Déclarant
            if (!empty($_POST['declarant_last_name'])) {
                $declarantId = $this->personModel->create([
                    'last_name' => $_POST['declarant_last_name'],
                    'first_names' => $_POST['declarant_first_names'] ?? null,
                    'profession' => $_POST['declarant_profession'] ?? null,
                    'domicile' => $_POST['declarant_domicile'] ?? null,
                ]);
                $this->db->execute(
                    "INSERT INTO record_participants (id, record_id, person_id, role, display_order, occupation, domicile) VALUES (?, ?, ?, 'declarant', 4, ?, ?)",
                    [$this->generateUuid(), $recordId, $declarantId, $_POST['declarant_profession'] ?? null, $_POST['declarant_domicile'] ?? null]
                );
            }

            $this->db->commit();

            (new AuditService())->log($this->session->getUserId(), 'create', 'birth_record', $recordId, null, ['record_number' => $recordNumber], $arrondId);

            $this->redirectWithFlash('/births/' . $recordId, 'success', "Acte de naissance {$recordNumber} enregistré avec succès.");
        } catch (\Throwable $e) {
            $this->db->rollback();
            $this->redirectWithFlash('/births/create', 'error', 'Erreur lors de l\'enregistrement : ' . $e->getMessage());
        }
    }

    public function show(string $id): void
    {
        $record = $this->recordModel->findWithRelations($id);
        if (!$record || $record['record_type'] !== 'birth') {
            $this->redirectWithFlash('/births', 'error', 'Acte introuvable.');
            return;
        }
        $this->assertArrondissementAccess($record['arrondissement_id']);

        $birthDetails = $this->db->fetch("SELECT * FROM birth_records WHERE record_id = ?", [$id]);
        $participants = $this->recordModel->getParticipants($id);

        $this->render('births/show', [
            'record' => $record,
            'birthDetails' => $birthDetails,
            'participants' => $participants,
            'pageTitle' => 'Acte N° ' . $record['record_number'],
        ]);
    }

    public function edit(string $id): void
    {
        $record = $this->recordModel->findWithRelations($id);
        if (!$record || $record['record_type'] !== 'birth') {
            $this->redirectWithFlash('/births', 'error', 'Acte introuvable.');
            return;
        }
        $this->assertArrondissementAccess($record['arrondissement_id']);

        if ($record['status'] === 'validated') {
            $this->redirectWithFlash('/births/' . $id, 'error', 'Un acte validé ne peut plus être modifié.');
            return;
        }

        $birthDetails = $this->db->fetch("SELECT * FROM birth_records WHERE record_id = ?", [$id]);
        $participants = $this->recordModel->getParticipants($id);

        $this->render('births/edit', [
            'record' => $record,
            'birthDetails' => $birthDetails,
            'participants' => $participants,
            'pageTitle' => 'Modifier — ' . $record['record_number'],
        ]);
    }

    public function update(string $id): void
    {
        $record = $this->recordModel->find($id);
        if (!$record) {
            $this->redirectWithFlash('/births', 'error', 'Acte introuvable.');
            return;
        }
        $this->assertArrondissementAccess($record['arrondissement_id']);

        $this->db->beginTransaction();
        try {
            $this->recordModel->update($id, [
                'declaration_date' => $_POST['declaration_date'] ?? $record['declaration_date'],
                'remarks' => $_POST['remarks'] ?? $record['remarks'],
            ]);

            $this->db->execute(
                "UPDATE birth_records SET birth_date=?, birth_time=?, birth_place=?, birth_place_detail=?, birth_mode=?, delivery_type=?, notes=? WHERE record_id=?",
                [
                    $_POST['birth_date'], $_POST['birth_time'] ?? null, $_POST['birth_place'],
                    $_POST['birth_place_detail'] ?? null, $_POST['birth_mode'] ?? 'declaration',
                    $_POST['delivery_type'] ?? null, $_POST['notes'] ?? null, $id
                ]
            );

            $this->db->commit();
            (new AuditService())->log($this->session->getUserId(), 'update', 'birth_record', $id);
            $this->redirectWithFlash('/births/' . $id, 'success', 'Acte modifié avec succès.');
        } catch (\Throwable $e) {
            $this->db->rollback();
            $this->redirectWithFlash('/births/' . $id . '/edit', 'error', 'Erreur : ' . $e->getMessage());
        }
    }

    public function validateRecord(string $id): void
    {
        $record = $this->recordModel->find($id);
        if (!$record) {
            $this->redirectWithFlash('/births', 'error', 'Acte introuvable.');
            return;
        }
        $this->assertArrondissementAccess($record['arrondissement_id']);

        $this->recordModel->update($id, [
            'status' => 'validated',
            'validated_by_user_id' => $this->session->getUserId(),
        ]);

        (new AuditService())->log($this->session->getUserId(), 'validate', 'birth_record', $id);
        $this->redirectWithFlash('/births/' . $id, 'success', 'Acte validé avec succès.');
    }
}
