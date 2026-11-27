<?php
require_once __DIR__ . '/config/connexion.php';
require_once __DIR__ . '/includes/fonctions.php';
exigerConnexion();

$membre = [
    'nom' => '',
    'prenom' => '',
    'date_naissance' => '',
    'sexe' => '',
    'telephone' => '',
    'email' => '',
    'date_inscription' => date('Y-m-d'),
    'statut' => 'Actif',
];
$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$membre, $erreurs] = validerMembre($_POST);

    if ($erreurs === [] && $membre['email'] !== '') {
        $verification = $pdo->prepare('SELECT COUNT(*) FROM membres WHERE email = :email');
        $verification->execute(['email' => $membre['email']]);
        if ((int) $verification->fetchColumn() > 0) {
            $erreurs[] = 'Cette adresse courriel est déjà utilisée par un autre membre.';
        }
    }

    if ($erreurs === []) {
        $requete = $pdo->prepare(
            'INSERT INTO membres (nom, prenom, date_naissance, sexe, telephone, email, date_inscription, statut)
             VALUES (:nom, :prenom, :date_naissance, :sexe, :telephone, :email, :date_inscription, :statut)'
        );
        $requete->execute([
            'nom' => $membre['nom'],
            'prenom' => $membre['prenom'],
            'date_naissance' => $membre['date_naissance'],
            'sexe' => $membre['sexe'],
            'telephone' => $membre['telephone'] !== '' ? $membre['telephone'] : null,
            'email' => $membre['email'] !== '' ? $membre['email'] : null,
            'date_inscription' => $membre['date_inscription'],
            'statut' => $membre['statut'],
        ]);
        header('Location: membres.php?ajout=1');
        exit;
    }
}

require __DIR__ . '/includes/header.php';
$pageActive = 'membres';
?>
<div class="workspace">
    <?php require __DIR__ . '/includes/sidebar.php'; ?>
    <main class="main-content">
        <section class="page-heading">
            <div><p class="eyebrow">GESTION DES MEMBRES</p><h1>Ajouter un membre</h1><p class="page-intro">Complète les informations du nouveau membre.</p></div>
        </section>
        <?php $libelleBouton = 'Enregistrer le membre'; require __DIR__ . '/includes/formulaire_membre.php'; ?>
    </main>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
