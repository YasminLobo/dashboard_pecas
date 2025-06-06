<?php
require_once 'db_connection.php';

// Buscar todas as observações
$observacoes = $pdo->query("
    SELECT o.id_obs, p.id_prod, o.observacao, DATE_FORMAT(o.data_hora, '%d/%m/%Y') as data, 
           u.nome as usuario
    FROM tb_observacoes o
    JOIN tb_prod p ON o.id_prod = p.id_prod
    JOIN tb_usuarios u ON o.id_usuario = u.id
    ORDER BY o.data_hora DESC
")->fetchAll(PDO::FETCH_ASSOC);

// Verificar se há mensagem de sucesso
$success = isset($_GET['success']) ? $_GET['success'] : false;
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <?php include 'head.php'; ?>
    <title>Observações Registradas</title>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <?php include 'sidebar.php'; ?>

            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Observações Registradas</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <a href="adicionar_observacao.php" class="btn btn-sm btn-primary">
                            <i class="bi bi-plus-circle"></i> Nova Observação
                        </a>
                    </div>
                </div>

                <?php if ($success): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    Observação cadastrada com sucesso!
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php endif; ?>

                <div class="card">
                    <div class="card-header">
                        Lista de Observações
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Peça</th>
                                        <th>Observação</th>
                                        <th>Data</th>
                                        <th>Usuário</th>
                                        <th>Ações</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($observacoes as $obs): ?>
                                    <tr>
                                        <td><?= $obs['id_obs'] ?></td>
                                        <td>Peça <?= $obs['id_prod'] ?></td>
                                        <td><?= htmlspecialchars($obs['observacao']) ?></td>
                                        <td><?= $obs['data'] ?></td>
                                        <td><?= $obs['usuario'] ?></td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-eye"></i> Detalhes
                                            </button>
                                        </td>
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