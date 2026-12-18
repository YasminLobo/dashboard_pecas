<?php
// Configurações do banco db_prod
define('DB_HOST', 'localhost');
define('DB_NAME', 'db_prod');
define('DB_USER', 'root');
define('DB_PASS', getenv('DB_PASSWORD'));

if (DB_PASS === false || DB_PASS === '') {
    http_response_code(503);
    exit('Senha do banco não configurada.');
}

try {
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    http_response_code(503);
    exit('Banco de dados indisponível.');
}
?>