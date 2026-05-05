<?php
$typeLabels = ['birth' => 'Naissance', 'marriage' => 'Mariage', 'death' => 'Décès'];
$statusLabels = ['draft' => 'Brouillon', 'validated' => 'Validé', 'rejected' => 'Rejeté'];
?>

<?php if ($session->canSeeStats()): ?>
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon total"><i class="fas fa-folder-open"></i></div>
        <div class="stat-info">
            <div class="stat-value"><?= number_format($stats['total'] ?? 0) ?></div>
            <div class="stat-label">Total des actes</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon birth"><i class="fas fa-baby"></i></div>
        <div class="stat-info">
            <div class="stat-value"><?= number_format($stats['total_births'] ?? 0) ?></div>
            <div class="stat-label">Naissances</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon marriage"><i class="fas fa-ring"></i></div>
        <div class="stat-info">
            <div class="stat-value"><?= number_format($stats['total_marriages'] ?? 0) ?></div>
            <div class="stat-label">Mariages</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon death"><i class="fas fa-cross"></i></div>
        <div class="stat-info">
            <div class="stat-value"><?= number_format($stats['total_deaths'] ?? 0) ?></div>
            <div class="stat-label">Décès</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon users"><i class="fas fa-users"></i></div>
        <div class="stat-info">
            <div class="stat-value"><?= number_format($stats['total_users'] ?? 0) ?></div>
            <div class="stat-label">Utilisateurs</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon month"><i class="fas fa-calendar-check"></i></div>
        <div class="stat-info">
            <div class="stat-value"><?= number_format($stats['month_total'] ?? 0) ?></div>
            <div class="stat-label">Ce mois-ci</div>
        </div>
    </div>
</div>

<div class="charts-grid" style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">
    <div class="card">
        <div class="card-header"><h3><i class="fas fa-chart-line"></i> Évolution mensuelle</h3></div>
        <div class="card-body">
            <div class="chart-container" style="position:relative;width:100%;">
                <canvas id="monthlyChart"></canvas>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-header"><h3><i class="fas fa-chart-doughnut"></i> Répartition par type</h3></div>
        <div class="card-body">
            <div class="chart-container" style="position:relative;width:100%;">
                <canvas id="typeChart"></canvas>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="card" style="margin-top:24px;">
    <div class="card-header">
        <h3><i class="fas fa-clock"></i> Derniers enregistrements</h3>
        <?php if ($session->canWrite()): ?>
        <div class="btn-group">
            <a href="/births/create" class="btn btn-sm btn-primary"><i class="fas fa-plus"></i> Naissance</a>
            <a href="/marriages/create" class="btn btn-sm btn-accent"><i class="fas fa-plus"></i> Mariage</a>
            <a href="/deaths/create" class="btn btn-sm btn-outline"><i class="fas fa-plus"></i> Décès</a>
        </div>
        <?php endif; ?>
    </div>
    <div class="card-body">
        <?php if (empty($recentRecords)): ?>
        <div class="empty-state">
            <i class="fas fa-inbox"></i>
            <p>Aucun enregistrement pour le moment.</p>
        </div>
        <?php else: ?>
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>N° Acte</th>
                        <th>Type</th>
                        <th>Arrondissement</th>
                        <th>Statut</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentRecords as $r): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($r['record_number']) ?></strong></td>
                        <td><span class="badge badge-<?= $r['record_type'] ?>"><?= $typeLabels[$r['record_type']] ?? $r['record_type'] ?></span></td>
                        <td><?= htmlspecialchars($r['arrondissement_name']) ?></td>
                        <td><span class="badge badge-<?= $r['status'] ?>"><?= $statusLabels[$r['status']] ?? $r['status'] ?></span></td>
                        <td><?= $r['registration_date'] ? date('d/m/Y', strtotime($r['registration_date'])) : '—' ?></td>
                        <td class="actions">
                            <?php
                            $url = match($r['record_type']) {
                                'birth' => '/births/',
                                'marriage' => '/marriages/',
                                'death' => '/deaths/',
                            };
                            ?>
                            <a href="<?= $url . $r['id'] ?>" class="action-btn" title="Voir"><i class="fas fa-eye"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
<?php if ($session->canSeeStats()): ?>
    const births = <?= $stats['total_births'] ?? 0 ?>;
    const marriages = <?= $stats['total_marriages'] ?? 0 ?>;
    const deaths = <?= $stats['total_deaths'] ?? 0 ?>;
<?php endif; ?>

    // Donut chart
    if (document.getElementById('typeChart')) {
        new Chart(document.getElementById('typeChart'), {
            type: 'doughnut',
            data: {
                labels: ['Naissances', 'Mariages', 'Décès'],
                datasets: [{
                    data: [births, marriages, deaths],
                    backgroundColor: ['#2E7D32', '#E65100', '#C0392B'],
                    borderWidth: 0,
                    borderRadius: 4,
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { position: 'bottom', labels: { padding: 16, font: { size: 12, family: 'Inter' } } } },
                cutout: '65%',
            }
        });
    }

    // Monthly chart (placeholder - will use real data from API)
    if (document.getElementById('monthlyChart')) {
        const months = [];
        const now = new Date();
        for (let i = 5; i >= 0; i--) {
            const d = new Date(now.getFullYear(), now.getMonth() - i, 1);
            months.push(d.toLocaleDateString('fr-FR', { month: 'short', year: '2-digit' }));
        }
        new Chart(document.getElementById('monthlyChart'), {
            type: 'line',
            data: {
                labels: months,
                datasets: [
                    { label: 'Naissances', data: [0,0,0,0,0,births], borderColor: '#2E7D32', backgroundColor: 'rgba(46,125,50,0.1)', fill: true, tension: 0.4 },
                    { label: 'Mariages', data: [0,0,0,0,0,marriages], borderColor: '#E65100', backgroundColor: 'rgba(230,81,0,0.1)', fill: true, tension: 0.4 },
                    { label: 'Décès', data: [0,0,0,0,0,deaths], borderColor: '#C0392B', backgroundColor: 'rgba(192,57,43,0.1)', fill: true, tension: 0.4 },
                ]
            },
            options: {
                responsive: true,
                plugins: { legend: { position: 'bottom', labels: { padding: 16, font: { size: 12, family: 'Inter' } } } },
                scales: { y: { beginAtZero: true, ticks: { font: { size: 11 } } }, x: { ticks: { font: { size: 11 } } } }
            }
        });
    }
});
</script>
