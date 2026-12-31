<?php
require_once __DIR__ . '/../config/connexion.php';

function chargerProfil(): array
{
    // L'identité vient exclusivement de la session authentifiée.
    $requete = connexion()->prepare(
        'SELECT c.identifiant, i.nom_eleve, i.prenom_eleve, i.cni,
                i.nom_responsable, i.prenom_responsable, i.telephone, i.date_inscription,
                n.reference_dossier, n.etat
         FROM inscriptions i JOIN comptes c ON c.inscription_id = i.id
         LEFT JOIN note n ON n.identifiant = c.identifiant
         WHERE i.id = ?'
    );
    $requete->execute([$_SESSION['id']]);
    $profil = $requete->fetch(PDO::FETCH_ASSOC);
    if (!$profil) {
        fermerSession();
        header('Location: connexion.html');
        exit;
    }
    return $profil;
}
