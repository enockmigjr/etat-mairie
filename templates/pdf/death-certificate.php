<?php
$deceased = null; $declarant = null;
foreach ($participants as $p) {
    match($p['role']) { 'deceased' => $deceased = $p, 'declarant' => $declarant = $p, default => null };
}
$placeLabels = ['home'=>'à son domicile','hospital'=>'à l\'hôpital','public_place'=>'sur la voie publique','other'=>''];
?>
<!DOCTYPE html><html lang="fr"><head><meta charset="UTF-8">
<style>
    @page { margin: 20mm 15mm; }
    body { font-family: 'DejaVu Sans', sans-serif; font-size: 11pt; color: #1a1a1a; line-height: 1.6; }
    .header { text-align: center; border-bottom: 3px double #1B5E3B; padding-bottom: 12px; margin-bottom: 20px; }
    .header .republic { font-size: 12pt; font-weight: bold; text-transform: uppercase; color: #1B5E3B; }
    .header .motto { font-size: 9pt; font-style: italic; color: #555; }
    .header .mairie { font-size: 14pt; font-weight: bold; margin: 8px 0; }
    .header .arrond { font-size: 11pt; color: #333; }
    .title { text-align: center; font-size: 16pt; font-weight: bold; text-transform: uppercase; margin: 24px 0; color: #1B5E3B; letter-spacing: 2px; border: 2px solid #1B5E3B; padding: 8px 0; }
    .record-number { text-align: center; font-size: 11pt; margin-bottom: 20px; }
    .content p { margin: 6px 0; text-align: justify; }
    .label { font-weight: bold; }
    .footer { margin-top: 30px; text-align: center; font-size: 8pt; color: #999; border-top: 1px solid #ddd; padding-top: 8px; }
</style></head><body>
<div class="header"><div class="republic">République du Bénin</div><div class="motto">Fraternité — Justice — Travail</div><div class="mairie">Mairie de <?= htmlspecialchars($record['commune_name'] ?? 'Cotonou') ?></div><div class="arrond"><?= htmlspecialchars($record['arrondissement_name'] ?? '') ?></div></div>
<div class="title">Acte de Décès</div>
<div class="record-number">N° <?= htmlspecialchars($record['record_number']) ?></div>
<div class="content">
<p>Le <span class="label"><?= $details['death_date'] ? date('d/m/Y', strtotime($details['death_date'])) : '___' ?></span>
à <span class="label"><?= $details['death_time'] ?? '___' ?></span> heures,
<?= $placeLabels[$details['death_place_type']??''] ?? '' ?>
à <span class="label"><?= htmlspecialchars($details['death_place'] ?? '___') ?></span>,
est décédé(e) :</p>
<?php if ($deceased): ?>
<p><span class="label"><?= htmlspecialchars(($deceased['last_name']??'') . ' ' . ($deceased['first_names']??'')) ?></span>
<?php if ($deceased['age_at_event']??null): ?>, âgé(e) de <?= $deceased['age_at_event'] ?> ans<?php endif; ?>
<?php if ($deceased['occupation']??$deceased['profession']??null): ?>, <?= htmlspecialchars($deceased['occupation']??$deceased['profession']) ?><?php endif; ?>
<?php if ($deceased['domicile']??null): ?>, domicilié(e) à <?= htmlspecialchars($deceased['domicile']) ?><?php endif; ?>.</p>
<?php endif; ?>
<?php if ($declarant): ?>
<p style="margin-top:12px;">Sur la déclaration de <span class="label"><?= htmlspecialchars(($declarant['last_name']??'') . ' ' . ($declarant['first_names']??'')) ?></span>
<?php if ($details['declarant_quality']??null): ?>, <?= htmlspecialchars($details['declarant_quality']) ?><?php endif; ?>.</p>
<?php endif; ?>
<p style="margin-top:16px;">Dressé le <span class="label"><?= $record['registration_date'] ? date('d/m/Y', strtotime($record['registration_date'])) : '___' ?></span>.</p>
</div>
<table style="width:100%;margin-top:40px;"><tr>
<td style="width:50%;text-align:center;"><p style="margin-top:60px;border-top:1px solid #333;padding-top:4px;font-size:10pt;font-weight:bold;">Le Déclarant</p></td>
<td style="width:50%;text-align:center;"><p style="margin-top:60px;border-top:1px solid #333;padding-top:4px;font-size:10pt;font-weight:bold;">L'Officier d'État Civil</p></td>
</tr></table>
<div class="footer"><p>Généré le <?= date('d/m/Y à H:i') ?> — Vérification : <?= $record['qr_token']??'' ?></p></div>
</body></html>
