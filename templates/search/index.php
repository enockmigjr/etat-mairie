<?php $typeLabels = ['birth'=>'Naissance','marriage'=>'Mariage','death'=>'Décès'];
$statusLabels = ['draft'=>'Brouillon','validated'=>'Validé','rejected'=>'Rejeté']; ?>
<div class="card"><div class="card-header"><h3><i class="fas fa-search"></i> Recherche d'actes</h3></div><div class="card-body">
<form method="GET" action="/search" class="filters-bar">
<div class="form-group" style="flex:2"><label>Recherche</label><input type="text" name="q" class="form-control" value="<?= htmlspecialchars($query) ?>" placeholder="N° acte, nom, prénom..." autofocus></div>
<div class="form-group"><label>Type</label><select name="type" class="form-control"><option value="">Tous</option><option value="birth" <?= $type==='birth'?'selected':'' ?>>Naissance</option><option value="marriage" <?= $type==='marriage'?'selected':'' ?>>Mariage</option><option value="death" <?= $type==='death'?'selected':'' ?>>Décès</option></select></div>
<button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Rechercher</button></form>
<?php if (!empty($query)): ?>
<p style="margin:16px 0;color:var(--text-secondary);font-size:13px;"><?= count($results) ?> résultat(s) pour « <strong><?= htmlspecialchars($query) ?></strong> »</p>
<?php if (empty($results)): ?><div class="empty-state"><i class="fas fa-search"></i><p>Aucun résultat trouvé.</p></div>
<?php else: ?><div class="table-container"><table class="data-table"><thead><tr><th>N° Acte</th><th>Type</th><th>Arrondissement</th><th>Statut</th><th>Date</th><th>Actions</th></tr></thead><tbody>
<?php foreach ($results as $r): ?><tr>
<td><strong><?= htmlspecialchars($r['record_number']) ?></strong></td>
<td><span class="badge badge-<?= $r['record_type'] ?>"><?= $typeLabels[$r['record_type']] ?? $r['record_type'] ?></span></td>
<td><?= htmlspecialchars($r['arrondissement_name']) ?></td>
<td><span class="badge badge-<?= $r['status'] ?>"><?= $statusLabels[$r['status']] ?? $r['status'] ?></span></td>
<td><?= $r['registration_date'] ? date('d/m/Y', strtotime($r['registration_date'])) : '—' ?></td>
<td><a href="/<?= $r['record_type'] === 'birth' ? 'births' : ($r['record_type'] === 'marriage' ? 'marriages' : 'deaths') ?>/<?= $r['id'] ?>" class="action-btn"><i class="fas fa-eye"></i></a></td>
</tr><?php endforeach; ?></tbody></table></div>
<?php endif; endif; ?>
</div></div>
