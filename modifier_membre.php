<?php
require_once __DIR__ . '/config/connexion.php';
require_once __DIR__ . '/includes/fonctions.php';
exigerConnexion();

$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    header('Location: membres.php?erreur=identifiant');
    exit;
}

$lecture = $pdo->prepare('SELECT * FROM membres WHERE id_membre = :id');
$lecture->execute(['id' => $id]);
$membre = $lecture->fetch();
if (!$membre) {
    header('Location: membres.php?erreur=introuvable');
    exit;
}

$erreurs = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$membre, $erreurs] = validerMembre($_POST);

    if ($erreurs === [] && $membre['email'] !== '') {
        $verification = $pdo->prepare('SELECT COUNT(*) FROM membres WHERE email = :email AND id_membre <> :id');
        $verification->execute(['email' => $membre['email'], 'id' => $id]);
        if ((int) $verification->fetchColumn() > 0) {
            $erreurs[] = 'Cette adresse courriel est déjà utilisée par un autre membre.';
        }
    }

    if ($erreurs === []) {
        $requete = $pdo->prepare(
            'UPDATE membres
             SET nom = :nom, prenom = :prenom, date_naissance = :date_naissance, sexe = :sexe,
                 telephone = :telephone, email = :email, date_inscription = :date_inscription, statut = :statut
             WHERE id_membre = :id'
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
            'id' => $id,
        ]);
        header('Location: membres.php?modification=1');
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
            <div><p class="eyebrow">GESTION DES MEMBRES</p><h1>Modifier un membre</h1><p class="page-intro">Mets à jour la fiche de <?= e($membre['prenom'] . ' ' . $membre['nom']) ?>.</p></div>
        </section>
        <?php $libelleBouton = 'Enregistrer les modifications'; require __DIR__ . '/includes/formulaire_membre.php'; ?>
    </main>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
