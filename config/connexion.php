<?php
function connexion(): PDO
{
    $acces = json_decode(file_get_contents(__DIR__ . '/mysql.json'), true, 4, JSON_THROW_ON_ERROR);
    return new PDO(
        'mysql:host=127.0.0.1;port=3306;dbname=gestion_inscriptions;charset=utf8mb4',
        $acces['user'],
        $acces['password'],
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
}
