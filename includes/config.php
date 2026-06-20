<?php


$db_host = 'localhost';
$db_name = 'stellarune';
$db_user = 'root';
$db_pass = '';   

try {
    
    $dsn = "mysql:host={$db_host};dbname={$db_name};charset=utf8mb4";

    $pdo = new PDO($dsn, $db_user, $db_pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, 
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       
    ]);

} catch (PDOException $e) {
    
    die('Erro ao conectar com o banco de dados: ' . $e->getMessage());
}