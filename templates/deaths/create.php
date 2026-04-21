<div class="card"><div class="card-header"><h2><i class="fas fa-cross"></i> Nouvel Acte de Décès</h2><a href="/deaths" class="btn btn-outline btn-sm"><i class="fas fa-arrow-left"></i> Retour</a></div><div class="card-body">
<form method="POST" action="/deaths"><input type="hidden" name="_csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
<div class="form-section"><div class="form-section-title"><i class="fas fa-map-marker-alt"></i> Arrondissement</div><div class="form-grid">
<div class="form-group"><label>Arrondissement *</label><select name="arrondissement_id" class="form-control" required><?php foreach ($arrondissements as $a): ?><option value="<?= $a['id'] ?>"><?= htmlspecialchars($a['name']) ?></option><?php endforeach; ?></select></div>
<div class="form-group"><label>Date déclaration</label><input type="date" name="declaration_date" class="form-control" value="<?= date('Y-m-d') ?>"></div>
</div></div>
<div class="form-section"><div class="form-section-title"><i class="fas fa-cross"></i> Informations du décès</div><div class="form-grid">
<div class="form-group"><label>Date de décès *</label><input type="date" name="death_date" class="form-control" required></div>
<div class="form-group"><label>Heure</label><input type="time" name="death_time" class="form-control"></div>
<div class="form-group"><label>Lieu *</label><input type="text" name="death_place" class="form-control" required></div>
<div class="form-group"><label>Type de lieu</label><select name="death_place_type" class="form-control"><option value="hospital">Hôpital</option><option value="home">Domicile</option><option value="public_place">Lieu public</option><option value="other">Autre</option></select></div>
<div class="form-group"><label>N° certificat médical</label><input type="text" name="medical_certificate_number" class="form-control"></div>
<div class="form-group"><label>N° permis d'inhumer</label><input type="text" name="burial_permit_number" class="form-control"></div>
</div></div>
<div class="form-section"><div class="form-section-title"><i class="fas fa-user"></i> Défunt</div><div class="form-grid">
<div class="form-group"><label>Nom *</label><input type="text" name="deceased_last_name" class="form-control" required></div>
<div class="form-group"><label>Prénoms</label><input type="text" name="deceased_first_names" class="form-control"></div>
<div class="form-group"><label>Sexe</label><select name="deceased_sex" class="form-control"><option value="M">Masculin</option><option value="F">Féminin</option></select></div>
<div class="form-group"><label>Âge au décès</label><input type="number" name="deceased_age" class="form-control" min="0"></div>
<div class="form-group"><label>Date naissance</label><input type="date" name="deceased_dob" class="form-control"></div>
<div class="form-group"><label>Lieu naissance</label><input type="text" name="deceased_pob" class="form-control"></div>
<div class="form-group"><label>Profession</label><input type="text" name="deceased_profession" class="form-control"></div>
<div class="form-group"><label>Domicile</label><input type="text" name="deceased_domicile" class="form-control"></div>
<div class="form-group"><label>Situation matrimoniale</label><select name="deceased_marital_status" class="form-control"><option value="single">Célibataire</option><option value="married">Marié(e)</option><option value="divorced">Divorcé(e)</option><option value="widowed">Veuf/Veuve</option></select></div>
</div></div>
<div class="form-section"><div class="form-section-title"><i class="fas fa-user-tie"></i> Déclarant</div><div class="form-grid">
<div class="form-group"><label>Nom</label><input type="text" name="declarant_last_name" class="form-control"></div>
<div class="form-group"><label>Prénoms</label><input type="text" name="declarant_first_names" class="form-control"></div>
<div class="form-group"><label>Profession</label><input type="text" name="declarant_profession" class="form-control"></div>
<div class="form-group"><label>Domicile</label><input type="text" name="declarant_domicile" class="form-control"></div>
<div class="form-group"><label>Qualité</label><input type="text" name="declarant_quality" class="form-control" placeholder="Ex: Fils, Médecin..."></div>
</div></div>
<div class="form-group"><label>Remarques</label><textarea name="remarks" class="form-control" rows="3"></textarea></div>
<div class="btn-group"><button type="submit" class="btn btn-primary btn-lg"><i class="fas fa-save"></i> Enregistrer</button><a href="/deaths" class="btn btn-outline btn-lg">Annuler</a></div>
</form></div></div>
