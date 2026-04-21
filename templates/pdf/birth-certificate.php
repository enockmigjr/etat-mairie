<?php
$child = null; $father = null; $mother = null; $declarant = null;
foreach ($participants as $p) {
    match($p['role']) { 'child' => $child = $p, 'father' => $father = $p, 'mother' => $mother = $p, 'declarant' => $declarant = $p, default => null };
}
?>
<!DOCTYPE html>
<html lang="fr"><head><meta charset="UTF-8">
<style>
    @page { margin: 20mm 15mm; }
    body { font-family: 'DejaVu Sans', sans-serif; font-size: 11pt; color: #1a1a1a; line-height: 1.6; }
    .header { text-align: center; border-bottom: 3px double #1B5E3B; padding-bottom: 12px; margin-bottom: 20px; }
    .header .republic { font-size: 12pt; font-weight: bold; text-transform: uppercase; color: #1B5E3B; }
    .header .motto { font-size: 9pt; font-style: italic; color: #555; margin: 4px 0; }
    .header .mairie { font-size: 14pt; font-weight: bold; margin: 8px 0; }
    .header .arrond { font-size: 11pt; color: #333; }
    .header .service { font-size: 10pt; color: #666; margin-top: 4px; }
    .title { text-align: center; font-size: 16pt; font-weight: bold; text-transform: uppercase; margin: 24px 0; color: #1B5E3B; letter-spacing: 2px; border: 2px solid #1B5E3B; padding: 8px 0; }
    .record-number { text-align: center; font-size: 11pt; margin-bottom: 20px; color: #333; }
    .content p { margin: 6px 0; text-align: justify; }
    .content .label { font-weight: bold; }
    .signatures { margin-top: 40px; display: flex; justify-content: space-between; }
    .signature-block { text-align: center; width: 40%; }
    .signature-block .title-sig { font-weight: bold; font-size: 10pt; border-top: 1px solid #333; padding-top: 4px; margin-top: 60px; }
    .footer { margin-top: 30px; text-align: center; font-size: 8pt; color: #999; border-top: 1px solid #ddd; padding-top: 8px; }
</style>
</head><body>
<div class="header">
    <div class="republic">République du Bénin</div>
    <div class="motto">Fraternité — Justice — Travail</div>
    <div class="mairie">Mairie de <?= htmlspecialchars($record['commune_name'] ?? 'Cotonou') ?></div>
    <div class="arrond"><?= htmlspecialchars($record['arrondissement_name'] ?? '') ?></div>
    <div class="service">Service de l'État Civil</div>
</div>

<div class="title">Acte de Naissance</div>
<div class="record-number">N° <?= htmlspecialchars($record['record_number']) ?></div>

<div class="content">
    <p>Le <span class="label"><?= $details['birth_date'] ? date('d/m/Y', strtotime($details['birth_date'])) : '___' ?></span>
    à <span class="label"><?= $details['birth_time'] ?? '___' ?></span> heures,
    à <span class="label"><?= htmlspecialchars($details['birth_place'] ?? '___') ?></span>,
    est né(e) :</p>

    <p><span class="label"><?= htmlspecialchars(($child['last_name'] ?? '') . ' ' . ($child['first_names'] ?? '')) ?></span></p>
    <p>de sexe <span class="label"><?= ($child['sex'] ?? '') === 'M' ? 'masculin' : 'féminin' ?></span>,
    de nationalité <span class="label"><?= htmlspecialchars($child['nationality'] ?? 'béninoise') ?></span>.</p>

    <?php if ($father): ?>
    <p>Fils/Fille de <span class="label"><?= htmlspecialchars(($father['last_name'] ?? '') . ' ' . ($father['first_names'] ?? '')) ?></span>,
    <?php if ($father['occupation'] ?? $father['profession'] ?? null): ?>profession : <?= htmlspecialchars($father['occupation'] ?? $father['profession']) ?>,<?php endif; ?>
    <?php if ($father['domicile'] ?? null): ?>domicilié(e) à <?= htmlspecialchars($father['domicile']) ?>.<?php endif; ?></p>
    <?php endif; ?>

    <?php if ($mother): ?>
    <p>Et de <span class="label"><?= htmlspecialchars(($mother['last_name'] ?? '') . ' ' . ($mother['first_names'] ?? '')) ?></span>,
    <?php if ($mother['occupation'] ?? $mother['profession'] ?? null): ?>profession : <?= htmlspecialchars($mother['occupation'] ?? $mother['profession']) ?>,<?php endif; ?>
    <?php if ($mother['domicile'] ?? null): ?>domicilié(e) à <?= htmlspecialchars($mother['domicile']) ?>.<?php endif; ?></p>
    <?php endif; ?>

    <?php if ($declarant): ?>
    <p>Dressé sur la déclaration de <span class="label"><?= htmlspecialchars(($declarant['last_name'] ?? '') . ' ' . ($declarant['first_names'] ?? '')) ?></span>,
    <?php if ($declarant['occupation'] ?? $declarant['profession'] ?? null): ?>profession : <?= htmlspecialchars($declarant['occupation'] ?? $declarant['profession']) ?>,<?php endif; ?>
    <?php if ($declarant['domicile'] ?? null): ?>domicilié(e) à <?= htmlspecialchars($declarant['domicile']) ?>.<?php endif; ?></p>
    <?php endif; ?>

    <p style="margin-top:16px;">Dressé le <span class="label"><?= $record['registration_date'] ? date('d/m/Y', strtotime($record['registration_date'])) : '___' ?></span>
    par l'Officier de l'État Civil.</p>
</div>

<table style="width:100%;margin-top:40px;"><tr>
<td style="width:50%;text-align:center;"><p style="margin-top:60px;border-top:1px solid #333;padding-top:4px;font-weight:bold;font-size:10pt;">Le Déclarant</p></td>
<td style="width:50%;text-align:center;"><p style="margin-top:60px;border-top:1px solid #333;padding-top:4px;font-weight:bold;font-size:10pt;">L'Officier de l'État Civil</p></td>
</tr></table>

<div class="footer">
    <p>Cet acte a été généré le <?= date('d/m/Y à H:i') ?> — Vérification : <?= $record['qr_token'] ?? '' ?></p>
</div>
</body></html>
