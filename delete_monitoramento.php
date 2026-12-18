<?php
require_once 'db_connection.php';

header('Content-Type: application/json');

try {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $stmt = $pdo->prepare("DELETE FROM tb_prod WHERE id_prod = ?");
    $success = $stmt->execute([$data['id']]);
    
    echo json_encode(['success' => $success]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Não foi possível concluir a operação.']);
}
?>