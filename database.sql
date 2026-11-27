
CREATE DATABASE IF NOT EXISTS sportclub_management
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE sportclub_management;

CREATE TABLE IF NOT EXISTS utilisateurs (
    id_utilisateur INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    login VARCHAR(50) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    date_creation TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS membres (
    id_membre INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    date_naissance DATE NOT NULL,
    sexe ENUM('Femme', 'Homme', 'Autre') NOT NULL,
    telephone VARCHAR(30) DEFAULT NULL,
    email VARCHAR(150) DEFAULT NULL UNIQUE,
    date_inscription DATE NOT NULL DEFAULT (CURRENT_DATE),
    statut ENUM('Actif', 'Inactif') NOT NULL DEFAULT 'Actif',
    INDEX idx_membres_nom_prenom (nom, prenom)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS activites (
    id_activite INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(120) NOT NULL,
    description TEXT DEFAULT NULL,
    entraineur VARCHAR(150) NOT NULL,
    capacite_max INT UNSIGNED NOT NULL,
    horaire VARCHAR(120) NOT NULL,
    CONSTRAINT chk_activites_capacite CHECK (capacite_max > 0)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS inscriptions (
    id_inscription INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_membre INT UNSIGNED NOT NULL,
    id_activite INT UNSIGNED NOT NULL,
    date_inscription TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT uq_inscription_membre_activite UNIQUE (id_membre, id_activite),
    CONSTRAINT fk_inscriptions_membres
        FOREIGN KEY (id_membre) REFERENCES membres (id_membre)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,
    CONSTRAINT fk_inscriptions_activites
        FOREIGN KEY (id_activite) REFERENCES activites (id_activite)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,
    INDEX idx_inscriptions_activite (id_activite)
) ENGINE=InnoDB;
