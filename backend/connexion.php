<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/connexion.php';

ouvrirSession();
$premiereConnexion = isset($_SESSION['inscription']) && ($_SESSION['expiration'] ?? 0) > time();
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    header('Content-Type: application/json; charset=utf-8');
    $confirmation = ($_SESSION['expiration'] ?? 0) > time() ? ($_SESSION['confirmation'] ?? null) : null;
    echo json_encode(['premiereConnexion' => $premiereConnexion, 'identifiant' => $confirmation, 'jeton' => $_SESSION['jeton']]);
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: GET, POST');
    http_response_code(405);
    exit('Utilisez le formulaire de connexion.');
}

$identifiant = is_string($_POST['identifiant'] ?? null) ? trim($_POST['identifiant']) : '';
$motDePasse = $_POST['mot_de_passe'] ?? null;
try {
    $db = connexion();
    if (isset($_POST['premiere_connexion'])) {
        if (!$premiereConnexion) {
            header('Location: ../frontend/connexion.html?etat=expire', true, 303);
            exit;
        }
        if ($identifiant === '' || mb_strlen($identifiant) > 100 || !is_string($motDePasse)
            || mb_strlen(trim($motDePasse)) < 6 || strlen($motDePasse) > 72 || str_contains($motDePasse, chr(0))) {
            header('Location: ../frontend/connexion.html?etat=invalide', true, 303);
            exit;
        }
        $creation = $db->prepare('INSERT INTO comptes (inscription_id, identifiant, mot_de_passe_hash) VALUES (?, ?, ?)');
        $creation->execute([$_SESSION['inscription'], $identifiant, password_hash($motDePasse, PASSWORD_DEFAULT)]);
        unset($_SESSION['inscription'], $_SESSION['expiration']);
    }
    $requete = $db->prepare(
        'SELECT c.inscription_id, c.mot_de_passe_hash, i.prenom_eleve, i.nom_eleve
         FROM comptes c JOIN inscriptions i ON i.id = c.inscription_id
         WHERE c.identifiant = ?'
    );
    $requete->execute([$identifiant]);
    $compte = $requete->fetch(PDO::FETCH_ASSOC);
} catch (Throwable $e) {
    if ($e instanceof PDOException && ($e->errorInfo[1] ?? null) === 1062) {
        header('Location: ../frontend/connexion.html?etat=utilise', true, 303);
        exit;
    }
    http_response_code(503);
    exit('Connexion au service indisponible. Vérifiez MySQL dans XAMPP.');
}

if (!$compte || !is_string($motDePasse) || strlen($motDePasse) > 72 ||
    str_contains($motDePasse, chr(0)) || !password_verify($motDePasse, $compte['mot_de_passe_hash'])) {
    header('Location: ../frontend/connexion.html?etat=erreur', true, 303);
    exit;
}

session_regenerate_id(true);
$_SESSION = [
    'id' => $compte['inscription_id'],
    'nom' => $compte['prenom_eleve'] . ' ' . $compte['nom_eleve'],
    'activite' => time()
];
header('Location: ../frontend/accueil.php', true, 303);
exit;
