<?php
// Inclua o mesmo código de conexão do arquivo principal
require_once 'db_connection.php'; // Crie este arquivo com o código de conexão

// Buscar todas as cores
$cores = $pdo->query("SELECT * FROM tb_cor ORDER BY cor")->fetchAll(PDO::FETCH_ASSOC);

// Adicionar nova cor
if (isset($_POST['add_cor'])) {
    $cor = $_POST['cor'];
    $stmt = $pdo->prepare("INSERT INTO tb_cor (cor) VALUES (?)");
    $stmt->execute([$cor]);
    header("Location: cores.php");
    exit;
}

// Excluir cor
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM tb_cor WHERE id_cor = ?");
    $stmt->execute([$id]);
    header("Location: cores.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <!-- Mesmo head da página principal -->
    <?php include 'head.php'; ?>
    <title>Gerenciamento de Cores</title>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <?php include 'sidebar.php'; ?>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Gerenciamento de Cores</h1>
                </div>

                <!-- Formulário para adicionar nova cor -->
                <div class="card mb-4">
                    <div class="card-header">
                        Adicionar Nova Cor
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="row">
                                <div class="col-md-8">
                                    <input type="text" class="form-control" name="cor" placeholder="Nome da cor" required>
                                </div>
                                <div class="col-md-4">
                                    <button type="submit" name="add_cor" class="btn btn-primary">Adicionar Cor</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Tabela de cores -->
                <div class="card">
                    <div class="card-header">
                        Lista de Cores Cadastradas
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Cor</th>
                                        <th>Peças</th>
                                      
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($cores as $cor): 
                                        $count = $pdo->query("SELECT COUNT(*) FROM tb_prod WHERE cor = {$cor['id_cor']}")->fetchColumn();
                                    ?>
                                    <tr>
                                        <td><?= $cor['id_cor'] ?></td>
                                        <td><?= htmlspecialchars($cor['cor']) ?></td>
                                        <td><?= $count ?></td>
                                      
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Mesmos scripts da página principal -->
    <?php include 'scripts.php'; ?>
</body>
</html>