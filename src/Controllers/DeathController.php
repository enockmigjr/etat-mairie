<?php
/**
 * Fichier : src/Controllers/DeathController.php
 * Description : DeathController.php gère les actes de décès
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

class DeathController extends Controller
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

        $total = $this->recordModel->countFiltered('death', $arrondId, $status, $search);
        $pagination = $this->paginate($total, $page, $perPage);
        $records = $this->recordModel->findPaginated('death', $perPage, $pagination['offset'], $arrondId, $status, $search);

        // Construire le query string pour la pagination
        $queryParams = array_filter([
            'status' => $status,
            'search' => $search,
        ], fn($v) => $v !== null && $v !== '');

        $this->render('deaths/index', [
            'records' => $records, 'pagination' => $pagination,
            'filters' => compact('status', 'search'),
            'queryString' => http_build_query($queryParams),
            'pageTitle' => 'Actes de Décès',
        ]);
    }

    public function create(): void
    {
        $arrondModel = new Arrondissement();
        $arrondissements = $this->session->isAdminMairie()
            ? $arrondModel->getAllActive()
            : [$arrondModel->find($this->session->getUserArrondissementId())];

        $this->render('deaths/create', [
            'arrondissements' => $arrondissements,
            'pageTitle' => 'Nouvel Acte de Décès',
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

            $numbering = new NumberingService();
            $recordNumber = $numbering->getNextNumber($communeId, $arrondId, 'death');

            $recordId = $this->recordModel->create([
                'record_type' => 'death', 'record_number' => $recordNumber,
                'commune_id' => $communeId, 'arrondissement_id' => $arrondId,
                'status' => 'draft', 'declaration_date' => $_POST['declaration_date'] ?? date('Y-m-d'),
                'registration_date' => date('Y-m-d'), 'declared_by_user_id' => $this->session->getUserId(),
                'qr_token' => bin2hex(random_bytes(32)), 'remarks' => $_POST['remarks'] ?? null,
            ]);

            $this->db->execute(
                "INSERT INTO death_records (record_id, death_date, death_time, death_place, death_place_type, burial_permit_number, medical_certificate_number, declarant_quality, notes)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)",
                [$recordId, $_POST['death_date'], $_POST['death_time'] ?? null, $_POST['death_place'],
                 $_POST['death_place_type'] ?? 'other', $_POST['burial_permit_number'] ?? null,
                 $_POST['medical_certificate_number'] ?? null, $_POST['declarant_quality'] ?? null, $_POST['notes'] ?? null]
            );

            // Défunt
            $deceasedId = $this->personModel->create([
                'last_name' => $_POST['deceased_last_name'], 'first_names' => $_POST['deceased_first_names'] ?? null,
                'sex' => $_POST['deceased_sex'] ?? 'unknown', 'date_of_birth' => $_POST['deceased_dob'] ?? null,
                'place_of_birth' => $_POST['deceased_pob'] ?? null, 'profession' => $_POST['deceased_profession'] ?? null,
                'domicile' => $_POST['deceased_domicile'] ?? null, 'nationality' => $_POST['deceased_nationality'] ?? 'Béninoise',
                'marital_status' => $_POST['deceased_marital_status'] ?? 'unknown',
            ]);
            $this->db->execute(
                "INSERT INTO record_participants (id, record_id, person_id, role, display_order, is_primary, age_at_event) VALUES (?, ?, ?, 'deceased', 1, TRUE, ?)",
                [$this->generateUuid(), $recordId, $deceasedId, $_POST['deceased_age'] ?? null]
            );

            // Déclarant
            if (!empty($_POST['declarant_last_name'])) {
                $declId = $this->personModel->create([
                    'last_name' => $_POST['declarant_last_name'], 'first_names' => $_POST['declarant_first_names'] ?? null,
                    'profession' => $_POST['declarant_profession'] ?? null, 'domicile' => $_POST['declarant_domicile'] ?? null,
                ]);
                $this->db->execute(
                    "INSERT INTO record_participants (id, record_id, person_id, role, display_order, occupation, domicile) VALUES (?, ?, ?, 'declarant', 2, ?, ?)",
                    [$this->generateUuid(), $recordId, $declId, $_POST['declarant_profession'] ?? null, $_POST['declarant_domicile'] ?? null]
                );
            }

            $this->db->commit();
            (new AuditService())->log($this->session->getUserId(), 'create', 'death_record', $recordId, null, ['record_number' => $recordNumber], $arrondId);
            $this->redirectWithFlash('/deaths/' . $recordId, 'success', "Acte de décès {$recordNumber} enregistré.");
        } catch (\Throwable $e) {
            $this->db->rollback();
            $this->redirectWithFlash('/deaths/create', 'error', 'Erreur : ' . $e->getMessage());
        }
    }

    public function show(string $id): void
    {
        $record = $this->recordModel->findWithRelations($id);
        if (!$record || $record['record_type'] !== 'death') {
            $this->redirectWithFlash('/deaths', 'error', 'Acte introuvable.');
            return;
        }
        $this->assertArrondissementAccess($record['arrondissement_id']);

        $deathDetails = $this->db->fetch("SELECT * FROM death_records WHERE record_id = ?", [$id]);
        $participants = $this->recordModel->getParticipants($id);

        $this->render('deaths/show', [
            'record' => $record, 'deathDetails' => $deathDetails,
            'participants' => $participants, 'pageTitle' => 'Acte N° ' . $record['record_number'],
        ]);
    }

    public function edit(string $id): void
    {
        $record = $this->recordModel->findWithRelations($id);
        if (!$record || $record['record_type'] !== 'death') {
            $this->redirectWithFlash('/deaths', 'error', 'Acte introuvable.');
            return;
        }
        $this->assertArrondissementAccess($record['arrondissement_id']);

        if ($record['status'] === 'validated') {
            $this->redirectWithFlash('/deaths/' . $id, 'error', 'Un acte validé ne peut plus être modifié.');
            return;
        }

        $deathDetails = $this->db->fetch("SELECT * FROM death_records WHERE record_id = ?", [$id]);
        $participants = $this->recordModel->getParticipants($id);

        $this->render('deaths/edit', [
            'record' => $record, 'deathDetails' => $deathDetails,
            'participants' => $participants, 'pageTitle' => 'Modifier — ' . $record['record_number'],
        ]);
    }

    public function update(string $id): void
    {
        $record = $this->recordModel->find($id);
        if (!$record) {
            $this->redirectWithFlash('/deaths', 'error', 'Acte introuvable.');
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
                "UPDATE death_records SET death_date=?, death_time=?, death_place=?, death_place_type=?, burial_permit_number=?, medical_certificate_number=?, notes=? WHERE record_id=?",
                [
                    $_POST['death_date'], $_POST['death_time'] ?? null, $_POST['death_place'],
                    $_POST['death_place_type'] ?? 'other', $_POST['burial_permit_number'] ?? null,
                    $_POST['medical_certificate_number'] ?? null, $_POST['notes'] ?? null, $id
                ]
            );

            $this->db->commit();
            (new AuditService())->log($this->session->getUserId(), 'update', 'death_record', $id);
            $this->redirectWithFlash('/deaths/' . $id, 'success', 'Acte modifié.');
        } catch (\Throwable $e) {
            $this->db->rollback();
            $this->redirectWithFlash('/deaths/' . $id . '/edit', 'error', 'Erreur : ' . $e->getMessage());
        }
    }

    public function validateRecord(string $id): void
    {
        $record = $this->recordModel->find($id);
        if (!$record) {
            $this->redirectWithFlash('/deaths', 'error', 'Acte introuvable.');
            return;
        }
        $this->assertArrondissementAccess($record['arrondissement_id']);

        $this->recordModel->update($id, ['status' => 'validated', 'validated_by_user_id' => $this->session->getUserId()]);
        (new AuditService())->log($this->session->getUserId(), 'validate', 'death_record', $id);
        $this->redirectWithFlash('/deaths/' . $id, 'success', 'Acte validé.');
    }
}
