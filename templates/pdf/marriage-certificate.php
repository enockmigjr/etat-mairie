<?php
$spouse1 = null; $spouse2 = null;
foreach ($participants as $p) {
    match($p['role']) { 'spouse_1' => $spouse1 = $p, 'spouse_2' => $spouse2 = $p, default => null };
}
$regimeLabels = ['monogamy_separation_biens'=>'monogamie avec séparation de biens','monogamy_communautaire'=>'monogamie communautaire','polygamy'=>'polygamie','customary'=>'coutumier'];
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
<div class="title">Acte de Mariage</div>
<div class="record-number">N° <?= htmlspecialchars($record['record_number']) ?></div>
<div class="content">
<p>Le <span class="label"><?= $details['marriage_date'] ? date('d/m/Y', strtotime($details['marriage_date'])) : '___' ?></span>, à <span class="label"><?= htmlspecialchars($details['marriage_place'] ?? '___') ?></span>, ont été unis par les liens du mariage :</p>
<?php if ($spouse1): ?><p><span class="label"><?= htmlspecialchars(($spouse1['last_name']??'') . ' ' . ($spouse1['first_names']??'')) ?></span><?php if ($spouse1['occupation']??$spouse1['profession']??null): ?>, <?= htmlspecialchars($spouse1['occupation']??$spouse1['profession']) ?><?php endif; ?><?php if ($spouse1['domicile']??null): ?>, domicilié(e) à <?= htmlspecialchars($spouse1['domicile']) ?><?php endif; ?>.</p><?php endif; ?>
<p>et</p>
<?php if ($spouse2): ?><p><span class="label"><?= htmlspecialchars(($spouse2['last_name']??'') . ' ' . ($spouse2['first_names']??'')) ?></span><?php if ($spouse2['occupation']??$spouse2['profession']??null): ?>, <?= htmlspecialchars($spouse2['occupation']??$spouse2['profession']) ?><?php endif; ?><?php if ($spouse2['domicile']??null): ?>, domicilié(e) à <?= htmlspecialchars($spouse2['domicile']) ?><?php endif; ?>.</p><?php endif; ?>
<p style="margin-top:12px;">Sous le régime de la <span class="label"><?= $regimeLabels[$details['marriage_regime']??''] ?? 'séparation de biens' ?></span>.</p>
<p style="margin-top:16px;">Dressé le <span class="label"><?= $record['registration_date'] ? date('d/m/Y', strtotime($record['registration_date'])) : '___' ?></span>.</p>
</div>
<table style="width:100%;margin-top:40px;"><tr>
<td style="width:33%;text-align:center;"><p style="margin-top:60px;border-top:1px solid #333;padding-top:4px;font-size:10pt;font-weight:bold;">L'Époux</p></td>
<td style="width:33%;text-align:center;"><p style="margin-top:60px;border-top:1px solid #333;padding-top:4px;font-size:10pt;font-weight:bold;">L'Épouse</p></td>
<td style="width:33%;text-align:center;"><p style="margin-top:60px;border-top:1px solid #333;padding-top:4px;font-size:10pt;font-weight:bold;">L'Officier d'État Civil</p></td>
</tr></table>
<div class="footer"><p>Généré le <?= date('d/m/Y à H:i') ?> — Vérification : <?= $record['qr_token']??'' ?></p></div>
</body></html>
