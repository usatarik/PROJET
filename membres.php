<?php
require_once __DIR__ . '/config/connexion.php';
require_once __DIR__ . '/includes/fonctions.php';
exigerConnexion();

$recherche = trim((string) ($_GET['recherche'] ?? ''));
$page = max(1, (int) ($_GET['page'] ?? 1));
$parPage = 10;
$filtre = '';
$parametres = [];
if ($recherche !== '') {
    $filtre = ' WHERE nom LIKE :nom OR prenom LIKE :prenom OR email LIKE :email';
    $motif = '%' . $recherche . '%';
    $parametres = ['nom' => $motif, 'prenom' => $motif, 'email' => $motif];
}
$count = $pdo->prepare('SELECT COUNT(*) FROM membres' . $filtre);
$count->execute($parametres);
$nombrePages = max(1, (int) ceil((int) $count->fetchColumn() / $parPage));
$page = min($page, $nombrePages);
$requete = $pdo->prepare(
    'SELECT id_membre, nom, prenom, date_naissance, telephone, email, date_inscription, statut
     FROM membres' . $filtre . ' ORDER BY nom, prenom LIMIT :limite OFFSET :debut'
);
foreach ($parametres as $cle => $valeur) {
    $requete->bindValue($cle, $valeur);
}
$requete->bindValue('limite', $parPage, PDO::PARAM_INT);
$requete->bindValue('debut', ($page - 1) * $parPage, PDO::PARAM_INT);
$requete->execute();
$membres = $requete->fetchAll();

require __DIR__ . '/includes/header.php';
$pageActive = 'membres';
?>
<div class="workspace">
    <?php require __DIR__ . '/includes/sidebar.php'; ?>
    <main class="main-content">
        <section class="page-heading">
            <div>
                <p class="eyebrow">VOTRE COMMUNAUTÉ</p>
                <h1>Membres</h1>
                <p class="page-intro"><?= count($membres) ?> résultat(s) affiché(s).</p>
            </div>
            <a class="button button-primary" href="ajouter_membre.php"><span aria-hidden="true">+</span> Ajouter un membre</a>
        </section>

        <?php if (isset($_GET['ajout'])): ?>
            <div class="notice notice-success" role="status">Le membre a été ajouté.</div>
        <?php elseif (isset($_GET['modification'])): ?>
            <div class="notice notice-success" role="status">Les informations du membre ont été mises à jour.</div>
        <?php elseif (isset($_GET['suppression'])): ?>
            <div class="notice notice-success" role="status">Le membre a été supprimé.</div>
        <?php elseif (isset($_GET['erreur'])): ?>
            <div class="notice notice-error" role="alert">L’action demandée n’a pas pu être effectuée.</div>
        <?php endif; ?>

        <form class="search-bar" method="get" action="membres.php">
            <label class="sr-only" for="recherche">Rechercher un membre</label>
            <input id="recherche" name="recherche" type="search" value="<?= e($recherche) ?>" placeholder="Rechercher par nom, prénom ou courriel">
            <button class="button button-secondary" type="submit">Rechercher</button>
            <?php if ($recherche !== ''): ?><a class="text-link" href="membres.php">Effacer</a><?php endif; ?>
        </form>

        <section class="content-panel table-panel" aria-label="Liste des membres">
            <?php if ($membres === []): ?>
                <div class="empty-state">
                    <span class="empty-state-icon" aria-hidden="true">MB</span>
                    <h3>Aucun membre trouvé</h3>
                    <p>Ajoute un membre ou modifie les termes de recherche.</p>
                </div>
            <?php else: ?>
                <div class="table-scroll">
                    <table class="data-table">
                        <thead>
                            <tr><th>Nom complet</th><th>Téléphone</th><th>Courriel</th><th>Inscription</th><th>Statut</th><th><span class="sr-only">Actions</span></th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($membres as $membre): ?>
                                <tr>
                                    <td><strong><?= e($membre['prenom'] . ' ' . $membre['nom']) ?></strong><small>Né(e) le <?= e($membre['date_naissance']) ?></small></td>
                                    <td><?= e($membre['telephone'] ?: '—') ?></td>
                                    <td><?= e($membre['email'] ?: '—') ?></td>
                                    <td><?= e($membre['date_inscription']) ?></td>
                                    <td><span class="status-badge<?= $membre['statut'] === 'Actif' ? ' status-active' : ' status-inactive' ?>"><?= e($membre['statut']) ?></span></td>
                                    <td class="table-actions">
                                        <a class="action-link" href="modifier_membre.php?id=<?= (int) $membre['id_membre'] ?>">Modifier</a>
                                        <a class="action-link action-danger" href="supprimer_membre.php?id=<?= (int) $membre['id_membre'] ?>">Supprimer</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
        <?php rendrePagination($page, $nombrePages, 'membres.php', $recherche !== '' ? ['recherche' => $recherche] : []); ?>
    </main>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
