<?php
// Cree la base SQLite et charge le jeu de donnees de test : php database/init.php
$file = __DIR__ . '/app.sqlite';
if (file_exists($file)) {
    unlink($file);
}
$pdo = new PDO('sqlite:' . $file);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec('PRAGMA foreign_keys = ON');
$pdo->exec(file_get_contents(__DIR__ . '/schema.sql'));
$pdo->exec(file_get_contents(dirname(__DIR__) . '/insert_data.sql'));
echo "Base creee : database/app.sqlite\n";
