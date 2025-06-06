<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $stmt = $pdo->prepare("INSERT INTO tb_prod (cor, material, tamanho) VALUES (?, ?, ?)");
        $stmt->execute([$_POST['cor'], $_POST['material'], $_POST['tamanho']]);
        header("Location: index.php");
        exit;
    } catch (PDOException $e) {
        $error = "Erro ao cadastrar: " . $e->getMessage();
    }
}

$cores = $pdo->query("SELECT * FROM tb_cor")->fetchAll();
$materiais = $pdo->query("SELECT * FROM tb_material")->fetchAll();
$tamanhos = $pdo->query("SELECT * FROM tb_tamanho")->fetchAll();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adicionar Peça</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        /* Mesmo CSS do index.php */
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>Dashboard</h2>
        <ul>
            <li><a href="index.php"><span>Voltar</span></a></li>
        </ul>
    </div>

    <div class="main-content">
        <h1>Adicionar Nova Peça</h1>
        
        <?php if (isset($error)): ?>
            <div class="card" style="background: rgba(255, 99, 71, 0.2); margin-bottom: 20px;">
                <p><?= $error ?></p>
            </div>
        <?php endif; ?>

        <div class="card">
            <form method="POST">
                <div style="margin-bottom: 15px;">
                    <label style="display: block; margin-bottom: 5px;">Cor</label>
                    <select name="cor" style="width: 100%; padding: 10px; border-radius: 5px; background: rgba(255, 255, 255, 0.2); color: white; border: none;">
                        <?php foreach ($cores as $cor): ?>
                            <option value="<?= $cor['id_cor'] ?>"><?= $cor['cor'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div style="margin-bottom: 15px;">
                    <label style="display: block; margin-bottom: 5px;">Material</label>
                    <select name="material" style="width: 100%; padding: 10px; border-radius: 5px; background: rgba(255, 255, 255, 0.2); color: white; border: none;">
                        <?php foreach ($materiais as $material): ?>
                            <option value="<?= $material['id_material'] ?>"><?= $material['material'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div style="margin-bottom: 15px;">
                    <label style="display: block; margin-bottom: 5px;">Tamanho</label>
                    <select name="tamanho" style="width: 100%; padding: 10px; border-radius: 5px; background: rgba(255, 255, 255, 0.2); color: white; border: none;">
                        <?php foreach ($tamanhos as $tamanho): ?>
                            <option value="<?= $tamanho['id_tamanho'] ?>"><?= $tamanho['tamanho'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <button type="submit" style="padding: 10px 20px; background: #ff6f61; color: white; border: none; border-radius: 5px; cursor: pointer;">Cadastrar</button>
            </form>
        </div>
    </div>
</body>
</html>