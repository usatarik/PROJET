<?php
require_once __DIR__ . '/config/connexion.php';
require_once __DIR__ . '/includes/fonctions.php';
exigerConnexion();

$activite = ['nom' => '', 'description' => '', 'entraineur' => '', 'capacite_max' => '20', 'horaire' => ''];
$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$activite, $erreurs] = validerActivite($_POST);

    if ($erreurs === []) {
        $requete = $pdo->prepare(
            'INSERT INTO activites (nom, description, entraineur, capacite_max, horaire)
             VALUES (:nom, :description, :entraineur, :capacite_max, :horaire)'
        );
        $requete->execute([
            'nom' => $activite['nom'],
            'description' => $activite['description'] !== '' ? $activite['description'] : null,
            'entraineur' => $activite['entraineur'],
            'capacite_max' => (int) $activite['capacite_max'],
            'horaire' => $activite['horaire'],
        ]);
        header('Location: activites.php?ajout=1');
        exit;
    }
}

require __DIR__ . '/includes/header.php';
$pageActive = 'activites';
?>
<div class="workspace">
    <?php require __DIR__ . '/includes/sidebar.php'; ?>
    <main class="main-content">
        <section class="page-heading">
            <div><p class="eyebrow">PROGRAMME DU CLUB</p><h1>Ajouter une activité</h1><p class="page-intro">Définis les informations et la capacité du groupe.</p></div>
        </section>
        <?php $libelleBouton = 'Enregistrer l’activité'; require __DIR__ . '/includes/formulaire_activite.php'; ?>
    </main>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
