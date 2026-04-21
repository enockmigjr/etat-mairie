<?php $statusLabels = ['active'=>'Actif','suspended'=>'Suspendu','pending'=>'En attente','blocked'=>'Bloqué']; ?>
<div class="card"><div class="card-header"><h3><i class="fas fa-users-cog"></i> Utilisateurs</h3><a href="/users/create" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Nouvel utilisateur</a></div>
<div class="card-body">
<form method="GET" action="/users" class="filters-bar">
<div class="form-group"><label>Arrondissement</label><select name="arrondissement_id" class="form-control"><option value="">Tous</option><?php foreach ($arrondissements as $a): ?><option value="<?= $a['id'] ?>" <?= ($filters['arrondId']??'')==$a['id']?'selected':'' ?>><?= htmlspecialchars($a['name']) ?></option><?php endforeach; ?></select></div>
<div class="form-group"><label>Rôle</label><select name="role" class="form-control"><option value="">Tous</option><?php foreach ($roles as $r): ?><option value="<?= $r['code'] ?>" <?= ($filters['roleCode']??'')===$r['code']?'selected':'' ?>><?= htmlspecialchars($r['name']) ?></option><?php endforeach; ?></select></div>
<button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-filter"></i> Filtrer</button></form>
<?php if (empty($users)): ?><div class="empty-state"><i class="fas fa-users"></i><p>Aucun utilisateur.</p></div>
<?php else: ?><div class="table-container"><table class="data-table"><thead><tr><th>Nom complet</th><th>Identifiant</th><th>Rôle</th><th>Arrondissement</th><th>Statut</th><th>Dernière connexion</th><th>Actions</th></tr></thead><tbody>
<?php foreach ($users as $u): ?><tr>
<td><strong><?= htmlspecialchars($u['first_name'] . ' ' . $u['last_name']) ?></strong></td>
<td><?= htmlspecialchars($u['username']) ?></td>
<td><?= htmlspecialchars($u['role_name']) ?></td>
<td><?= htmlspecialchars($u['arrondissement_name'] ?? 'Mairie centrale') ?></td>
<td><span class="badge badge-<?= $u['status'] ?>"><?= $statusLabels[$u['status']] ?? $u['status'] ?></span></td>
<td><?= $u['last_login_at'] ? date('d/m/Y H:i', strtotime($u['last_login_at'])) : 'Jamais' ?></td>
<td class="actions">
<a href="/users/<?= $u['id'] ?>/edit" class="action-btn" title="Modifier"><i class="fas fa-edit"></i></a>
<form method="POST" action="/users/<?= $u['id'] ?>/toggle" class="inline-form"><input type="hidden" name="_csrf_token" value="<?= $csrf_token ?>">
<button type="submit" class="action-btn <?= $u['status']==='active'?'danger':'' ?>" title="<?= $u['status']==='active'?'Suspendre':'Activer' ?>"><i class="fas fa-<?= $u['status']==='active'?'ban':'check' ?>"></i></button></form>
</td></tr><?php endforeach; ?></tbody></table></div>
<?php require ROOT_PATH . '/templates/partials/pagination.php'; endif; ?>
</div></div>
