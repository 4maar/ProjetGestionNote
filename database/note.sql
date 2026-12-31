USE gestion_inscriptions;

CREATE TABLE IF NOT EXISTS note (
    identifiant VARCHAR(100) NOT NULL PRIMARY KEY,
    reference_dossier INT UNSIGNED NOT NULL AUTO_INCREMENT UNIQUE,
    etat ENUM('En attente', 'En cours', 'Traité') NOT NULL DEFAULT 'En attente',
    nom_eleve VARCHAR(100) NOT NULL,
    niveau ENUM('6AP', '3AC') NOT NULL,
    matiere_1 VARCHAR(100) NOT NULL,
    matiere_2 VARCHAR(100) DEFAULT NULL,
    matiere_3 VARCHAR(100) DEFAULT NULL,
    date_modification TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (identifiant) REFERENCES comptes(identifiant),
    CHECK (niveau IN ('6AP', '3AC')),
    CHECK (TRIM(matiere_1) <> ''),
    CHECK (matiere_2 IS NULL OR (TRIM(matiere_2) <> '' AND matiere_2 <> matiere_1)),
    CHECK (matiere_3 IS NULL OR (matiere_2 IS NOT NULL AND TRIM(matiere_3) <> ''
        AND matiere_3 NOT IN (matiere_1, matiere_2)))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

GRANT SELECT, INSERT, UPDATE ON gestion_inscriptions.note
TO 'gestion_inscription'@'127.0.0.1';
