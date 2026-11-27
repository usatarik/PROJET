<?php
require_once __DIR__ . '/config/connexion.php';
require_once __DIR__ . '/includes/fonctions.php';
exigerConnexion();

$id = filter_var($_GET['id'] ?? $_POST['id'] ?? null, FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    header('Location: membres.php?erreur=identifiant');
    exit;
}

$lecture = $pdo->prepare('SELECT id_membre, nom, prenom FROM membres WHERE id_membre = :id');
$lecture->execute(['id' => $id]);
$membre = $lecture->fetch();
if (!$membre) {
    header('Location: membres.php?erreur=introuvable');
    exit;
}

$erreurs = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $inscriptions = $pdo->prepare('SELECT COUNT(*) FROM inscriptions WHERE id_membre = :id');
    $inscriptions->execute(['id' => $id]);

    if ((int) $inscriptions->fetchColumn() > 0) {
        $erreurs[] = 'Ce membre a des inscriptions. Supprime d’abord ses inscriptions avant de supprimer sa fiche.';
    } else {
        $suppression = $pdo->prepare('DELETE FROM membres WHERE id_membre = :id');
        $suppression->execute(['id' => $id]);
        header('Location: membres.php?suppression=1');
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
            <div><p class="eyebrow">GESTION DES MEMBRES</p><h1>Supprimer un membre</h1><p class="page-intro">Vérifie cette action avant de continuer.</p></div>
        </section>
        <?php messageErreurs($erreurs); ?>
        <section class="content-panel confirm-panel">
            <h2>Confirmer la suppression</h2>
            <p>Le membre <strong><?= e($membre['prenom'] . ' ' . $membre['nom']) ?></strong> sera supprimé. Cette action est définitive.</p>
            <form method="post" class="form-actions">
                <input type="hidden" name="id" value="<?= (int) $id ?>">
                <a class="button button-secondary" href="membres.php">Annuler</a>
                <button class="button button-danger" type="submit">Supprimer le membre</button>
            </form>
        </section>
    </main>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
