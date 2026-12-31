<?php
ini_set('display_errors', '0');
header('Cache-Control: no-store');
header('Content-Type: text/html; charset=utf-8');
$https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
$port = (int) $_SERVER['SERVER_PORT'];
$host = strtolower($_SERVER['HTTP_HOST'] ?? '');
if (!in_array($_SERVER['REMOTE_ADDR'], ['127.0.0.1','::1','::ffff:127.0.0.1'], true) ||
    !preg_match('/^(localhost|127\.0\.0\.1|\[::1\])(?::([0-9]+))?$/D', $host, $adresse) ||
    (isset($adresse[2]) && (int) $adresse[2] !== $port)) {
    http_response_code(403);
    exit('Ouvrez le site sur ce poste via <a href="http://localhost/gestion/">localhost/gestion</a>.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $attendue = ($https ? 'https://' : 'http://') . $adresse[1];
    if ($port !== ($https ? 443 : 80)) $attendue .= ':' . $port;
    $origine = strtolower($_SERVER['HTTP_ORIGIN'] ?? '');
    $autorise = $origine === $attendue;
    // Certains navigateurs masquent Origin lors de l'envoi d'un formulaire.
    if ($origine === '' || $origine === 'null') {
        $autorise = ($_SERVER['HTTP_SEC_FETCH_SITE'] ?? '') === 'same-origin'
            || str_starts_with(strtolower($_SERVER['HTTP_REFERER'] ?? ''), $attendue . '/');
        if (!$autorise && is_string($_POST['jeton'] ?? null)) {
            ouvrirSession();
            $autorise = isset($_SESSION['jeton']) && hash_equals($_SESSION['jeton'], $_POST['jeton']);
        }
    }
    if (!$autorise) {
        http_response_code(403);
        exit('Envoi du formulaire non vérifié. Actualisez la page sur <a href="../">le site local</a> et réessayez.');
    }
}

function ouvrirSession(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) return;
    $dossier = __DIR__ . '/sessions';
    if (!is_dir($dossier) && !mkdir($dossier, 0700) && !is_dir($dossier)) {
        http_response_code(500);
        exit('Session indisponible.');
    }
    session_save_path($dossier);
    ini_set('session.use_strict_mode', '1');
    session_name('GestionEleve');
    session_set_cookie_params(['path'=>'/gestion/', 'httponly'=>true, 'samesite'=>'Strict']);
    session_start();
    $_SESSION['jeton'] ??= bin2hex(random_bytes(32));
}

function fermerSession(): void
{
    $_SESSION = [];
    setcookie(session_name(), '', ['expires'=>1, 'path'=>'/gestion/', 'httponly'=>true, 'samesite'=>'Strict']);
    session_destroy();
}

function exigerConnexion(): void
{
    ouvrirSession();
    if (!isset($_SESSION['id']) || time() - $_SESSION['activite'] >= 1200) {
        fermerSession();
        header('Location: connexion.html');
        exit;
    }
    $_SESSION['activite'] = time();
}
