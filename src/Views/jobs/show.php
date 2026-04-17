<a href="/" class="btn-secondary" style="margin-bottom: 2rem; display: inline-block; background: white; border: none; color: #2563eb;">&larr; Retour aux offres</a>

<?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
    <div class="alert alert-success" style="background: white;">
        Votre candidature a été envoyée avec succès !
    </div>
<?php endif; ?>

<div class="job-card" style="margin-bottom: 3rem;">
    <div>
        <span class="badge">Nouvelle Offre</span>
        <h1 style="margin-top: 1rem; color: #0f172a; text-align: left; font-size: 2rem;"><?= htmlspecialchars($job['title']) ?></h1>
        <p style="color: #64748b; margin-bottom: 2rem; font-weight: 500;">Publiée le <?= date('d/m/Y', strtotime($job['created_at'])) ?></p>
        
        <div style="font-size: 1.1rem; line-height: 1.8; color: #334155;">
            <?= nl2br(htmlspecialchars($job['description'])) ?>
        </div>
    </div>
</div>

<div class="apply-form">
    <h3 style="color: #0f172a;">Postuler à cette offre</h3>
    <form action="/apply/<?= $job['id'] ?>" method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label for="candidate_name" style="color: #475569;">Votre Nom Complet</label>
            <input type="text" id="candidate_name" name="candidate_name" class="form-input" required placeholder="Ex: Jean Dupont">
        </div>
        <div class="form-group">
            <label for="cv" style="color: #475569;">Votre CV (Format PDF uniquement, max 5Mo)</label>
            <input type="file" id="cv" name="cv" accept=".pdf" class="form-input file-input" required>
        </div>
        <button type="submit" class="btn-primary" style="width: 100%; font-size: 1.1rem; padding: 1rem;">Envoyer ma candidature</button>
    </form>
</div>

