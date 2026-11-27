<?php
require_once __DIR__ . '/config/connexion.php';
require_once __DIR__ . '/includes/fonctions.php';
exigerConnexion();

$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    header('Location: activites.php?erreur=identifiant');
    exit;
}

$lecture = $pdo->prepare('SELECT * FROM activites WHERE id_activite = :id');
$lecture->execute(['id' => $id]);
$activite = $lecture->fetch();
if (!$activite) {
    header('Location: activites.php?erreur=introuvable');
    exit;
}

$erreurs = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$activite, $erreurs] = validerActivite($_POST);
    if ($erreurs === []) {
        $requete = $pdo->prepare(
            'UPDATE activites
             SET nom = :nom, description = :description, entraineur = :entraineur,
                 capacite_max = :capacite_max, horaire = :horaire
             WHERE id_activite = :id'
        );
        $requete->execute([
            'nom' => $activite['nom'],
            'description' => $activite['description'] !== '' ? $activite['description'] : null,
            'entraineur' => $activite['entraineur'],
            'capacite_max' => (int) $activite['capacite_max'],
            'horaire' => $activite['horaire'],
            'id' => $id,
        ]);
        header('Location: activites.php?modification=1');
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
            <div><p class="eyebrow">PROGRAMME DU CLUB</p><h1>Modifier une activité</h1><p class="page-intro">Mets à jour les informations de <?= e($activite['nom']) ?>.</p></div>
        </section>
        <?php $libelleBouton = 'Enregistrer les modifications'; require __DIR__ . '/includes/formulaire_activite.php'; ?>
    </main>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
