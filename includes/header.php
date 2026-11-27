<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#111214">
    <title>FITCORE</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="app-shell">
    <header class="topbar">
        <a class="brand" href="index.php" aria-label="FITCORE - accueil">
            <span class="brand-mark">FC</span>
            <span class="brand-name">FIT<span>CORE</span></span>
        </a>
        <div class="topbar-context">
            <span class="status-dot" aria-hidden="true"></span>
            Espace administration
        </div>
        <?php if (!empty($_SESSION['utilisateur'])): ?>
            <a class="topbar-link" href="logout.php">Déconnexion</a>
        <?php else: ?>
            <a class="topbar-link" href="login.php">Connexion</a>
        <?php endif; ?>
    </header>
