<?php
require __DIR__ . '/../vendor/autoload.php';

$config = require __DIR__ . '/../app/config/config.php';

$dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
    $config['db_host'], $config['db_port'], $config['db_name']);

Flight::register('db', PDO::class, [$dsn, $config['db_user'], $config['db_pass']], function (PDO $pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});
Flight::set('flight.views.path', $config['views_path']);

require __DIR__ . '/../app/config/routes.php';

Flight::start();
