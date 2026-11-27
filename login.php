<?php
require_once __DIR__ . '/config/connexion.php';
require_once __DIR__ . '/includes/fonctions.php';

demarrerSession();
if (estConnecte()) {
    header('Location: index.php');
    exit;
}

$erreurs = [];
$identifiant = (string) ($_COOKIE['fitcore_login'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifiant = trim((string) ($_POST['login'] ?? ''));
    $motDePasse = (string) ($_POST['password'] ?? '');

    if (!verifierJetonCsrf()) {
        $erreurs[] = 'La session du formulaire a expiré. Réessayez.';
    } elseif ($identifiant === '' || $motDePasse === '') {
        $erreurs[] = 'Saisis ton identifiant et ton mot de passe.';
    } else {
        $lecture = $pdo->prepare('SELECT id_utilisateur, login, mot_de_passe FROM utilisateurs WHERE login = :login');
        $lecture->execute(['login' => $identifiant]);
        $utilisateur = $lecture->fetch();

        if (!$utilisateur || !password_verify($motDePasse, $utilisateur['mot_de_passe'])) {
            $erreurs[] = 'Identifiant ou mot de passe incorrect.';
        } else {
            session_regenerate_id(true);
            $_SESSION['utilisateur'] = [
                'id' => (int) $utilisateur['id_utilisateur'],
                'login' => $utilisateur['login'],
            ];

            if (!empty($_POST['remember'])) {
                setcookie('fitcore_login', $identifiant, [
                    'expires' => time() + 2592000,
                    'path' => '/',
                    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
                    'httponly' => true,
                    'samesite' => 'Lax',
                ]);
            } else {
                setcookie('fitcore_login', '', [
                    'expires' => time() - 3600,
                    'path' => '/',
                    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
                    'httponly' => true,
                    'samesite' => 'Lax',
                ]);
            }

            header('Location: index.php');
            exit;
        }
    }
}

$jeton = jetonCsrf();
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#111214">
    <title>Connexion | FITCORE</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="login-page">
    <main class="login-layout">
        <section class="login-presentation">
            <a class="brand" href="index.php" aria-label="FITCORE">
                <span class="brand-mark">FC</span>
                <span class="brand-name">FIT<span>CORE</span></span>
            </a>
            <div class="login-message">
                <p class="eyebrow">LA PERFORMANCE, EN ÉQUIPE</p>
                <h1>Le club avance.<br><span>Vous gardez le cap.</span></h1>
                <p>Un espace simple et centralisé pour organiser la vie de votre club sportif.</p>
            </div>
            <p class="login-side-footer">FITCORE <span>•</span> Administration</p>
        </section>

        <section class="login-form-side">
            <div class="login-card">
                <div class="login-card-heading">
                    <span class="login-small-mark">FC</span>
                    <p class="eyebrow">ESPACE SÉCURISÉ</p>
                    <h2>Bon retour parmi nous</h2>
                    <p>Connectez-vous pour gérer votre club.</p>
                </div>
                <form action="login.php" method="post" class="form-stack">
                    <?php messageErreurs($erreurs); ?>
                    <input type="hidden" name="csrf" value="<?= e($jeton) ?>">
                    <div class="form-field">
                        <label for="login">Identifiant</label>
                        <input id="login" name="login" type="text" autocomplete="username" value="<?= e($identifiant) ?>" placeholder="Votre identifiant" required>
                    </div>
                    <div class="form-field">
                        <label for="password">Mot de passe</label>
                        <input id="password" name="password" type="password" autocomplete="current-password" placeholder="Votre mot de passe" required>
                    </div>
                    <label class="checkbox-field">
                        <input type="checkbox" name="remember">
                        <span>Se souvenir de moi</span>
                    </label>
                    <button class="button button-primary button-full" type="submit">Se connecter <span aria-hidden="true">→</span></button>
                </form>
                <p class="login-security"><span aria-hidden="true">●</span> Connexion réservée à l'équipe d'administration</p>
            </div>
        </section>
    </main>
</body>
</html>
