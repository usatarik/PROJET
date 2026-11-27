<?php
require_once __DIR__ . '/config/connexion.php';
require_once __DIR__ . '/includes/fonctions.php';

demarrerSession();
$erreurs = [];
$message = '';
$login = '';
$compteExiste = (int) $pdo->query('SELECT COUNT(*) FROM utilisateurs')->fetchColumn() > 0;
$jeton = jetonCsrf();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim((string) ($_POST['login'] ?? ''));
    $motDePasse = (string) ($_POST['password'] ?? '');
    $confirmation = (string) ($_POST['password_confirm'] ?? '');

    if (!verifierJetonCsrf()) {
        $erreurs[] = 'La session du formulaire a expiré. Réessayez.';
    } elseif ($compteExiste) {
        $erreurs[] = 'Un compte administrateur existe déjà.';
    } else {
        if ($login === '' || longueurTexte($login) > 50) {
            $erreurs[] = 'L’identifiant est obligatoire et ne doit pas dépasser 50 caractères.';
        }
        if (strlen($motDePasse) < 10) {
            $erreurs[] = 'Le mot de passe doit contenir au moins 10 caractères.';
        }
        if (!hash_equals($motDePasse, $confirmation)) {
            $erreurs[] = 'Les deux mots de passe ne correspondent pas.';
        }

        if ($erreurs === []) {
            $insertion = $pdo->prepare(
                'INSERT INTO utilisateurs (login, mot_de_passe) VALUES (:login, :mot_de_passe)'
            );
            $insertion->execute([
                'login' => $login,
                'mot_de_passe' => password_hash($motDePasse, PASSWORD_DEFAULT),
            ]);
            $compteExiste = true;
            $message = 'Le compte administrateur a été créé.';
        }
    }
}
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Compte administrateur | FITCORE</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="login-page">
    <main class="login-layout">
        <section class="login-presentation">
            <a class="brand" href="login.php">
                <span class="brand-mark">FC</span>
                <span class="brand-name">FIT<span>CORE</span></span>
            </a>
            <div class="login-message">
                <p class="eyebrow">CONFIGURATION INITIALE</p>
                <h1>Votre compte,<br><span>pour commencer.</span></h1>
                <p>Cette page crée une seule fois le compte administrateur principal.</p>
            </div>
        </section>
        <section class="login-form-side">
            <div class="login-card">
                <div class="login-card-heading">
                    <p class="eyebrow">COMPTE ADMINISTRATEUR</p>
                    <h2>Créer l’accès principal</h2>
                </div>
                <?php messageErreurs($erreurs); ?>
                <?php if ($message !== ''): ?>
                    <div class="notice notice-success" role="status"><?= e($message) ?></div>
                    <a class="button button-primary button-full" href="login.php">Ouvrir la connexion</a>
                <?php elseif ($compteExiste): ?>
                    <div class="notice notice-success" role="status">Un compte administrateur existe déjà.</div>
                    <a class="button button-primary button-full" href="login.php">Ouvrir la connexion</a>
                <?php else: ?>
                    <form method="post" class="form-stack">
                        <input type="hidden" name="csrf" value="<?= e($jeton) ?>">
                        <div class="form-field">
                            <label for="login">Identifiant</label>
                            <input id="login" name="login" type="text" maxlength="50" value="<?= e($login) ?>" autocomplete="username" required>
                        </div>
                        <div class="form-field">
                            <label for="password">Mot de passe (10 caractères minimum)</label>
                            <input id="password" name="password" type="password" minlength="10" autocomplete="new-password" required>
                        </div>
                        <div class="form-field">
                            <label for="password_confirm">Confirmer le mot de passe</label>
                            <input id="password_confirm" name="password_confirm" type="password" minlength="10" autocomplete="new-password" required>
                        </div>
                        <button class="button button-primary button-full" type="submit">Créer le compte</button>
                    </form>
                <?php endif; ?>
            </div>
        </section>
    </main>
</body>
</html>
