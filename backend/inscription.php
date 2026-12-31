<?php
require_once __DIR__ . '/../config/connexion.php';

function enregistrerInscription(PDO $db, array $formulaire): string
{
    $champs = [
        'nom_eleve' => 100,
        'prenom_eleve' => 100,
        'cni' => 30,
        'nom_responsable' => 100,
        'prenom_responsable' => 100,
        'telephone' => 30
    ];

    $donnees = [];
    foreach ($champs as $nom => $limite) {
        $valeur = $formulaire[$nom] ?? null;
        if (!is_string($valeur) || trim($valeur) === '' || mb_strlen(trim($valeur)) > $limite) {
            throw new InvalidArgumentException("Champ invalide : $nom");
        }
        $donnees[$nom] = trim($valeur);
    }

    $mdp = $formulaire['mot_de_passe'] ?? null;
    if (!is_string($mdp) || mb_strlen(trim($mdp)) < 6 || strlen($mdp) > 72 || str_contains($mdp, chr(0))) {
        throw new InvalidArgumentException('Choisissez un mot de passe de 6 caractères minimum et de 72 octets maximum.');
    }
    $empreinte = password_hash($mdp, PASSWORD_DEFAULT);
    $identifiant = 'ELV-' . strtoupper(bin2hex(random_bytes(5)));
    $requete = $db->prepare(
        'INSERT INTO inscriptions
         (nom_eleve, prenom_eleve, cni, nom_responsable, prenom_responsable, telephone)
         VALUES
         (:nom_eleve, :prenom_eleve, :cni, :nom_responsable, :prenom_responsable, :telephone)'
    );
    $db->beginTransaction();
    try {
        $requete->execute($donnees);
        $id = $db->lastInsertId();
        $compte = $db->prepare('INSERT INTO comptes (inscription_id, identifiant, mot_de_passe_hash) VALUES (?, ?, ?)');
        $compte->execute([$id, $identifiant, $empreinte]);
        $db->commit();
        return $identifiant;
    } catch (Throwable $e) {
        if ($db->inTransaction()) $db->rollBack();
        throw $e;
    }
}

if (PHP_SAPI === 'cli') return;
require_once __DIR__ . '/../config/session.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    exit('Utilisez le formulaire d’inscription.');
}

try {
    ouvrirSession();
    $identifiant = enregistrerInscription(connexion(), $_POST);
    session_regenerate_id(true);
    $_SESSION = ['confirmation' => $identifiant, 'expiration' => time() + 1200];
    header('Location: ../frontend/connexion.html?etat=inscrit', true, 303);
    exit;
} catch (InvalidArgumentException $e) {
    http_response_code(422);
    echo htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
} catch (PDOException $e) {
    http_response_code(500);
    echo 'Enregistrement impossible. Vérifiez MySQL dans XAMPP.';
}
echo ' <a href="../frontend/inscription.html">Retour au formulaire</a>';
