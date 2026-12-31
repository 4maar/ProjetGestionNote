<?php
require_once __DIR__ . '/../config/connexion.php';

const EPREUVES = [
    '6AP' => [
        'arabe_islamique' => ['Langue arabe et Éducation islamique', 'Épreuve combinée'],
        'maths' => ['Mathématiques', ''],
        'francais' => ['Langue française', '']
    ],
    '3AC' => [
        'maths' => ['Mathématiques', ''],
        'francais' => ['Français', ''],
        'arabe' => ['Arabe', ''],
        'histoire' => ['Histoire-géographie et éducation à la citoyenneté', ''],
        'physique' => ['Physique-chimie', ''],
        'svt' => ['SVT', '']
    ]
];

function verifierChoix(array $formulaire): array
{
    $niveau = $formulaire['niveau'] ?? '';
    $choix = $formulaire['matieres'] ?? [];
    if (!is_string($niveau) || !isset(EPREUVES[$niveau])) {
        throw new InvalidArgumentException('Sélectionnez un niveau d’études.');
    }
    if (!is_array($choix) || count($choix) < 1 || count($choix) > 3) {
        throw new InvalidArgumentException('Sélectionnez entre une et trois matières.');
    }
    $matieres = [];
    foreach ($choix as $code) {
        if (!is_string($code) || !isset(EPREUVES[$niveau][$code]) || isset($matieres[$code])) {
            throw new InvalidArgumentException('Choisissez des matières distinctes du niveau sélectionné.');
        }
        $matieres[$code] = EPREUVES[$niveau][$code][0];
    }
    return [$niveau, array_values($matieres)];
}

function lireDossier(PDO $db, int $id): ?array
{
    $requete = $db->prepare('SELECT n.niveau, n.matiere_1, n.matiere_2, n.matiere_3
        FROM note n JOIN comptes c ON c.identifiant = n.identifiant
        WHERE c.inscription_id = ?');
    $requete->execute([$id]);
    return $requete->fetch(PDO::FETCH_ASSOC) ?: null;
}

function enregistrerDossier(PDO $db, int $id, array $formulaire): void
{
    $dossier = lireDossier($db, $id);
    if ($dossier) {
        if (isset($formulaire['niveau']) && $formulaire['niveau'] !== $dossier['niveau']) {
            throw new InvalidArgumentException('Le niveau ne peut plus être modifié après le premier dépôt.');
        }
        $formulaire['niveau'] = $dossier['niveau'];
    }
    [$niveau, $matieres] = verifierChoix($formulaire);
    if ($dossier) {
        $requete = $db->prepare('UPDATE note n JOIN comptes c ON c.identifiant = n.identifiant
            SET n.matiere_1 = ?, n.matiere_2 = ?, n.matiere_3 = ?
            WHERE c.inscription_id = ? AND n.niveau = ?');
        $requete->execute([$matieres[0], $matieres[1] ?? null, $matieres[2] ?? null, $id, $niveau]);
        return;
    }
    // Les informations personnelles sont lues en base, jamais dans les champs envoyés.
    $requete = $db->prepare('INSERT INTO note
        (identifiant, nom_eleve, niveau, matiere_1, matiere_2, matiere_3)
        SELECT c.identifiant, i.nom_eleve, ?, ?, ?, ?
        FROM comptes c JOIN inscriptions i ON i.id = c.inscription_id
        WHERE c.inscription_id = ?');
    try {
        $requete->execute([$niveau, $matieres[0], $matieres[1] ?? null, $matieres[2] ?? null, $id]);
    } catch (PDOException $e) {
        if (($e->errorInfo[1] ?? null) === 1062) {
            throw new InvalidArgumentException('Dossier déjà déposé. Actualisez la page avant de modifier les matières.');
        }
        throw $e;
    }
    if ($requete->rowCount() === 0) {
        throw new RuntimeException('Compte indisponible.');
    }
}
