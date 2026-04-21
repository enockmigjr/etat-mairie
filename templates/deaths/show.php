<?php $statusLabels = ['draft'=>'Brouillon','validated'=>'Validé','rejected'=>'Rejeté'];
$roleLabels = ['deceased'=>'Défunt','declarant'=>'Déclarant','witness_1'=>'Témoin 1','witness_2'=>'Témoin 2'];
$placeLabels = ['home'=>'Domicile','hospital'=>'Hôpital','public_place'=>'Lieu public','other'=>'Autre']; ?>
<div class="btn-group" style="margin-bottom:20px;">
<a href="/deaths" class="btn btn-outline btn-sm"><i class="fas fa-arrow-left"></i> Retour</a>
<?php if ($record['status']==='draft' && $session->canWrite()): ?>
<a href="/deaths/<?= $record['id'] ?>/edit" class="btn btn-primary btn-sm"><i class="fas fa-edit"></i> Modifier</a>
<form method="POST" action="/deaths/<?= $record['id'] ?>/validate" class="inline-form"><input type="hidden" name="_csrf_token" value="<?= $csrf_token ?>"><button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Valider ?')"><i class="fas fa-check"></i> Valider</button></form>
<?php endif; ?>
<?php if ($record['status']==='validated'): ?><a href="/pdf/<?= $record['id'] ?>" class="btn btn-accent btn-sm" target="_blank"><i class="fas fa-file-pdf"></i> PDF</a><?php endif; ?>
</div>
<div class="card" style="margin-bottom:20px;"><div class="card-header"><h2>Acte N° <?= htmlspecialchars($record['record_number']) ?></h2><span class="badge badge-<?= $record['status'] ?>"><?= $statusLabels[$record['status']] ?? $record['status'] ?></span></div>
<div class="card-body"><div class="detail-grid">
<div class="detail-section"><h3>Informations du décès</h3>
<div class="detail-row"><span class="detail-label">Date</span><span class="detail-value"><?= $deathDetails['death_date'] ? date('d/m/Y', strtotime($deathDetails['death_date'])) : '—' ?></span></div>
<div class="detail-row"><span class="detail-label">Heure</span><span class="detail-value"><?= $deathDetails['death_time'] ?? '—' ?></span></div>
<div class="detail-row"><span class="detail-label">Lieu</span><span class="detail-value"><?= htmlspecialchars($deathDetails['death_place'] ?? '—') ?></span></div>
<div class="detail-row"><span class="detail-label">Type lieu</span><span class="detail-value"><?= $placeLabels[$deathDetails['death_place_type'] ?? ''] ?? '—' ?></span></div>
<div class="detail-row"><span class="detail-label">Certificat médical</span><span class="detail-value"><?= htmlspecialchars($deathDetails['medical_certificate_number'] ?? '—') ?></span></div>
</div>
<div class="detail-section"><h3>Informations administratives</h3>
<div class="detail-row"><span class="detail-label">Arrondissement</span><span class="detail-value"><?= htmlspecialchars($record['arrondissement_name']) ?></span></div>
<div class="detail-row"><span class="detail-label">Enregistré le</span><span class="detail-value"><?= $record['registration_date'] ? date('d/m/Y', strtotime($record['registration_date'])) : '—' ?></span></div>
</div></div></div></div>
<div class="card"><div class="card-header"><h3><i class="fas fa-users"></i> Participants</h3></div><div class="card-body">
<?php if (!empty($participants)): ?>
<div class="table-container"><table class="data-table"><thead><tr><th>Rôle</th><th>Nom</th><th>Prénoms</th><th>Profession</th><th>Domicile</th></tr></thead><tbody>
<?php foreach ($participants as $p): ?><tr><td><strong><?= $roleLabels[$p['role']] ?? $p['role'] ?></strong></td><td><?= htmlspecialchars($p['last_name'] ?? '—') ?></td><td><?= htmlspecialchars($p['first_names'] ?? '—') ?></td><td><?= htmlspecialchars($p['occupation'] ?? $p['profession'] ?? '—') ?></td><td><?= htmlspecialchars($p['domicile'] ?? '—') ?></td></tr>
<?php endforeach; ?></tbody></table></div><?php else: ?><div class="empty-state"><p>Aucun participant.</p></div><?php endif; ?>
</div></div>
