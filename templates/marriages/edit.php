<div class="card"><div class="card-header"><h2><i class="fas fa-edit"></i> Modifier — <?= htmlspecialchars($record['record_number']) ?></h2><a href="/marriages/<?= $record['id'] ?>" class="btn btn-outline btn-sm"><i class="fas fa-arrow-left"></i> Retour</a></div><div class="card-body">
<form method="POST" action="/marriages/<?= $record['id'] ?>"><input type="hidden" name="_csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
<div class="form-grid">
<div class="form-group"><label>Date de mariage *</label><input type="date" name="marriage_date" class="form-control" value="<?= $marriageDetails['marriage_date'] ?? '' ?>" required></div>
<div class="form-group"><label>Heure</label><input type="time" name="marriage_time" class="form-control" value="<?= $marriageDetails['marriage_time'] ?? '' ?>"></div>
<div class="form-group"><label>Lieu *</label><input type="text" name="marriage_place" class="form-control" value="<?= htmlspecialchars($marriageDetails['marriage_place'] ?? '') ?>" required></div>
<div class="form-group"><label>Forme</label><select name="marriage_form" class="form-control"><?php foreach (['civil'=>'Civil','transcribed'=>'Transcrit','customary_transcribed'=>'Coutumier transcrit'] as $k=>$v): ?><option value="<?= $k ?>" <?= ($marriageDetails['marriage_form']??'')===$k?'selected':'' ?>><?= $v ?></option><?php endforeach; ?></select></div>
<div class="form-group"><label>Régime</label><select name="marriage_regime" class="form-control"><?php foreach (['monogamy_separation_biens'=>'Séparation de biens','monogamy_communautaire'=>'Communautaire','polygamy'=>'Polygamie','customary'=>'Coutumier'] as $k=>$v): ?><option value="<?= $k ?>" <?= ($marriageDetails['marriage_regime']??'')===$k?'selected':'' ?>><?= $v ?></option><?php endforeach; ?></select></div>
<div class="form-group"><label>Date déclaration</label><input type="date" name="declaration_date" class="form-control" value="<?= $record['declaration_date'] ?? '' ?>"></div>
</div>
<div class="form-group"><label>Remarques</label><textarea name="remarks" class="form-control" rows="3"><?= htmlspecialchars($record['remarks'] ?? '') ?></textarea></div>
<div class="btn-group"><button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Enregistrer</button><a href="/marriages/<?= $record['id'] ?>" class="btn btn-outline">Annuler</a></div>
</form></div></div>
