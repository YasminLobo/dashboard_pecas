<?php
require_once 'db_connection.php';

// Buscar todas as peças para o select
$pecas = $pdo->query("SELECT id_prod FROM tb_prod ORDER BY id_prod")->fetchAll(PDO::FETCH_ASSOC);

// Buscar todos os usuários
$usuarios = $pdo->query("SELECT id, nome FROM tb_usuarios ORDER BY nome")->fetchAll(PDO::FETCH_ASSOC);

// Processar o formulário
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $stmt = $pdo->prepare("INSERT INTO tb_observacoes (id_prod, id_usuario, observacao) VALUES (?, ?, ?)");
        $stmt->execute([
            $_POST['id_prod'],
            $_POST['id_usuario'],
            $_POST['observacao']
        ]);
        
        header("Location: observacoes.php?success=1");
        exit;
    } catch (PDOException $e) {
        $error = "Erro ao salvar observação: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <?php include 'head.php'; ?>
    <title>Adicionar Nova Observação</title>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <?php include 'sidebar.php'; ?>

            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Adicionar Nova Observação</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <a href="observacoes.php" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-arrow-left"></i> Voltar
                        </a>
                    </div>
                </div>

                <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>

                <div class="card">
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3">
                                <label for="id_prod" class="form-label">Peça</label>
                                <select class="form-select" id="id_prod" name="id_prod" required>
                                    <option value="">Selecione uma peça...</option>
                                    <?php foreach ($pecas as $peca): ?>
                                    <option value="<?= $peca['id_prod'] ?>">Peça <?= $peca['id_prod'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="id_usuario" class="form-label">Usuário</label>
                                <select class="form-select" id="id_usuario" name="id_usuario" required>
                                    <option value="">Selecione um usuário...</option>
                                    <?php foreach ($usuarios as $usuario): ?>
                                    <option value="<?= $usuario['id'] ?>"><?= htmlspecialchars($usuario['nome']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="observacao" class="form-label">Observação</label>
                                <textarea class="form-control" id="observacao" name="observacao" rows="4" required></textarea>
                            </div>
                            
                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-save"></i> Salvar Observação
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <?php include 'scripts.php'; ?>
</body>
</html>