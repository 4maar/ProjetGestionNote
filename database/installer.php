<?php
// Installation ponctuelle avec PHP de XAMPP.
if (PHP_SAPI !== 'cli') exit;
$db = new PDO('mysql:host=127.0.0.1;port=3306;charset=utf8mb4',
    getenv('GESTION_ADMIN_USER') ?: 'root', getenv('GESTION_ADMIN_PASSWORD') ?: '');
$db->exec(file_get_contents(__DIR__ . '/schema.sql'));
$fichier = __DIR__ . '/../config/mysql.json';
if (!file_exists($fichier)) {
    $secret = bin2hex(random_bytes(24));
    $db->exec("CREATE USER 'gestion_inscription'@'127.0.0.1' IDENTIFIED BY '$secret'");
    if (!file_put_contents($fichier, json_encode(['user'=>'gestion_inscription','password'=>$secret]), LOCK_EX)) exit(1);
}
foreach (['inscriptions', 'comptes'] as $table) {
    $db->exec("GRANT SELECT, INSERT ON gestion_inscriptions.$table TO 'gestion_inscription'@'127.0.0.1'");
}
echo "Installation terminée.";
