<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JobBoard - Trouvez l'emploi idéal</title>
    <meta name="description" content="Plateforme de recherche d'offres d'emploi. Postulez en quelques clics ou recrutez les meilleurs talents.">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <nav class="navbar glass">
        <div class="nav-brand">
            <a href="/">🚀 JobBoard</a>
        </div>
        <div class="nav-links">
            <a href="/" class="nav-item">Offres</a>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="/dashboard" class="nav-item">Dashboard</a>
                <a href="/profile" class="nav-item">Mon Profil (<?= htmlspecialchars($_SESSION['user_name']) ?>)</a>
                <a href="/logout" class="nav-item btn-secondary">Déconnexion</a>
            <?php else: ?>
                <a href="/login" class="nav-item">Se connecter</a>
                <a href="/register" class="nav-item btn-primary">S'inscrire</a>
            <?php endif; ?>
        </div>
    </nav>

    <main class="container fade-in">
        <?= $content ?? '' ?>
    </main>

    <div class="background-blobs">
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
    </div>
</body>
</html>
