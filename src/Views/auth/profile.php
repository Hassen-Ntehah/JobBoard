<div class="auth-container">
    <div class="auth-card">
        <h2 style="text-align: center; color: #1e293b; margin-bottom: 2rem;">Mon Profil utilisateur</h2>
        
        <?php if (!empty($error)): ?>
            <div class="alert alert-error">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success">
                <?= htmlspecialchars($success) ?>
            </div>
        <?php endif; ?>

        <form action="/profile" method="POST">
            <div class="form-group">
                <label for="name" style="color: #475569;">Nom complet</label>
                <input type="text" id="name" name="name" class="form-input" required value="<?= htmlspecialchars($user['name'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label for="email" style="color: #475569;">Email (Non modifiable)</label>
                <input type="email" id="email" class="form-input" disabled value="<?= htmlspecialchars($user['email'] ?? '') ?>" style="background: #e2e8f0; cursor: not-allowed;">
            </div>
            
            <div class="form-group">
                <label for="password" style="color: #475569;">Nouveau mot de passe (laisser vide pour ne pas modifier)</label>
                <input type="password" id="password" name="password" class="form-input" placeholder="••••••••">
            </div>
            
            <button type="submit" class="btn-primary" style="width: 100%; margin-top: 1rem;">Mettre à jour</button>
        </form>
    </div>
</div>
