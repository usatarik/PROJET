<?php
require_once __DIR__ . '/config/connexion.php';
require_once __DIR__ . '/includes/fonctions.php';
exigerConnexion();

$erreurs = [];
$formulaire = ['id_membre' => '', 'id_activite' => '', 'id_inscription' => ''];
$requeteMembres = $pdo->query('SELECT id_membre, nom, prenom FROM membres ORDER BY nom, prenom');
$membres = $requeteMembres->fetchAll();
$requeteActivites = $pdo->query('SELECT id_activite, nom, capacite_max FROM activites ORDER BY nom');
$activites = $requeteActivites->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = (string) ($_POST['action'] ?? '');
    $idInscription = filter_var($_POST['id_inscription'] ?? null, FILTER_VALIDATE_INT);

    if ($action === 'supprimer') {
        if (!$idInscription || $idInscription < 1) {
            $erreurs[] = 'L’inscription sélectionnée est invalide.';
        } else {
            $suppression = $pdo->prepare('DELETE FROM inscriptions WHERE id_inscription = :id');
            $suppression->execute(['id' => $idInscription]);
            header('Location: inscriptions.php?suppression=1');
            exit;
        }
    } elseif ($action === 'enregistrer') {
        $formulaire = [
            'id_membre' => trim((string) ($_POST['id_membre'] ?? '')),
            'id_activite' => trim((string) ($_POST['id_activite'] ?? '')),
            'id_inscription' => trim((string) ($_POST['id_inscription'] ?? '')),
        ];
        $idMembre = filter_var($formulaire['id_membre'], FILTER_VALIDATE_INT);
        $idActivite = filter_var($formulaire['id_activite'], FILTER_VALIDATE_INT);
        $idInscription = $formulaire['id_inscription'] === ''
            ? null
            : filter_var($formulaire['id_inscription'], FILTER_VALIDATE_INT);

        if (!$idMembre || $idMembre < 1 || !$idActivite || $idActivite < 1
            || ($idInscription !== null && (!$idInscription || $idInscription < 1))) {
            $erreurs[] = 'Sélectionne un membre et une activité valides.';
        } else {
            $pdo->beginTransaction();
            try {
                $lectureActivite = $pdo->prepare(
                    'SELECT capacite_max FROM activites WHERE id_activite = :id FOR UPDATE'
                );
                $lectureActivite->execute(['id' => $idActivite]);
                $capacite = $lectureActivite->fetchColumn();

                $lectureMembre = $pdo->prepare('SELECT COUNT(*) FROM membres WHERE id_membre = :id');
                $lectureMembre->execute(['id' => $idMembre]);
                $membreExiste = (int) $lectureMembre->fetchColumn() > 0;

                if ($capacite === false || !$membreExiste) {
                    $erreurs[] = 'Le membre ou l’activité sélectionné n’existe plus.';
                } else {
                    if ($idInscription !== null) {
                        $lectureInscription = $pdo->prepare(
                            'SELECT COUNT(*) FROM inscriptions WHERE id_inscription = :id'
                        );
                        $lectureInscription->execute(['id' => $idInscription]);
                        if ((int) $lectureInscription->fetchColumn() === 0) {
                            $erreurs[] = 'L’inscription à modifier est introuvable.';
                        }
                    }

                    if ($erreurs === []) {
                        if ($idInscription === null) {
                            $doublon = $pdo->prepare(
                                'SELECT COUNT(*) FROM inscriptions WHERE id_membre = :membre AND id_activite = :activite'
                            );
                            $doublon->execute(['membre' => $idMembre, 'activite' => $idActivite]);
                        } else {
                            $doublon = $pdo->prepare(
                                'SELECT COUNT(*) FROM inscriptions
                                 WHERE id_membre = :membre AND id_activite = :activite AND id_inscription <> :id'
                            );
                            $doublon->execute([
                                'membre' => $idMembre,
                                'activite' => $idActivite,
                                'id' => $idInscription,
                            ]);
                        }
                        if ((int) $doublon->fetchColumn() > 0) {
                            $erreurs[] = 'Ce membre est déjà inscrit à cette activité.';
                        }
                    }

                    if ($erreurs === []) {
                        if ($idInscription === null) {
                            $compte = $pdo->prepare(
                                'SELECT COUNT(*) FROM inscriptions WHERE id_activite = :activite'
                            );
                            $compte->execute(['activite' => $idActivite]);
                        } else {
                            $compte = $pdo->prepare(
                                'SELECT COUNT(*) FROM inscriptions
                                 WHERE id_activite = :activite AND id_inscription <> :id'
                            );
                            $compte->execute(['activite' => $idActivite, 'id' => $idInscription]);
                        }
                        if ((int) $compte->fetchColumn() >= (int) $capacite) {
                            $erreurs[] = 'Cette activité a atteint sa capacité maximale.';
                        }
                    }
                }

                if ($erreurs !== []) {
                    $pdo->rollBack();
                } elseif ($idInscription === null) {
                    $ajout = $pdo->prepare(
                        'INSERT INTO inscriptions (id_membre, id_activite) VALUES (:membre, :activite)'
                    );
                    $ajout->execute(['membre' => $idMembre, 'activite' => $idActivite]);
                    $pdo->commit();
                    header('Location: inscriptions.php?ajout=1');
                    exit;
                } else {
                    $modification = $pdo->prepare(
                        'UPDATE inscriptions SET id_membre = :membre, id_activite = :activite
                         WHERE id_inscription = :id'
                    );
                    $modification->execute([
                        'membre' => $idMembre,
                        'activite' => $idActivite,
                        'id' => $idInscription,
                    ]);
                    $pdo->commit();
                    header('Location: inscriptions.php?modification=1');
                    exit;
                }
            } catch (PDOException $exception) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                if ($exception->getCode() === '23000') {
                    $erreurs[] = 'Cette inscription existe déjà ou les données liées ne sont plus disponibles.';
                } else {
                    throw $exception;
                }
            }
        }
    } else {
        $erreurs[] = 'L’action demandée n’est pas reconnue.';
    }
}

$modifierId = filter_var($_GET['modifier'] ?? null, FILTER_VALIDATE_INT);
$inscriptionAModifier = null;
if ($modifierId && $modifierId > 0) {
    $lecture = $pdo->prepare('SELECT id_inscription, id_membre, id_activite FROM inscriptions WHERE id_inscription = :id');
    $lecture->execute(['id' => $modifierId]);
    $inscriptionAModifier = $lecture->fetch();
    if ($inscriptionAModifier) {
        $formulaire = $inscriptionAModifier;
    }
}

$suppressionId = filter_var($_GET['supprimer'] ?? null, FILTER_VALIDATE_INT);
$inscriptionASupprimer = null;
if ($suppressionId && $suppressionId > 0) {
    $lecture = $pdo->prepare(
        'SELECT i.id_inscription, m.prenom, m.nom, a.nom AS activite
         FROM inscriptions i
         JOIN membres m ON m.id_membre = i.id_membre
         JOIN activites a ON a.id_activite = i.id_activite
         WHERE i.id_inscription = :id'
    );
    $lecture->execute(['id' => $suppressionId]);
    $inscriptionASupprimer = $lecture->fetch();
}

$page = max(1, (int) ($_GET['page'] ?? 1));
$parPage = 10;
$nombreTotal = (int) $pdo->query('SELECT COUNT(*) FROM inscriptions')->fetchColumn();
$nombrePages = max(1, (int) ceil($nombreTotal / $parPage));
$page = min($page, $nombrePages);
$requeteInscriptions = $pdo->prepare(
    'SELECT i.id_inscription, i.date_inscription, m.prenom, m.nom, a.nom AS activite
     FROM inscriptions i
     JOIN membres m ON m.id_membre = i.id_membre
     JOIN activites a ON a.id_activite = i.id_activite
     ORDER BY i.date_inscription DESC, i.id_inscription DESC
     LIMIT :limite OFFSET :debut'
);
$requeteInscriptions->bindValue('limite', $parPage, PDO::PARAM_INT);
$requeteInscriptions->bindValue('debut', ($page - 1) * $parPage, PDO::PARAM_INT);
$requeteInscriptions->execute();
$inscriptions = $requeteInscriptions->fetchAll();

require __DIR__ . '/includes/header.php';
$pageActive = 'inscriptions';
?>
<div class="workspace">
    <?php require __DIR__ . '/includes/sidebar.php'; ?>
    <main class="main-content">
        <section class="page-heading">
            <div><p class="eyebrow">PARTICIPATION AUX ACTIVITÉS</p><h1>Inscriptions</h1><p class="page-intro"><?= count($inscriptions) ?> inscription(s) enregistrée(s).</p></div>
        </section>

        <?php if (isset($_GET['ajout'])): ?>
            <div class="notice notice-success" role="status">L’inscription a été ajoutée.</div>
        <?php elseif (isset($_GET['modification'])): ?>
            <div class="notice notice-success" role="status">L’inscription a été mise à jour.</div>
        <?php elseif (isset($_GET['suppression'])): ?>
            <div class="notice notice-success" role="status">L’inscription a été supprimée.</div>
        <?php endif; ?>
        <?php messageErreurs($erreurs); ?>

        <?php if ($inscriptionASupprimer): ?>
            <section class="content-panel confirm-panel">
                <h2>Confirmer la suppression</h2>
                <p>L’inscription de <strong><?= e($inscriptionASupprimer['prenom'] . ' ' . $inscriptionASupprimer['nom']) ?></strong> à <strong><?= e($inscriptionASupprimer['activite']) ?></strong> sera supprimée.</p>
                <form method="post" class="form-actions">
                    <input type="hidden" name="action" value="supprimer">
                    <input type="hidden" name="id_inscription" value="<?= (int) $inscriptionASupprimer['id_inscription'] ?>">
                    <a class="button button-secondary" href="inscriptions.php">Annuler</a>
                    <button class="button button-danger" type="submit">Supprimer l’inscription</button>
                </form>
            </section>
        <?php else: ?>
            <section class="content-panel form-panel registration-panel">
                <div class="panel-heading panel-heading-inline">
                    <div><p class="eyebrow">GESTION DES PARTICIPANTS</p><h2><?= $inscriptionAModifier ? 'Modifier une inscription' : 'Inscrire un membre' ?></h2></div>
                    <?php if ($inscriptionAModifier): ?><a class="text-link" href="inscriptions.php">Annuler la modification</a><?php endif; ?>
                </div>
                <?php if ($membres === [] || $activites === []): ?>
                    <p class="page-intro">Ajoute au moins un membre et une activité avant de créer une inscription.</p>
                <?php else: ?>
                    <form method="post" class="registration-form">
                        <input type="hidden" name="action" value="enregistrer">
                        <input type="hidden" name="id_inscription" value="<?= e($formulaire['id_inscription'] ?? '') ?>">
                        <div class="form-grid">
                            <div class="form-field">
                                <label for="id_membre">Membre <span class="required-mark">*</span></label>
                                <select id="id_membre" name="id_membre" required>
                                    <option value="">Choisir un membre</option>
                                    <?php foreach ($membres as $membre): ?>
                                        <option value="<?= (int) $membre['id_membre'] ?>"<?= (string) $formulaire['id_membre'] === (string) $membre['id_membre'] ? ' selected' : '' ?>><?= e($membre['prenom'] . ' ' . $membre['nom']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-field">
                                <label for="id_activite">Activité <span class="required-mark">*</span></label>
                                <select id="id_activite" name="id_activite" required>
                                    <option value="">Choisir une activité</option>
                                    <?php foreach ($activites as $activite): ?>
                                        <option value="<?= (int) $activite['id_activite'] ?>"<?= (string) $formulaire['id_activite'] === (string) $activite['id_activite'] ? ' selected' : '' ?>><?= e($activite['nom']) ?> — capacité <?= (int) $activite['capacite_max'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-actions">
                            <?php if ($inscriptionAModifier): ?><a class="button button-secondary" href="inscriptions.php">Annuler</a><?php endif; ?>
                            <button class="button button-primary" type="submit"><?= $inscriptionAModifier ? 'Enregistrer les modifications' : 'Inscrire le membre' ?></button>
                        </div>
                    </form>
                <?php endif; ?>
            </section>
        <?php endif; ?>

        <section class="content-panel table-panel registration-list" aria-label="Liste des inscriptions">
            <div class="panel-heading"><div><p class="eyebrow">SUIVI DU CLUB</p><h2>Inscriptions enregistrées</h2></div></div>
            <?php if ($inscriptions === []): ?>
                <div class="empty-state"><span class="empty-state-icon" aria-hidden="true">IN</span><h3>Aucune inscription</h3><p>Les inscriptions apparaîtront ici.</p></div>
            <?php else: ?>
                <div class="table-scroll">
                    <table class="data-table">
                        <thead><tr><th>Membre</th><th>Activité</th><th>Date d’inscription</th><th><span class="sr-only">Actions</span></th></tr></thead>
                        <tbody>
                            <?php foreach ($inscriptions as $inscription): ?>
                                <tr>
                                    <td><strong><?= e($inscription['prenom'] . ' ' . $inscription['nom']) ?></strong></td>
                                    <td><?= e($inscription['activite']) ?></td>
                                    <td><?= e($inscription['date_inscription']) ?></td>
                                    <td class="table-actions">
                                        <a class="action-link" href="inscriptions.php?modifier=<?= (int) $inscription['id_inscription'] ?>">Modifier</a>
                                        <a class="action-link action-danger" href="inscriptions.php?supprimer=<?= (int) $inscription['id_inscription'] ?>">Supprimer</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
        <?php rendrePagination($page, $nombrePages, 'inscriptions.php'); ?>
    </main>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
