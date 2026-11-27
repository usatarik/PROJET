<?php
require_once __DIR__ . '/config/connexion.php';
require_once __DIR__ . '/includes/fonctions.php';
exigerConnexion();

$page = max(1, (int) ($_GET['page'] ?? 1));
$parPage = 10;
$nombreTotal = (int) $pdo->query('SELECT COUNT(*) FROM activites')->fetchColumn();
$nombrePages = max(1, (int) ceil($nombreTotal / $parPage));
$page = min($page, $nombrePages);
$requete = $pdo->prepare(
    'SELECT a.*,
            (SELECT COUNT(*) FROM inscriptions i WHERE i.id_activite = a.id_activite) AS nb_inscrits
     FROM activites a
     ORDER BY a.nom
     LIMIT :limite OFFSET :debut'
);
$requete->bindValue('limite', $parPage, PDO::PARAM_INT);
$requete->bindValue('debut', ($page - 1) * $parPage, PDO::PARAM_INT);
$requete->execute();
$activites = $requete->fetchAll();

require __DIR__ . '/includes/header.php';
$pageActive = 'activites';
?>
<div class="workspace">
    <?php require __DIR__ . '/includes/sidebar.php'; ?>
    <main class="main-content">
        <section class="page-heading">
            <div><p class="eyebrow">BOUGER ENSEMBLE</p><h1>Activités</h1><p class="page-intro"><?= count($activites) ?> activité(s) proposée(s).</p></div>
            <a class="button button-primary" href="ajouter_activite.php"><span aria-hidden="true">+</span> Ajouter une activité</a>
        </section>
        <?php if (isset($_GET['ajout'])): ?>
            <div class="notice notice-success" role="status">L’activité a été ajoutée.</div>
        <?php elseif (isset($_GET['modification'])): ?>
            <div class="notice notice-success" role="status">L’activité a été mise à jour.</div>
        <?php elseif (isset($_GET['suppression'])): ?>
            <div class="notice notice-success" role="status">L’activité a été supprimée.</div>
        <?php elseif (isset($_GET['erreur'])): ?>
            <div class="notice notice-error" role="alert">L’action demandée n’a pas pu être effectuée.</div>
        <?php endif; ?>
        <section class="content-panel table-panel" aria-label="Liste des activités">
            <?php if ($activites === []): ?>
                <div class="empty-state">
                    <span class="empty-state-icon" aria-hidden="true">AC</span>
                    <h3>Aucune activité pour le moment</h3>
                    <p>Ajoute une première activité pour commencer à organiser le club.</p>
                </div>
            <?php else: ?>
                <div class="table-scroll">
                    <table class="data-table">
                        <thead><tr><th>Activité</th><th>Entraîneur</th><th>Horaire</th><th>Inscrits / capacité</th><th><span class="sr-only">Actions</span></th></tr></thead>
                        <tbody>
                            <?php foreach ($activites as $activite): ?>
                                <tr>
                                    <td><strong><?= e($activite['nom']) ?></strong><small><?= e($activite['description'] ?: 'Aucune description') ?></small></td>
                                    <td><?= e($activite['entraineur']) ?></td>
                                    <td><?= e($activite['horaire']) ?></td>
                                    <td><?= (int) $activite['nb_inscrits'] ?> / <?= (int) $activite['capacite_max'] ?></td>
                                    <td class="table-actions">
                                        <a class="action-link" href="modifier_activite.php?id=<?= (int) $activite['id_activite'] ?>">Modifier</a>
                                        <a class="action-link action-danger" href="supprimer_activite.php?id=<?= (int) $activite['id_activite'] ?>">Supprimer</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
        <?php rendrePagination($page, $nombrePages, 'activites.php'); ?>
    </main>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
