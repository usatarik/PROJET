<?php
require_once __DIR__ . '/config/connexion.php';
require_once __DIR__ . '/includes/fonctions.php';
exigerConnexion();

$id = filter_var($_GET['id'] ?? $_POST['id'] ?? null, FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    header('Location: activites.php?erreur=identifiant');
    exit;
}

$lecture = $pdo->prepare('SELECT id_activite, nom FROM activites WHERE id_activite = :id');
$lecture->execute(['id' => $id]);
$activite = $lecture->fetch();
if (!$activite) {
    header('Location: activites.php?erreur=introuvable');
    exit;
}

$erreurs = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $inscriptions = $pdo->prepare('SELECT COUNT(*) FROM inscriptions WHERE id_activite = :id');
    $inscriptions->execute(['id' => $id]);

    if ((int) $inscriptions->fetchColumn() > 0) {
        $erreurs[] = 'Cette activité a des inscriptions. Supprime d’abord ses inscriptions avant de supprimer l’activité.';
    } else {
        $suppression = $pdo->prepare('DELETE FROM activites WHERE id_activite = :id');
        $suppression->execute(['id' => $id]);
        header('Location: activites.php?suppression=1');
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
            <div><p class="eyebrow">PROGRAMME DU CLUB</p><h1>Supprimer une activité</h1><p class="page-intro">Vérifie cette action avant de continuer.</p></div>
        </section>
        <?php messageErreurs($erreurs); ?>
        <section class="content-panel confirm-panel">
            <h2>Confirmer la suppression</h2>
            <p>L’activité <strong><?= e($activite['nom']) ?></strong> sera supprimée. Cette action est définitive.</p>
            <form method="post" class="form-actions">
                <input type="hidden" name="id" value="<?= (int) $id ?>">
                <a class="button button-secondary" href="activites.php">Annuler</a>
                <button class="button button-danger" type="submit">Supprimer l’activité</button>
            </form>
        </section>
    </main>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
