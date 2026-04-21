<?php $statusLabels = ['draft'=>'Brouillon','validated'=>'Validé','rejected'=>'Rejeté']; ?>

<div class="card" style="margin-bottom:20px;">
    <div class="card-header">
        <h3><i class="fas fa-baby"></i> Liste des Naissances</h3>
        <?php if ($session->canWrite()): ?>
        <a href="/births/create" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Nouvel acte</a>
        <?php endif; ?>
    </div>
    <div class="card-body">
        <form method="GET" action="/births" class="filters-bar">
            <div class="form-group">
                <label>Recherche</label>
                <input type="text" name="search" class="form-control" value="<?= htmlspecialchars($filters['search'] ?? '') ?>" placeholder="N° acte...">
            </div>
            <div class="form-group">
                <label>Statut</label>
                <select name="status" class="form-control">
                    <option value="">Tous</option>
                    <option value="draft" <?= ($filters['status'] ?? '') === 'draft' ? 'selected' : '' ?>>Brouillon</option>
                    <option value="validated" <?= ($filters['status'] ?? '') === 'validated' ? 'selected' : '' ?>>Validé</option>
                </select>
            </div>
            <div class="form-group">
                <label>Du</label>
                <input type="date" name="date_from" class="form-control" value="<?= htmlspecialchars($filters['dateFrom'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Au</label>
                <input type="date" name="date_to" class="form-control" value="<?= htmlspecialchars($filters['dateTo'] ?? '') ?>">
            </div>
            <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-filter"></i> Filtrer</button>
        </form>

        <?php if (empty($records)): ?>
        <div class="empty-state"><i class="fas fa-baby"></i><p>Aucun acte de naissance trouvé.</p></div>
        <?php else: ?>
        <div class="table-container">
            <table class="data-table">
                <thead><tr><th>N° Acte</th><th>Arrondissement</th><th>Statut</th><th>Date déclaration</th><th>Enregistré par</th><th>Actions</th></tr></thead>
                <tbody>
                <?php foreach ($records as $r): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($r['record_number']) ?></strong></td>
                    <td><?= htmlspecialchars($r['arrondissement_name']) ?></td>
                    <td><span class="badge badge-<?= $r['status'] ?>"><?= $statusLabels[$r['status']] ?? $r['status'] ?></span></td>
                    <td><?= $r['declaration_date'] ? date('d/m/Y', strtotime($r['declaration_date'])) : '—' ?></td>
                    <td><?= htmlspecialchars(($r['declared_by_first_name'] ?? '') . ' ' . ($r['declared_by_last_name'] ?? '')) ?></td>
                    <td class="actions">
                        <a href="/births/<?= $r['id'] ?>" class="action-btn" title="Voir"><i class="fas fa-eye"></i></a>
                        <?php if ($r['status'] === 'draft' && $session->canWrite()): ?>
                        <a href="/births/<?= $r['id'] ?>/edit" class="action-btn" title="Modifier"><i class="fas fa-edit"></i></a>
                        <?php endif; ?>
                        <?php if ($r['status'] === 'validated'): ?>
                        <a href="/pdf/<?= $r['id'] ?>" class="action-btn" title="PDF" target="_blank"><i class="fas fa-file-pdf"></i></a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php require ROOT_PATH . '/templates/partials/pagination.php'; ?>
        <?php endif; ?>
    </div>
</div>
