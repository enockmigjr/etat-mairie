<?php $actionLabels = ['create'=>'Création','update'=>'Modification','delete'=>'Suppression','validate'=>'Validation','reject'=>'Rejet','login'=>'Connexion','logout'=>'Déconnexion','print'=>'Impression','export'=>'Export']; ?>
<div class="card"><div class="card-header"><h3><i class="fas fa-history"></i> Journal d'Audit</h3></div><div class="card-body">
<form method="GET" action="/audit" class="filters-bar">
<div class="form-group"><label>Action</label><select name="action" class="form-control"><option value="">Toutes</option><?php foreach ($actionLabels as $k=>$v): ?><option value="<?= $k ?>" <?= ($filters['action']??'')===$k?'selected':'' ?>><?= $v ?></option><?php endforeach; ?></select></div>
<div class="form-group"><label>Du</label><input type="date" name="date_from" class="form-control" value="<?= htmlspecialchars($filters['dateFrom'] ?? '') ?>"></div>
<div class="form-group"><label>Au</label><input type="date" name="date_to" class="form-control" value="<?= htmlspecialchars($filters['dateTo'] ?? '') ?>"></div>
<button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-filter"></i> Filtrer</button></form>
<?php if (empty($logs)): ?><div class="empty-state"><i class="fas fa-history"></i><p>Aucun événement enregistré.</p></div>
<?php else: ?><div class="table-container"><table class="data-table"><thead><tr><th>Date</th><th>Utilisateur</th><th>Action</th><th>Entité</th><th>IP</th></tr></thead><tbody>
<?php foreach ($logs as $l): ?><tr>
<td><?= date('d/m/Y H:i', strtotime($l['created_at'])) ?></td>
<td><?= htmlspecialchars(($l['first_name'] ?? '') . ' ' . ($l['last_name'] ?? '')) ?></td>
<td><span class="badge badge-<?= in_array($l['action'],['create','validate','login'])?'validated':'draft' ?>"><?= $actionLabels[$l['action']] ?? $l['action'] ?></span></td>
<td><?= htmlspecialchars($l['entity_type']) ?> #<?= $l['entity_id'] ?? '—' ?></td>
<td style="font-size:11px;color:var(--text-muted)"><?= htmlspecialchars($l['ip_address'] ?? '') ?></td>
</tr><?php endforeach; ?></tbody></table></div>
<?php require ROOT_PATH . '/templates/partials/pagination.php'; endif; ?>
</div></div>
