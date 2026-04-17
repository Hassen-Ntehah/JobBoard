<div class="auth-container">
    <div class="auth-card">
        <h2 style="text-align: center; color: #1e293b; margin-bottom: 2rem;">Connexion à JobNexus</h2>
        
        <?php if (!empty($error)): ?>
            <div class="alert alert-error">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form action="/login" method="POST">
            <div class="form-group">
                <label for="email" style="color: #475569;">Email</label>
                <input type="email" id="email" name="email" class="form-input" required placeholder="nom@exemple.com">
            </div>
            
            <div class="form-group">
                <label for="password" style="color: #475569;">Mot de passe</label>
                <input type="password" id="password" name="password" class="form-input" required>
            </div>
            
            <button type="submit" class="btn-primary" style="width: 100%; margin-top: 1rem;">Se connecter</button>
        </form>

        <p style="text-align: center; margin-top: 2rem; color: #64748b;">
            Pas encore de compte ? <a href="/register" style="color: var(--primary); font-weight: 600;">Inscrivez-vous</a>
        </p>
    </div>
</div>
