<?php
$host = 'localhost';
$dbname = 'dashboard_pecas';
$username = 'root'; // Altere para seu usuário do MySQL
$password = ''; // Altere para sua senha do MySQL

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Erro de conexão: " . $e->getMessage();
}
?>