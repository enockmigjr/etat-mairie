<div class="card"><div class="card-header"><h2><i class="fas fa-user-edit"></i> Modifier — <?= htmlspecialchars($editUser['first_name'] . ' ' . $editUser['last_name']) ?></h2><a href="/users" class="btn btn-outline btn-sm"><i class="fas fa-arrow-left"></i> Retour</a></div><div class="card-body">
<form method="POST" action="/users/<?= $editUser['id'] ?>"><input type="hidden" name="_csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
<div class="form-grid">
<div class="form-group"><label>Prénom *</label><input type="text" name="first_name" class="form-control" value="<?= htmlspecialchars($editUser['first_name']) ?>" required></div>
<div class="form-group"><label>Nom *</label><input type="text" name="last_name" class="form-control" value="<?= htmlspecialchars($editUser['last_name']) ?>" required></div>
<div class="form-group"><label>Email</label><input type="email" name="email" class="form-control" value="<?= htmlspecialchars($editUser['email'] ?? '') ?>"></div>
<div class="form-group"><label>Téléphone</label><input type="tel" name="phone" class="form-control" value="<?= htmlspecialchars($editUser['phone'] ?? '') ?>"></div>
<div class="form-group"><label>Rôle *</label><select name="role_id" class="form-control" required><?php foreach ($roles as $r): ?><option value="<?= $r['id'] ?>" <?= $editUser['role_id']==$r['id']?'selected':'' ?>><?= htmlspecialchars($r['name']) ?></option><?php endforeach; ?></select></div>
<div class="form-group"><label>Arrondissement</label><select name="arrondissement_id" class="form-control"><option value="">— Mairie centrale —</option><?php foreach ($arrondissements as $a): ?><option value="<?= $a['id'] ?>" <?= ($editUser['arrondissement_id']??'')==$a['id']?'selected':'' ?>><?= htmlspecialchars($a['name']) ?></option><?php endforeach; ?></select></div>
<div class="form-group"><label>Nouveau mot de passe</label><input type="password" name="password" class="form-control" minlength="8"><small style="color:var(--text-muted);font-size:11px;">Laisser vide pour ne pas modifier</small></div>
</div>
<div class="btn-group"><button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Enregistrer</button><a href="/users" class="btn btn-outline">Annuler</a></div>
</form></div></div>
