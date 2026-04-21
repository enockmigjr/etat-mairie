<div class="card"><div class="card-header"><h2><i class="fas fa-edit"></i> Modifier — <?= htmlspecialchars($record['record_number']) ?></h2><a href="/deaths/<?= $record['id'] ?>" class="btn btn-outline btn-sm"><i class="fas fa-arrow-left"></i> Retour</a></div><div class="card-body">
<form method="POST" action="/deaths/<?= $record['id'] ?>"><input type="hidden" name="_csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
<div class="form-grid">
<div class="form-group"><label>Date de décès *</label><input type="date" name="death_date" class="form-control" value="<?= $deathDetails['death_date'] ?? '' ?>" required></div>
<div class="form-group"><label>Heure</label><input type="time" name="death_time" class="form-control" value="<?= $deathDetails['death_time'] ?? '' ?>"></div>
<div class="form-group"><label>Lieu *</label><input type="text" name="death_place" class="form-control" value="<?= htmlspecialchars($deathDetails['death_place'] ?? '') ?>" required></div>
<div class="form-group"><label>Type lieu</label><select name="death_place_type" class="form-control"><?php foreach (['hospital'=>'Hôpital','home'=>'Domicile','public_place'=>'Lieu public','other'=>'Autre'] as $k=>$v): ?><option value="<?= $k ?>" <?= ($deathDetails['death_place_type']??'')===$k?'selected':'' ?>><?= $v ?></option><?php endforeach; ?></select></div>
<div class="form-group"><label>N° certificat médical</label><input type="text" name="medical_certificate_number" class="form-control" value="<?= htmlspecialchars($deathDetails['medical_certificate_number'] ?? '') ?>"></div>
<div class="form-group"><label>N° permis inhumer</label><input type="text" name="burial_permit_number" class="form-control" value="<?= htmlspecialchars($deathDetails['burial_permit_number'] ?? '') ?>"></div>
<div class="form-group"><label>Date déclaration</label><input type="date" name="declaration_date" class="form-control" value="<?= $record['declaration_date'] ?? '' ?>"></div>
</div>
<div class="form-group"><label>Remarques</label><textarea name="remarks" class="form-control" rows="3"><?= htmlspecialchars($record['remarks'] ?? '') ?></textarea></div>
<div class="btn-group"><button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Enregistrer</button><a href="/deaths/<?= $record['id'] ?>" class="btn btn-outline">Annuler</a></div>
</form></div></div>
