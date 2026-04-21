<div class="auth-card">
    <div class="auth-logo">
        <div class="auth-logo-icon"><i class="fas fa-landmark"></i></div>
        <h1>État Civil</h1>
        <p>Mairie de Cotonou — Connexion</p>
    </div>
    <form method="POST" action="/login">
        <input type="hidden" name="_csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
        <div class="form-group">
            <label for="username">Nom d'utilisateur</label>
            <input type="text" id="username" name="username" class="form-control" required autofocus placeholder="Entrez votre identifiant">
        </div>
        <div class="form-group">
            <label for="password">Mot de passe</label>
            <input type="password" id="password" name="password" class="form-control" required placeholder="Entrez votre mot de passe">
        </div>
        <div class="form-group">
            <button type="submit" class="btn btn-primary btn-lg"><i class="fas fa-sign-in-alt"></i> Se connecter</button>
        </div>
    </form>
</div>
