CREATE DATABASE IF NOT EXISTS gestion_inscriptions
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE gestion_inscriptions;

CREATE TABLE IF NOT EXISTS inscriptions (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom_eleve VARCHAR(100) NOT NULL,
    prenom_eleve VARCHAR(100) NOT NULL,
    cni VARCHAR(30) NOT NULL,
    nom_responsable VARCHAR(100) NOT NULL,
    prenom_responsable VARCHAR(100) NOT NULL,
    telephone VARCHAR(30) NOT NULL,
    date_inscription TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS comptes (
    inscription_id INT UNSIGNED PRIMARY KEY,
    identifiant VARCHAR(100) NOT NULL UNIQUE,
    mot_de_passe_hash VARCHAR(255) NOT NULL,
    FOREIGN KEY (inscription_id) REFERENCES inscriptions(id)
) ENGINE=InnoDB;
