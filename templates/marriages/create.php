<div class="card"><div class="card-header"><h2><i class="fas fa-ring"></i> Nouvel Acte de Mariage</h2><a href="/marriages" class="btn btn-outline btn-sm"><i class="fas fa-arrow-left"></i> Retour</a></div><div class="card-body">
<form method="POST" action="/marriages"><input type="hidden" name="_csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
<div class="form-section"><div class="form-section-title"><i class="fas fa-map-marker-alt"></i> Arrondissement & Date</div><div class="form-grid">
<div class="form-group"><label>Arrondissement *</label><select name="arrondissement_id" class="form-control" required><?php foreach ($arrondissements as $a): ?><option value="<?= $a['id'] ?>"><?= htmlspecialchars($a['name']) ?></option><?php endforeach; ?></select></div>
<div class="form-group"><label>Date de mariage *</label><input type="date" name="marriage_date" class="form-control" required></div>
<div class="form-group"><label>Heure</label><input type="time" name="marriage_time" class="form-control"></div>
<div class="form-group"><label>Lieu *</label><input type="text" name="marriage_place" class="form-control" required placeholder="Ex: Mairie du 3ème Arrondissement"></div>
<div class="form-group"><label>Forme</label><select name="marriage_form" class="form-control"><option value="civil">Civil</option><option value="transcribed">Transcrit</option><option value="customary_transcribed">Coutumier transcrit</option></select></div>
<div class="form-group"><label>Régime</label><select name="marriage_regime" class="form-control"><option value="monogamy_separation_biens">Monogamie - Séparation de biens</option><option value="monogamy_communautaire">Monogamie - Communautaire</option><option value="polygamy">Polygamie</option><option value="customary">Coutumier</option></select></div>
</div></div>
<div class="form-section"><div class="form-section-title"><i class="fas fa-male"></i> Époux</div><div class="form-grid">
<div class="form-group"><label>Nom *</label><input type="text" name="spouse1_last_name" class="form-control" required></div>
<div class="form-group"><label>Prénoms *</label><input type="text" name="spouse1_first_names" class="form-control" required></div>
<div class="form-group"><label>Date naissance</label><input type="date" name="spouse1_dob" class="form-control"></div>
<div class="form-group"><label>Lieu naissance</label><input type="text" name="spouse1_pob" class="form-control"></div>
<div class="form-group"><label>Profession</label><input type="text" name="spouse1_profession" class="form-control"></div>
<div class="form-group"><label>Domicile</label><input type="text" name="spouse1_domicile" class="form-control"></div>
</div></div>
<div class="form-section"><div class="form-section-title"><i class="fas fa-female"></i> Épouse</div><div class="form-grid">
<div class="form-group"><label>Nom *</label><input type="text" name="spouse2_last_name" class="form-control" required></div>
<div class="form-group"><label>Prénoms *</label><input type="text" name="spouse2_first_names" class="form-control" required></div>
<div class="form-group"><label>Date naissance</label><input type="date" name="spouse2_dob" class="form-control"></div>
<div class="form-group"><label>Lieu naissance</label><input type="text" name="spouse2_pob" class="form-control"></div>
<div class="form-group"><label>Profession</label><input type="text" name="spouse2_profession" class="form-control"></div>
<div class="form-group"><label>Domicile</label><input type="text" name="spouse2_domicile" class="form-control"></div>
</div></div>
<div class="form-group"><label>Remarques</label><textarea name="remarks" class="form-control" rows="3"></textarea></div>
<div class="btn-group"><button type="submit" class="btn btn-primary btn-lg"><i class="fas fa-save"></i> Enregistrer</button><a href="/marriages" class="btn btn-outline btn-lg">Annuler</a></div>
</form></div></div>
