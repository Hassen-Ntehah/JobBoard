<div class="search-container">
    <form action="/search" method="GET">
        <input type="text" name="q" class="search-input" placeholder="Rechercher par mot-clé (ex: PHP, Designer...)" value="<?= htmlspecialchars($keyword ?? '') ?>">
        <button type="submit" class="btn-submit">Rechercher</button>
    </form>
</div>

<h2 class="page-header">Dernières offres d'emploi</h2>

<?php if (empty($jobs)): ?>
    <p>Aucune offre trouvée.</p>
<?php else: ?>
    <div class="job-grid">
        <?php foreach ($jobs as $job): ?>
            <div class="job-card">
                <div class="job-date"><?= date('d M Y - H:i', strtotime($job['created_at'])) ?></div>
                <h3 class="job-title"><?= htmlspecialchars($job['title']) ?></h3>
                <p class="job-desc"><?= nl2br(htmlspecialchars(substr($job['description'], 0, 100))) ?>...</p>
                <div>
                    <a href="/jobs/<?= $job['id'] ?>" class="btn-primary">Voir l'offre</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
