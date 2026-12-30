<?php
$host = getenv("DB_HOST");
$user = getenv("DB_USER");
$dbname = getenv("DB_NAME");
$password = getenv("DB_PASSWORD");
$dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";
try{
    $pdo = new PDO($dsn, $user, $password, [ 
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ]);
} catch (PDOException $e) {
    throw $e;
}