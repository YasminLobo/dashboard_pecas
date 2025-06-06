<?php
require_once 'db_connection.php';

// Buscar todos os materiais
$materiais = $pdo->query("SELECT * FROM tb_material ORDER BY material")->fetchAll(PDO::FETCH_ASSOC);

// Adicionar novo material
if (isset($_POST['add_material'])) {
    $material = $_POST['material'];
    $stmt = $pdo->prepare("INSERT INTO tb_material (material) VALUES (?)");
    $stmt->execute([$material]);
    header("Location: materiais.php");
    exit;
}

// Excluir material
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM tb_material WHERE id_material = ?");
    $stmt->execute([$id]);
    header("Location: materiais.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <?php include 'head.php'; ?>
    <title>Gerenciamento de Materiais</title>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <?php include 'sidebar.php'; ?>

            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Gerenciamento de Materiais</h1>
                </div>

                <div class="card mb-4">
                    <div class="card-header">
                        Adicionar Novo Material
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="row">
                                <div class="col-md-8">
                                    <input type="text" class="form-control" name="material" placeholder="Nome do material" required>
                                </div>
                                <div class="col-md-4">
                                    <button type="submit" name="add_material" class="btn btn-primary">Adicionar Material</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        Lista de Materiais Cadastrados
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Material</th>
                                        <th>Peças</th>
                                      
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($materiais as $material): 
                                        $count = $pdo->query("SELECT COUNT(*) FROM tb_prod WHERE material = {$material['id_material']}")->fetchColumn();
                                    ?>
                                    <tr>
                                        <td><?= $material['id_material'] ?></td>
                                        <td><?= htmlspecialchars($material['material']) ?></td>
                                        <td><?= $count ?></td>
                                       
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <?php include 'scripts.php'; ?>
</body>
</html>
<link rel="stylesheet" href="styles.css">