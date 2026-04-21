<div class="card"><div class="card-header"><h2><i class="fas fa-user-plus"></i> Nouvel Utilisateur</h2><a href="/users" class="btn btn-outline btn-sm"><i class="fas fa-arrow-left"></i> Retour</a></div><div class="card-body">
<form method="POST" action="/users"><input type="hidden" name="_csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
<div class="form-grid">
<div class="form-group"><label>Identifiant *</label><input type="text" name="username" class="form-control" required placeholder="Ex: jdupont"></div>
<div class="form-group"><label>Mot de passe *</label><input type="password" name="password" class="form-control" required minlength="8"><small style="color:var(--text-muted);font-size:11px;">Min. 8 car., 1 maj., 1 min., 1 chiffre, 1 spécial</small></div>
<div class="form-group"><label>Prénom *</label><input type="text" name="first_name" class="form-control" required></div>
<div class="form-group"><label>Nom *</label><input type="text" name="last_name" class="form-control" required></div>
<div class="form-group"><label>Email</label><input type="email" name="email" class="form-control"></div>
<div class="form-group"><label>Téléphone</label><input type="tel" name="phone" class="form-control"></div>
<div class="form-group"><label>Rôle *</label><select name="role_id" id="role_select" class="form-control" required><?php foreach ($roles as $r): ?><option value="<?= $r['id'] ?>" data-code="<?= $r['code'] ?>"><?= htmlspecialchars($r['name']) ?></option><?php endforeach; ?></select></div>
<div class="form-group" id="arrondissement_group"><label>Arrondissement *</label><select name="arrondissement_id" class="form-control"><?php foreach ($arrondissements as $a): ?><option value="<?= $a['id'] ?>"><?= htmlspecialchars($a['name']) ?></option><?php endforeach; ?></select></div>
</div>
<div class="btn-group"><button type="submit" class="btn btn-primary btn-lg"><i class="fas fa-save"></i> Créer l'utilisateur</button><a href="/users" class="btn btn-outline btn-lg">Annuler</a></div>
</form></div></div>
<script>
document.getElementById('role_select').addEventListener('change', function() {
    const code = this.options[this.selectedIndex].dataset.code;
    document.getElementById('arrondissement_group').style.display = code === 'admin_mairie' ? 'none' : '';
});
document.getElementById('role_select').dispatchEvent(new Event('change'));
</script>
