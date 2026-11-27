# FITCORE

Application web de gestion d'un club sportif, réalisée avec PHP, MySQL, PDO, HTML et CSS. Le projet est conçu pour être exécuté localement avec XAMPP et administré avec phpMyAdmin.

> **Application complète :** l'authentification, les CRUD, les statistiques du tableau de bord, les inscriptions et la pagination sont en place.

## Prérequis

- XAMPP avec Apache et MySQL/MariaDB.
- PHP avec l'extension `pdo_mysql` activée.
- phpMyAdmin, fourni avec XAMPP.
- Un navigateur web récent.

## Installation locale

1. Place le dossier du projet dans le répertoire web de XAMPP, par exemple `C:\xampp\htdocs\PROJET`.
2. Ouvre le panneau de contrôle XAMPP et démarre **Apache** et **MySQL**.
3. Ouvre phpMyAdmin, sélectionne **Importer**, choisis le fichier `database.sql`, puis lance l'importation. Le script crée la base `sportclub_management` et ses tables.
4. Vérifie les paramètres MySQL dans [`config/connexion.php`](config/connexion.php). La configuration par défaut est `127.0.0.1:3306`, utilisateur `root`, mot de passe vide.
5. Ouvre une fois `http://localhost/PROJET/installer_admin.php` pour créer le premier compte administrateur.
6. Connecte-toi ensuite avec ce compte à `http://localhost/PROJET/login.php`.

Si MySQL utilise un autre port, un autre nom d'utilisateur ou un mot de passe, modifie les constantes correspondantes dans `config/connexion.php`.

## Structure du projet

```text
PROJET/
├── config/
│   └── connexion.php            # Configuration de PDO et connexion MySQL
├── css/
│   └── style.css                # Thème sombre et mise en page responsive
├── images/
│   ├── gym.jpg                  # Visuel de la page de connexion
│   └── sport.jpg                # Fond du tableau de bord et des pages privées
├── includes/
│   ├── footer.php               # Pied de page commun
│   ├── formulaire_activite.php  # Formulaire partagé pour les activités
│   ├── formulaire_membre.php    # Formulaire partagé pour les membres
│   ├── fonctions.php            # Validation et échappement HTML
│   ├── header.php               # En-tête commun
│   └── sidebar.php              # Navigation commune
├── activites.php                # Liste des activités
├── ajouter_activite.php         # Création d'une activité
├── ajouter_membre.php           # Création d'un membre
├── database.sql                 # Création de la base et des tables
├── index.php                    # Tableau de bord (statistiques à connecter)
├── inscriptions.php             # Création, modification et suppression des inscriptions
├── installer_admin.php          # Création du premier compte administrateur
├── login.php                    # Connexion à l'espace FITCORE
├── membres.php                  # Liste et recherche des membres
├── modifier_activite.php        # Modification d'une activité
├── modifier_membre.php          # Modification d'un membre
├── logout.php                   # Déconnexion
├── supprimer_activite.php       # Suppression confirmée d'une activité
└── supprimer_membre.php         # Suppression confirmée d'un membre
```

## Fonctionnalités présentes

- Création, consultation, modification et suppression des membres.
- Recherche des membres par nom, prénom ou adresse courriel.
- Création, consultation, modification et suppression des activités.
- Gestion des inscriptions des membres aux activités.
- Vérification des inscriptions en double et de la capacité maximale d'une activité.
- Validation côté serveur, requêtes préparées avec PDO et échappement des valeurs affichées en HTML.
- Protection des relations par clés étrangères. Une fiche membre ou activité ayant des inscriptions ne peut pas être supprimée avant celles-ci.
- Interface responsive avec navigation commune.

## Modèle de données

- `utilisateurs` : structure prévue pour les comptes d'administration.
- `membres` : informations et statut des membres.
- `activites` : activités, entraîneur, capacité et horaire.
- `inscriptions` : relation entre membres et activités, avec unicité du couple membre/activité.

Les tables utilisent InnoDB et `utf8mb4`. Les suppressions de membres et d'activités sont en `RESTRICT` afin d'éviter l'effacement accidentel des inscriptions associées.

## Vérification de l'installation

- Pour confirmer l'accès au site, ouvre `http://localhost/PROJET/`.
- Si PDO signale une erreur de connexion, vérifie que MySQL est démarré, que la base a été importée et que les paramètres de `config/connexion.php` correspondent à ton installation.
- Les fichiers PHP peuvent être contrôlés depuis une invite de commandes avec `C:\xampp\php\php.exe -l nom_du_fichier.php`.

## Compte d'administration initial

Il n'y a pas de mot de passe administrateur prédéfini. Crée le premier compte depuis `installer_admin.php`; le mot de passe est stocké sous forme de hash. Une fois un compte créé, cette page ne permet plus d'en ajouter un autre.

La configuration `root` sans mot de passe est destinée au développement local XAMPP uniquement. Ne l'utilise pas telle quelle sur un serveur accessible au public.
