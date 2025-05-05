<?php
// Configuração de conexão com o banco de dados
$host = 'localhost';
$dbname = 'dashboard_pecas';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro de conexão: " . $e->getMessage());
}

// Processar formulário se enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cor_id = $_POST['cor_id'];
    $material_id = $_POST['material_id'];
    $tamanho_id = $_POST['tamanho_id'];
    
    try {
        $stmt = $pdo->prepare("INSERT INTO pecas (cor_id, material_id, tamanho_id) VALUES (?, ?, ?)");
        $stmt->execute([$cor_id, $material_id, $tamanho_id]);
        
        header("Location: index.php");
        exit;
    } catch (PDOException $e) {
        $error = "Erro ao adicionar peça: " . $e->getMessage();
    }
}

// Obter opções para os selects
$cores = $pdo->query("SELECT * FROM cores")->fetchAll(PDO::FETCH_ASSOC);
$materiais = $pdo->query("SELECT * FROM materiais")->fetchAll(PDO::FETCH_ASSOC);
$tamanhos = $pdo->query("SELECT * FROM tamanhos")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adicionar Peça</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-6 offset-md-3">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h3>Adicionar Nova Peça</h3>
                    </div>
                    <div class="card-body">
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger"><?= $error ?></div>
                        <?php endif; ?>
                        
                        <form method="POST">
                            <div class="mb-3">
                                <label for="cor_id" class="form-label">Cor</label>
                                <select class="form-select" id="cor_id" name="cor_id" required>
                                    <?php foreach ($cores as $cor): ?>
                                        <option value="<?= $cor['id'] ?>"><?= $cor['nome'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="material_id" class="form-label">Material</label>
                                <select class="form-select" id="material_id" name="material_id" required>
                                    <?php foreach ($materiais as $material): ?>
                                        <option value="<?= $material['id'] ?>"><?= $material['nome'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="tamanho_id" class="form-label">Tamanho</label>
                                <select class="form-select" id="tamanho_id" name="tamanho_id" required>
                                    <?php foreach ($tamanhos as $tamanho): ?>
                                        <option value="<?= $tamanho['id'] ?>"><?= $tamanho['nome'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <button type="submit" class="btn btn-primary">Adicionar Peça</button>
                            <a href="index.php" class="btn btn-secondary">Cancelar</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>