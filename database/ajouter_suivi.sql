USE gestion_inscriptions;

ALTER TABLE note
    ADD COLUMN IF NOT EXISTS reference_dossier INT UNSIGNED NOT NULL AUTO_INCREMENT UNIQUE,
    ADD COLUMN IF NOT EXISTS etat ENUM('En attente', 'En cours', 'Traité')
        NOT NULL DEFAULT 'En attente';
