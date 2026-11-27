<?php
require_once __DIR__ . '/config/connexion.php';
require_once __DIR__ . '/includes/fonctions.php';
exigerConnexion();

$nombreMembres = (int) $pdo->query('SELECT COUNT(*) FROM membres')->fetchColumn();
$nombreActivites = (int) $pdo->query('SELECT COUNT(*) FROM activites')->fetchColumn();
$nombreInscriptions = (int) $pdo->query('SELECT COUNT(*) FROM inscriptions')->fetchColumn();
$nombreActifs = (int) $pdo->query("SELECT COUNT(*) FROM membres WHERE statut = 'Actif'")->fetchColumn();
$activites = $pdo->query(
    'SELECT a.id_activite, a.nom, a.entraineur, a.horaire, a.capacite_max,
            (SELECT COUNT(*) FROM inscriptions i WHERE i.id_activite = a.id_activite) AS nb_inscrits
     FROM activites a
     ORDER BY a.nom
     LIMIT 5'
)->fetchAll();

require __DIR__ . '/includes/header.php';
$pageActive = 'dashboard';
?>
<div class="workspace">
    <?php require __DIR__ . '/includes/sidebar.php'; ?>
    <main class="main-content">
        <section class="page-heading">
            <div>
                <p class="eyebrow">VOTRE CLUB, EN UN COUP D'ŒIL</p>
                <h1>Tableau de bord</h1>
                <p class="page-intro">Retrouvez ici les indicateurs essentiels de votre club sportif.</p>
            </div>
            <a class="button button-primary" href="ajouter_membre.php">
                <span aria-hidden="true">+</span> Ajouter un membre
            </a>
        </section>

        <section class="stats-grid" aria-label="Statistiques du club">
            <article class="stat-card">
                <div class="stat-card-top"><span class="stat-icon">MB</span><span class="stat-trend">CLUB</span></div>
                <p class="stat-label">Membres au total</p>
                <p class="stat-value"><?= $nombreMembres ?></p>
                <p class="stat-caption">Membres enregistrés</p>
            </article>
            <article class="stat-card">
                <div class="stat-card-top"><span class="stat-icon stat-icon-gold">AC</span><span class="stat-trend">SPORT</span></div>
                <p class="stat-label">Activités sportives</p>
                <p class="stat-value"><?= $nombreActivites ?></p>
                <p class="stat-caption">Activités proposées</p>
            </article>
            <article class="stat-card">
                <div class="stat-card-top"><span class="stat-icon stat-icon-outline">IN</span><span class="stat-trend">SAISON</span></div>
                <p class="stat-label">Inscriptions</p>
                <p class="stat-value"><?= $nombreInscriptions ?></p>
                <p class="stat-caption">Inscriptions aux activités</p>
            </article>
            <article class="stat-card stat-card-highlight">
                <div class="stat-card-top"><span class="stat-icon stat-icon-light">OK</span><span class="stat-trend">ACTIF</span></div>
                <p class="stat-label">Membres actifs</p>
                <p class="stat-value"><?= $nombreActifs ?></p>
                <p class="stat-caption">Statut actif dans le club</p>
            </article>
        </section>

        <section class="content-panel">
            <div class="panel-heading">
                <div>
                    <p class="eyebrow">ORGANISATION</p>
                    <h2>Prochaines activités</h2>
                </div>
                <a class="text-link" href="activites.php">Voir les activités <span aria-hidden="true">→</span></a>
            </div>
            <?php if ($activites === []): ?>
                <div class="empty-state">
                    <span class="empty-state-icon" aria-hidden="true">FC</span>
                    <h3>Votre espace est prêt</h3>
                    <p>Ajoutez une première activité pour commencer à organiser le club.</p>
                    <a class="button button-secondary" href="ajouter_activite.php">Ajouter une activité</a>
                </div>
            <?php else: ?>
                <div class="table-scroll">
                    <table class="data-table">
                        <thead><tr><th>Activité</th><th>Entraîneur</th><th>Horaire</th><th>Inscriptions</th></tr></thead>
                        <tbody>
                            <?php foreach ($activites as $activite): ?>
                                <tr>
                                    <td><strong><?= e($activite['nom']) ?></strong></td>
                                    <td><?= e($activite['entraineur']) ?></td>
                                    <td><?= e($activite['horaire']) ?></td>
                                    <td><?= (int) $activite['nb_inscrits'] ?> / <?= (int) $activite['capacite_max'] ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
    </main>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
