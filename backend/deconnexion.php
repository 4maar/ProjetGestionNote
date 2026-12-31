<?php
require_once __DIR__ . '/../config/session.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    exit;
}
ouvrirSession();
fermerSession();
header('Location: ../frontend/connexion.html', true, 303);
exit;
