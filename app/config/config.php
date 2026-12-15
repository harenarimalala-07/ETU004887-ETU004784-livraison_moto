<?php
return [
    'db_dsn' => 'mysql:host=127.0.0.1;port=3306;dbname=livraison_moto;charset=utf8mb4',
    'db_user' => getenv('DB_USER') ?: 'root',
    'db_pass' => getenv('DB_PASS') ?: '',
    'views_path' => __DIR__ . '/../views',
];
