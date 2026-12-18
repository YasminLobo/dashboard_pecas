<?php
// db_connection.php
$host = '127.0.0.1';
$dbname = 'db_prod';
$username = 'root';
$password = getenv('DB_PASSWORD');

if ($password === false || $password === '') {
    http_response_code(503);
    exit('Senha do banco não configurada.');
}

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    http_response_code(503);
    exit('Banco de dados indisponível.');
}
?>