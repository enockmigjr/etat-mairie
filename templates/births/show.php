<?php
$statusLabels = ['draft'=>'Brouillon','validated'=>'Validé','rejected'=>'Rejeté'];
$sexLabels = ['M'=>'Masculin','F'=>'Féminin','unknown'=>'Non renseigné'];
$roleLabels = ['child'=>'Enfant','father'=>'Père','mother'=>'Mère','declarant'=>'Déclarant','witness_1'=>'Témoin 1','witness_2'=>'Témoin 2','officer'=>'Officier'];
$modeLabels = ['declaration'=>'Déclaration','transcription'=>'Transcription','reconstitution'=>'Reconstitution','correction'=>'Correction'];
?>

<div class="btn-group" style="margin-bottom:20px;">
    <a href="/births" class="btn btn-outline btn-sm"><i class="fas fa-arrow-left"></i> Retour à la liste</a>
    <?php if ($record['status'] === 'draft' && $session->canWrite()): ?>
    <a href="/births/<?= $record['id'] ?>/edit" class="btn btn-primary btn-sm"><i class="fas fa-edit"></i> Modifier</a>
    <form method="POST" action="/births/<?= $record['id'] ?>/validate" class="inline-form">
        <input type="hidden" name="_csrf_token" value="<?= $csrf_token ?>">
        <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Valider cet acte ?')"><i class="fas fa-check"></i> Valider</button>
    </form>
    <?php endif; ?>
    <?php if ($record['status'] === 'validated'): ?>
    <a href="/pdf/<?= $record['id'] ?>" class="btn btn-accent btn-sm" target="_blank"><i class="fas fa-file-pdf"></i> Générer PDF</a>
    <a href="/pdf/<?= $record['id'] ?>/download" class="btn btn-outline btn-sm"><i class="fas fa-download"></i> Télécharger</a>
    <?php endif; ?>
</div>

<div class="card" style="margin-bottom:20px;">
    <div class="card-header">
        <h2>Acte N° <?= htmlspecialchars($record['record_number']) ?></h2>
        <span class="badge badge-<?= $record['status'] ?>"><?= $statusLabels[$record['status']] ?? $record['status'] ?></span>
    </div>
    <div class="card-body">
        <div class="detail-grid">
            <div class="detail-section">
                <h3>Informations de l'acte</h3>
                <div class="detail-row"><span class="detail-label">N° Acte</span><span class="detail-value"><?= htmlspecialchars($record['record_number']) ?></span></div>
                <div class="detail-row"><span class="detail-label">Arrondissement</span><span class="detail-value"><?= htmlspecialchars($record['arrondissement_name']) ?></span></div>
                <div class="detail-row"><span class="detail-label">Date déclaration</span><span class="detail-value"><?= $record['declaration_date'] ? date('d/m/Y', strtotime($record['declaration_date'])) : '—' ?></span></div>
                <div class="detail-row"><span class="detail-label">Date enregistrement</span><span class="detail-value"><?= $record['registration_date'] ? date('d/m/Y', strtotime($record['registration_date'])) : '—' ?></span></div>
                <div class="detail-row"><span class="detail-label">Mode</span><span class="detail-value"><?= $modeLabels[$birthDetails['birth_mode'] ?? ''] ?? '—' ?></span></div>
            </div>
            <div class="detail-section">
                <h3>Détails de la naissance</h3>
                <div class="detail-row"><span class="detail-label">Date de naissance</span><span class="detail-value"><?= $birthDetails['birth_date'] ? date('d/m/Y', strtotime($birthDetails['birth_date'])) : '—' ?></span></div>
                <div class="detail-row"><span class="detail-label">Heure</span><span class="detail-value"><?= $birthDetails['birth_time'] ?? '—' ?></span></div>
                <div class="detail-row"><span class="detail-label">Lieu</span><span class="detail-value"><?= htmlspecialchars($birthDetails['birth_place'] ?? '—') ?></span></div>
                <div class="detail-row"><span class="detail-label">Détail lieu</span><span class="detail-value"><?= htmlspecialchars($birthDetails['birth_place_detail'] ?? '—') ?></span></div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header"><h3><i class="fas fa-users"></i> Participants</h3></div>
    <div class="card-body">
        <?php if (empty($participants)): ?>
        <div class="empty-state"><p>Aucun participant enregistré.</p></div>
        <?php else: ?>
        <div class="table-container">
            <table class="data-table">
                <thead><tr><th>Rôle</th><th>Nom</th><th>Prénoms</th><th>Sexe</th><th>Profession</th><th>Domicile</th></tr></thead>
                <tbody>
                <?php foreach ($participants as $p): ?>
                <tr>
                    <td><strong><?= $roleLabels[$p['role']] ?? $p['role'] ?></strong></td>
                    <td><?= htmlspecialchars($p['last_name'] ?? '—') ?></td>
                    <td><?= htmlspecialchars($p['first_names'] ?? '—') ?></td>
                    <td><?= $sexLabels[$p['sex'] ?? 'unknown'] ?? '—' ?></td>
                    <td><?= htmlspecialchars($p['occupation'] ?? $p['profession'] ?? '—') ?></td>
                    <td><?= htmlspecialchars($p['domicile'] ?? '—') ?></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>
