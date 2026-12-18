<?php
require_once 'db_connection.php';

header('Content-Type: application/json');

try {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $stmt = $pdo->prepare("UPDATE tb_prod SET cor = ?, material = ?, tamanho = ? WHERE id_prod = ?");
    $success = $stmt->execute([
        $data['cor'] ?: null,
        $data['material'] ?: null,
        $data['tamanho'] ?: null,
        $data['id_prod']
    ]);
    
    echo json_encode(['success' => $success]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Não foi possível concluir a operação.']);
}
?>