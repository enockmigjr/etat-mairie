<?php
/**
 * Fichier : src/Controllers/MarriageController.php
 * Description : MarriageController.php gère les actes de mariage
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

class MarriageController extends Controller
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

        $total = $this->recordModel->countFiltered('marriage', $arrondId, $status, $search);
        $pagination = $this->paginate($total, $page, $perPage);
        $records = $this->recordModel->findPaginated('marriage', $perPage, $pagination['offset'], $arrondId, $status, $search);

        // Construire le query string pour la pagination
        $queryParams = array_filter([
            'status' => $status,
            'search' => $search,
        ], fn($v) => $v !== null && $v !== '');

        $this->render('marriages/index', [
            'records' => $records,
            'pagination' => $pagination,
            'filters' => compact('status', 'search'),
            'queryString' => http_build_query($queryParams),
            'pageTitle' => 'Actes de Mariage',
        ]);
    }

    public function create(): void
    {
        $arrondModel = new Arrondissement();
        $arrondissements = $this->session->isAdminMairie()
            ? $arrondModel->getAllActive()
            : [$arrondModel->find($this->session->getUserArrondissementId())];

        $this->render('marriages/create', [
            'arrondissements' => $arrondissements,
            'pageTitle' => 'Nouvel Acte de Mariage',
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
            $recordNumber = $numbering->getNextNumber($communeId, $arrondId, 'marriage');

            $recordId = $this->recordModel->create([
                'record_type' => 'marriage',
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

            $this->db->execute(
                "INSERT INTO marriage_records (record_id, marriage_date, marriage_time, marriage_place, marriage_form, marriage_regime, age_dispensation, parental_consent_required, contract_notary_name, contract_number, notes)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
                [
                    $recordId, $_POST['marriage_date'], $_POST['marriage_time'] ?? null,
                    $_POST['marriage_place'], $_POST['marriage_form'] ?? 'civil',
                    $_POST['marriage_regime'] ?? 'monogamy_separation_biens',
                    isset($_POST['age_dispensation']) ? 1 : 0,
                    isset($_POST['parental_consent_required']) ? 1 : 0,
                    $_POST['contract_notary_name'] ?? null, $_POST['contract_number'] ?? null,
                    $_POST['notes'] ?? null,
                ]
            );

            // Époux 1
            if (!empty($_POST['spouse1_last_name'])) {
                $s1Id = $this->personModel->create([
                    'last_name' => $_POST['spouse1_last_name'],
                    'first_names' => $_POST['spouse1_first_names'] ?? null,
                    'sex' => $_POST['spouse1_sex'] ?? 'M',
                    'date_of_birth' => $_POST['spouse1_dob'] ?? null,
                    'place_of_birth' => $_POST['spouse1_pob'] ?? null,
                    'profession' => $_POST['spouse1_profession'] ?? null,
                    'domicile' => $_POST['spouse1_domicile'] ?? null,
                    'nationality' => $_POST['spouse1_nationality'] ?? 'Béninoise',
                ]);
                $this->db->execute(
                    "INSERT INTO record_participants (id, record_id, person_id, role, display_order, is_primary, occupation, domicile) VALUES (?, ?, ?, 'spouse_1', 1, TRUE, ?, ?)",
                    [$this->generateUuid(), $recordId, $s1Id, $_POST['spouse1_profession'] ?? null, $_POST['spouse1_domicile'] ?? null]
                );
            }

            // Époux 2
            if (!empty($_POST['spouse2_last_name'])) {
                $s2Id = $this->personModel->create([
                    'last_name' => $_POST['spouse2_last_name'],
                    'first_names' => $_POST['spouse2_first_names'] ?? null,
                    'sex' => $_POST['spouse2_sex'] ?? 'F',
                    'date_of_birth' => $_POST['spouse2_dob'] ?? null,
                    'place_of_birth' => $_POST['spouse2_pob'] ?? null,
                    'profession' => $_POST['spouse2_profession'] ?? null,
                    'domicile' => $_POST['spouse2_domicile'] ?? null,
                    'nationality' => $_POST['spouse2_nationality'] ?? 'Béninoise',
                ]);
                $this->db->execute(
                    "INSERT INTO record_participants (id, record_id, person_id, role, display_order, is_primary, occupation, domicile) VALUES (?, ?, ?, 'spouse_2', 2, TRUE, ?, ?)",
                    [$this->generateUuid(), $recordId, $s2Id, $_POST['spouse2_profession'] ?? null, $_POST['spouse2_domicile'] ?? null]
                );
            }

            $this->db->commit();
            (new AuditService())->log($this->session->getUserId(), 'create', 'marriage_record', $recordId, null, ['record_number' => $recordNumber], $arrondId);
            $this->redirectWithFlash('/marriages/' . $recordId, 'success', "Acte de mariage {$recordNumber} enregistré.");
        } catch (\Throwable $e) {
            $this->db->rollback();
            $this->redirectWithFlash('/marriages/create', 'error', 'Erreur : ' . $e->getMessage());
        }
    }

    public function show(string $id): void
    {
        $record = $this->recordModel->findWithRelations($id);
        if (!$record || $record['record_type'] !== 'marriage') {
            $this->redirectWithFlash('/marriages', 'error', 'Acte introuvable.');
            return;
        }
        $this->assertArrondissementAccess($record['arrondissement_id']);

        $marriageDetails = $this->db->fetch("SELECT * FROM marriage_records WHERE record_id = ?", [$id]);
        $participants = $this->recordModel->getParticipants($id);

        $this->render('marriages/show', [
            'record' => $record,
            'marriageDetails' => $marriageDetails,
            'participants' => $participants,
            'pageTitle' => 'Acte N° ' . $record['record_number'],
        ]);
    }

    public function edit(string $id): void
    {
        $record = $this->recordModel->findWithRelations($id);
        if (!$record || $record['record_type'] !== 'marriage') {
            $this->redirectWithFlash('/marriages', 'error', 'Acte introuvable.');
            return;
        }
        $this->assertArrondissementAccess($record['arrondissement_id']);

        if ($record['status'] === 'validated') {
            $this->redirectWithFlash('/marriages/' . $id, 'error', 'Un acte validé ne peut plus être modifié.');
            return;
        }

        $marriageDetails = $this->db->fetch("SELECT * FROM marriage_records WHERE record_id = ?", [$id]);
        $participants = $this->recordModel->getParticipants($id);

        $this->render('marriages/edit', [
            'record' => $record,
            'marriageDetails' => $marriageDetails,
            'participants' => $participants,
            'pageTitle' => 'Modifier — ' . $record['record_number'],
        ]);
    }

    public function update(string $id): void
    {
        $record = $this->recordModel->find($id);
        if (!$record) {
            $this->redirectWithFlash('/marriages', 'error', 'Acte introuvable.');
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
                "UPDATE marriage_records SET marriage_date=?, marriage_time=?, marriage_place=?, marriage_form=?, marriage_regime=?, notes=? WHERE record_id=?",
                [
                    $_POST['marriage_date'], $_POST['marriage_time'] ?? null, $_POST['marriage_place'],
                    $_POST['marriage_form'] ?? 'civil', $_POST['marriage_regime'] ?? 'monogamy_separation_biens',
                    $_POST['notes'] ?? null, $id
                ]
            );

            $this->db->commit();
            (new AuditService())->log($this->session->getUserId(), 'update', 'marriage_record', $id);
            $this->redirectWithFlash('/marriages/' . $id, 'success', 'Acte modifié.');
        } catch (\Throwable $e) {
            $this->db->rollback();
            $this->redirectWithFlash('/marriages/' . $id . '/edit', 'error', 'Erreur : ' . $e->getMessage());
        }
    }

    public function validateRecord(string $id): void
    {
        $record = $this->recordModel->find($id);
        if (!$record) {
            $this->redirectWithFlash('/marriages', 'error', 'Acte introuvable.');
            return;
        }
        $this->assertArrondissementAccess($record['arrondissement_id']);

        $this->recordModel->update($id, ['status' => 'validated', 'validated_by_user_id' => $this->session->getUserId()]);
        (new AuditService())->log($this->session->getUserId(), 'validate', 'marriage_record', $id);
        $this->redirectWithFlash('/marriages/' . $id, 'success', 'Acte validé.');
    }
}
