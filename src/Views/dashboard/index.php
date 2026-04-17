<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h2 class="page-header" style="margin-bottom: 0;">Tableau de Bord Recruteur</h2>
    <span class="badge" style="background: white; color: #2563eb;">Espace Sécurisé</span>
</div>

<div class="job-card" style="margin-bottom: 2rem;">
    <p style="color: #475569; font-size: 1.1rem; font-weight: 500;">Bienvenue dans votre espace recruteur. Vous trouverez ci-dessous toutes les candidatures reçues pour vos différentes offres d'emploi, triées par date d'arrivée.</p>
</div>

<?php if (empty($applications)): ?>
    <div style="text-align: center; padding: 3rem; background: white; border-radius: var(--radius-lg); color: #64748b; box-shadow: 0 10px 25px rgba(0,0,0,0.1);">
        <h3 style="color: #0f172a;">Aucune candidature pour le moment</h3>
        <p>Revenez plus tard pour vérifier si de nouveaux CVs ont été déposés.</p>
    </div>
<?php else: ?>
    <div style="overflow-x: auto;">
        <table class="dashboard-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Candidat</th>
                    <th>Offre concernée</th>
                    <th>CV (PDF)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($applications as $app): ?>
                    <tr>
                        <td><span style="color: #64748b; font-size: 0.9rem; font-weight: 500;"><?= date('d/m/Y H:i', strtotime($app['created_at'])) ?></span></td>
                        <td style="font-weight: 600; color: #0f172a;"><?= htmlspecialchars($app['candidate_name']) ?></td>
                        <td style="color: #334155;"><?= htmlspecialchars($app['job_title']) ?></td>
                        <td>
                            <a href="/dashboard/cv/<?= htmlspecialchars($app['cv_filename']) ?>" target="_blank" class="btn-primary" style="padding: 0.3rem 0.8rem; font-size: 0.9rem;">
                                📄 Ouvrir CV
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
