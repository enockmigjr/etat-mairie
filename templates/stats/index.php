<div class="stats-grid">
    <div class="stat-card"><div class="stat-icon total"><i class="fas fa-folder-open"></i></div><div class="stat-info"><div class="stat-value"><?= number_format($stats['total']) ?></div><div class="stat-label">Total actes</div></div></div>
    <div class="stat-card"><div class="stat-icon birth"><i class="fas fa-baby"></i></div><div class="stat-info"><div class="stat-value"><?= number_format($stats['total_births']) ?></div><div class="stat-label">Naissances</div></div></div>
    <div class="stat-card"><div class="stat-icon marriage"><i class="fas fa-ring"></i></div><div class="stat-info"><div class="stat-value"><?= number_format($stats['total_marriages']) ?></div><div class="stat-label">Mariages</div></div></div>
    <div class="stat-card"><div class="stat-icon death"><i class="fas fa-cross"></i></div><div class="stat-info"><div class="stat-value"><?= number_format($stats['total_deaths']) ?></div><div class="stat-label">Décès</div></div></div>
    <div class="stat-card"><div class="stat-icon users"><i class="fas fa-users"></i></div><div class="stat-info"><div class="stat-value"><?= number_format($stats['total_users']) ?></div><div class="stat-label">Utilisateurs</div></div></div>
    <div class="stat-card"><div class="stat-icon month"><i class="fas fa-check-circle"></i></div><div class="stat-info"><div class="stat-value"><?= number_format($stats['total_validated']) ?></div><div class="stat-label">Actes validés</div></div></div>
</div>

<?php if (!empty($byArrondissement)): ?>
<div class="card" style="margin-bottom:24px;"><div class="card-header"><h3><i class="fas fa-map"></i> Statistiques par arrondissement</h3></div><div class="card-body">
<div class="table-container"><table class="data-table"><thead><tr><th>Arrondissement</th><th>Total</th><th>Naissances</th><th>Mariages</th><th>Décès</th></tr></thead><tbody>
<?php foreach ($byArrondissement as $s): ?><tr>
<td><strong><?= htmlspecialchars($s['arrondissement_name']) ?></strong></td>
<td><?= number_format((int)$s['total']) ?></td>
<td><?= number_format((int)$s['births']) ?></td>
<td><?= number_format((int)$s['marriages']) ?></td>
<td><?= number_format((int)$s['deaths']) ?></td>
</tr><?php endforeach; ?></tbody></table></div></div></div>
<?php endif; ?>

<div class="card"><div class="card-header"><h3><i class="fas fa-chart-bar"></i> Évolution mensuelle</h3></div><div class="card-body">
<div class="chart-container" style="position:relative;width:100%;"><canvas id="statsMonthlyChart"></canvas></div></div></div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    fetch('/stats/data').then(r => r.json()).then(data => {
        const monthly = data.monthly;
        const months = [...new Set(monthly.map(m => m.month))].sort();
        const births = months.map(m => { const r = monthly.find(x => x.month===m && x.record_type==='birth'); return r ? parseInt(r.total) : 0; });
        const marriages = months.map(m => { const r = monthly.find(x => x.month===m && x.record_type==='marriage'); return r ? parseInt(r.total) : 0; });
        const deaths = months.map(m => { const r = monthly.find(x => x.month===m && x.record_type==='death'); return r ? parseInt(r.total) : 0; });

        new Chart(document.getElementById('statsMonthlyChart'), {
            type: 'bar',
            data: {
                labels: months,
                datasets: [
                    { label: 'Naissances', data: births, backgroundColor: '#2E7D32' },
                    { label: 'Mariages', data: marriages, backgroundColor: '#E65100' },
                    { label: 'Décès', data: deaths, backgroundColor: '#C0392B' },
                ]
            },
            options: { responsive: true, plugins: { legend: { position: 'bottom' } }, scales: { y: { beginAtZero: true } } }
        });
    });
});
</script>
