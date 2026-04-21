<div class="card" style="max-width:500px;margin:40px auto;">
    <div class="card-header"><h2><i class="fas fa-key"></i> Changer le mot de passe</h2></div>
    <div class="card-body">
        <?php if ($user['must_change_password'] ?? false): ?>
        <div class="alert alert-warning" style="margin-bottom:16px">
            <div class="alert-content"><i class="fas fa-exclamation-triangle"></i><span>Vous devez changer votre mot de passe avant de continuer.</span></div>
        </div>
        <?php endif; ?>
        <form method="POST" action="/change-password">
            <input type="hidden" name="_csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
            <div class="form-group">
                <label for="current_password">Mot de passe actuel</label>
                <input type="password" id="current_password" name="current_password" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="new_password">Nouveau mot de passe</label>
                <input type="password" id="new_password" name="new_password" class="form-control" required minlength="8">
                <small style="color:var(--text-muted);font-size:11px;">Min. 8 caractères, 1 majuscule, 1 minuscule, 1 chiffre, 1 spécial</small>
            </div>
            <div class="form-group">
                <label for="confirm_password">Confirmer le nouveau mot de passe</label>
                <input type="password" id="confirm_password" name="confirm_password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Enregistrer</button>
        </form>
    </div>
</div>
