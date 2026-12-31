<?php
require_once __DIR__ . '/../config/connexion.php';

function consulterDossier(PDO $db, int $id): ?array
{
    // Le numéro de dossier n'est jamais utilisé pour autoriser l'accès.
    $requete = $db->prepare(
        'SELECT n.*, i.prenom_eleve, i.nom_eleve AS nom_inscrit,
                i.nom_responsable, i.prenom_responsable
         FROM comptes c
         JOIN inscriptions i ON i.id = c.inscription_id
         JOIN note n ON n.identifiant = c.identifiant
         WHERE c.inscription_id = ?'
    );
    $requete->execute([$id]);
    $ligne = $requete->fetch(PDO::FETCH_ASSOC);
    if (!$ligne) return null;
    if (!isset($ligne['reference_dossier'], $ligne['etat'])) {
        throw new LogicException('Le suivi doit être configuré avec le fichier database/ajouter_suivi.sql.');
    }
    return [
        'reference' => sprintf('DOS-%06d', $ligne['reference_dossier']),
        'etat' => $ligne['etat'],
        'nom' => $ligne['nom_inscrit'],
        'prenom' => $ligne['prenom_eleve'],
        'nom_responsable' => $ligne['nom_responsable'],
        'prenom_responsable' => $ligne['prenom_responsable'],
        'niveau' => ['6AP' => '6ᵉ AP', '3AC' => '3ᵉ AC'][$ligne['niveau']],
        'matieres' => array_values(array_filter([
            $ligne['matiere_1'], $ligne['matiere_2'], $ligne['matiere_3']
        ]))
    ];
}
