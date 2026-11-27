<?php

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function longueurTexte(string $texte): int
{
    return function_exists('mb_strlen') ? mb_strlen($texte, 'UTF-8') : strlen($texte);
}

function dateValide(string $date): bool
{
    $dateObjet = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
    $erreursDate = DateTimeImmutable::getLastErrors();

    return $dateObjet !== false
        && $dateObjet->format('Y-m-d') === $date
        && ($erreursDate === false
            || ($erreursDate['warning_count'] === 0 && $erreursDate['error_count'] === 0));
}

function validerMembre(array $donnees): array
{
    $membre = [
        'nom' => trim((string) ($donnees['nom'] ?? '')),
        'prenom' => trim((string) ($donnees['prenom'] ?? '')),
        'date_naissance' => trim((string) ($donnees['date_naissance'] ?? '')),
        'sexe' => trim((string) ($donnees['sexe'] ?? '')),
        'telephone' => trim((string) ($donnees['telephone'] ?? '')),
        'email' => trim((string) ($donnees['email'] ?? '')),
        'date_inscription' => trim((string) ($donnees['date_inscription'] ?? '')),
        'statut' => trim((string) ($donnees['statut'] ?? 'Actif')),
    ];
    $erreurs = [];

    if ($membre['nom'] === '' || longueurTexte($membre['nom']) > 100) {
        $erreurs[] = 'Le nom est obligatoire et ne doit pas dépasser 100 caractères.';
    }
    if ($membre['prenom'] === '' || longueurTexte($membre['prenom']) > 100) {
        $erreurs[] = 'Le prénom est obligatoire et ne doit pas dépasser 100 caractères.';
    }
    if (!dateValide($membre['date_naissance']) || $membre['date_naissance'] > date('Y-m-d')) {
        $erreurs[] = 'La date de naissance doit être une date valide qui n’est pas dans le futur.';
    }
    if (!in_array($membre['sexe'], ['Femme', 'Homme', 'Autre'], true)) {
        $erreurs[] = 'Sélectionne une valeur valide pour le sexe.';
    }
    if (longueurTexte($membre['telephone']) > 30
        || ($membre['telephone'] !== '' && !preg_match('/^[0-9+().\s-]+$/', $membre['telephone']))) {
        $erreurs[] = 'Le téléphone contient un format invalide ou dépasse 30 caractères.';
    }
    if ($membre['email'] !== ''
        && (!filter_var($membre['email'], FILTER_VALIDATE_EMAIL) || longueurTexte($membre['email']) > 150)) {
        $erreurs[] = 'Saisis une adresse courriel valide de 150 caractères maximum.';
    }
    if (!dateValide($membre['date_inscription'])) {
        $erreurs[] = 'La date d’inscription doit être une date valide.';
    }
    if (!in_array($membre['statut'], ['Actif', 'Inactif'], true)) {
        $erreurs[] = 'Sélectionne un statut valide.';
    }

    return [$membre, $erreurs];
}

function validerActivite(array $donnees): array
{
    $activite = [
        'nom' => trim((string) ($donnees['nom'] ?? '')),
        'description' => trim((string) ($donnees['description'] ?? '')),
        'entraineur' => trim((string) ($donnees['entraineur'] ?? '')),
        'capacite_max' => trim((string) ($donnees['capacite_max'] ?? '')),
        'horaire' => trim((string) ($donnees['horaire'] ?? '')),
    ];
    $erreurs = [];

    if ($activite['nom'] === '' || longueurTexte($activite['nom']) > 120) {
        $erreurs[] = 'Le nom de l’activité est obligatoire (120 caractères maximum).';
    }
    if (longueurTexte($activite['description']) > 5000) {
        $erreurs[] = 'La description ne doit pas dépasser 5000 caractères.';
    }
    if ($activite['entraineur'] === '' || longueurTexte($activite['entraineur']) > 150) {
        $erreurs[] = 'Le nom de l’entraîneur est obligatoire (150 caractères maximum).';
    }
    $capacite = filter_var($activite['capacite_max'], FILTER_VALIDATE_INT);
    if ($capacite === false || $capacite < 1 || $capacite > 4294967295) {
        $erreurs[] = 'La capacité maximale doit être un nombre entier supérieur à zéro.';
    }
    if ($activite['horaire'] === '' || longueurTexte($activite['horaire']) > 120) {
        $erreurs[] = 'L’horaire est obligatoire (120 caractères maximum).';
    }

    return [$activite, $erreurs];
}

function messageErreurs(array $erreurs): void
{
    if ($erreurs === []) {
        return;
    }

    echo '<div class="notice notice-error" role="alert"><ul>';
    foreach ($erreurs as $erreur) {
        echo '<li>' . e($erreur) . '</li>';
    }
    echo '</ul></div>';
}

function demarrerSession(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start([
            'cookie_httponly' => true,
            'cookie_samesite' => 'Lax',
        ]);
    }
}

function estConnecte(): bool
{
    demarrerSession();
    return isset($_SESSION['utilisateur']);
}

function exigerConnexion(): void
{
    if (!estConnecte()) {
        header('Location: login.php');
        exit;
    }
}

function jetonCsrf(): string
{
    demarrerSession();
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function verifierJetonCsrf(): bool
{
    demarrerSession();
    return isset($_POST['csrf']) && hash_equals($_SESSION['csrf'] ?? '', (string) $_POST['csrf']);
}

function rendrePagination(int $page, int $nombrePages, string $url, array $parametres = []): void
{
    if ($nombrePages <= 1) {
        return;
    }

    echo '<nav class="pagination" aria-label="Pagination">';
    for ($i = 1; $i <= $nombrePages; $i++) {
        $parametres['page'] = $i;
        $lien = $url . '?' . http_build_query($parametres);
        $classe = $i === $page ? ' pagination-active' : '';
        echo '<a class="pagination-link' . $classe . '" href="' . e($lien) . '"';
        if ($i === $page) {
            echo ' aria-current="page"';
        }
        echo '>' . $i . '</a>';
    }
    echo '</nav>';
}
