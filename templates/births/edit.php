<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-edit"></i> Modifier — <?= htmlspecialchars($record['record_number']) ?></h2>
        <a href="/births/<?= $record['id'] ?>" class="btn btn-outline btn-sm"><i class="fas fa-arrow-left"></i> Retour</a>
    </div>
    <div class="card-body">
        <form method="POST" action="/births/<?= $record['id'] ?>">
            <input type="hidden" name="_csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
            <div class="form-section">
                <div class="form-section-title"><i class="fas fa-baby"></i> Informations de la naissance</div>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Date de naissance *</label>
                        <input type="date" name="birth_date" class="form-control" value="<?= $birthDetails['birth_date'] ?? '' ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Heure</label>
                        <input type="time" name="birth_time" class="form-control" value="<?= $birthDetails['birth_time'] ?? '' ?>">
                    </div>
                    <div class="form-group">
                        <label>Lieu *</label>
                        <input type="text" name="birth_place" class="form-control" value="<?= htmlspecialchars($birthDetails['birth_place'] ?? '') ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Détail lieu</label>
                        <input type="text" name="birth_place_detail" class="form-control" value="<?= htmlspecialchars($birthDetails['birth_place_detail'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label>Mode</label>
                        <select name="birth_mode" class="form-control">
                            <?php foreach (['declaration'=>'Déclaration','transcription'=>'Transcription','reconstitution'=>'Reconstitution','correction'=>'Correction'] as $k=>$v): ?>
                            <option value="<?= $k ?>" <?= ($birthDetails['birth_mode'] ?? '') === $k ? 'selected' : '' ?>><?= $v ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Date déclaration</label>
                        <input type="date" name="declaration_date" class="form-control" value="<?= $record['declaration_date'] ?? '' ?>">
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label>Remarques</label>
                <textarea name="remarks" class="form-control" rows="3"><?= htmlspecialchars($record['remarks'] ?? '') ?></textarea>
            </div>
            <div class="btn-group">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Enregistrer</button>
                <a href="/births/<?= $record['id'] ?>" class="btn btn-outline">Annuler</a>
            </div>
        </form>
    </div>
</div>
