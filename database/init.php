<?php
// Crée la base MySQL + la table + les données : php database/init.php
// (MySQL doit être démarré : XAMPP / WAMP)
$config = require __DIR__ . '/../app/config/config.php';

$pdo = new PDO(
    sprintf('mysql:host=%s;port=%d;charset=utf8mb4', $config['db_host'], $config['db_port']),
    $config['db_user'],
    $config['db_pass'],
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);
$pdo->exec(file_get_contents(__DIR__ . '/schema.sql'));
echo "Base MySQL créée : " . $config['db_name'] . "\n";
