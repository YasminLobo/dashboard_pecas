<?php
session_start();
require_once 'db_connection.php';

// Verificar e criar tabela se não existir
$pdo->exec("CREATE TABLE IF NOT EXISTS tb_config (
    id INT AUTO_INCREMENT PRIMARY KEY,
    notificacoes TINYINT(1) DEFAULT 1,
    itens_por_pagina INT DEFAULT 10,
    email_notificacao VARCHAR(255) DEFAULT ''
)");

// Inserir configuração padrão se não existir
$pdo->exec("INSERT INTO tb_config (id) SELECT 1 WHERE NOT EXISTS (SELECT 1 FROM tb_config)");

// Buscar configurações atuais
$configuracoes = $pdo->query("SELECT * FROM tb_config WHERE id = 1")->fetch(PDO::FETCH_ASSOC);

// Processar envio de e-mail
if (isset($_POST['enviar_email'])) {
    if (empty($configuracoes['email_notificacao'])) {
        $_SESSION['erro'] = "Nenhum e-mail configurado para notificações.";
        header("Location: configuracoes.php");
        exit;
    }

    // Buscar dados das peças
    $pecas = $pdo->query("
        SELECT p.id_prod, c.cor, m.material, t.tamanho, DATE_FORMAT(p.data_hora, '%d/%m/%Y %H:%i') as data_hora
        FROM tb_prod p
        LEFT JOIN tb_cor c ON p.cor = c.id_cor
        LEFT JOIN tb_material m ON p.material = m.id_material
        LEFT JOIN tb_tamanho t ON p.tamanho = t.id_tamanho
        ORDER BY p.data_hora DESC
    ")->fetchAll(PDO::FETCH_ASSOC);
    
    // Configurar PHPMailer
    require 'vendor/autoload.php';
    
    $mail = new PHPMailer\PHPMailer\PHPMailer(true);
    try {
        // Configurações do servidor SMTP
        $mail->isSMTP();
        $mail->Host = getenv('SMTP_HOST');
        $mail->SMTPAuth = true;
        $mail->Username = getenv('SMTP_USER');
        $mail->Password = getenv('SMTP_PASSWORD');
        if ($mail->Password === false || $mail->Password === '') {
            throw new RuntimeException('SMTP não configurado.');
        }
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;
        
        // Remetente e destinatário
        $mail->setFrom($mail->Username, 'Sistema de Peças');
        $mail->addAddress($configuracoes['email_notificacao']);
        
        // Conteúdo do e-mail
        $mail->isHTML(true);
        $mail->Subject = 'Relatório de Peças - ' . date('d/m/Y');
        
        // Construir o corpo do e-mail
        $html = '<h2>Relatório de Peças</h2>';
        $html .= '<table border="1" cellpadding="5">';
        $html .= '<tr><th>ID</th><th>Cor</th><th>Material</th><th>Tamanho</th><th>Data/Hora</th></tr>';
        
        foreach ($pecas as $peca) {
            $html .= '<tr>';
            $html .= '<td>'.$peca['id_prod'].'</td>';
            $html .= '<td>'.($peca['cor'] ?? 'N/A').'</td>';
            $html .= '<td>'.($peca['material'] ?? 'N/A').'</td>';
            $html .= '<td>'.($peca['tamanho'] ?? 'N/A').'</td>';
            $html .= '<td>'.$peca['data_hora'].'</td>';
            $html .= '</tr>';
        }
        
        $html .= '</table>';
        $html .= '<p>Total de peças: '.count($pecas).'</p>';
        
        $mail->Body = $html;
        
        if($mail->send()) {
            $_SESSION['mensagem'] = "Relatório enviado para ".$configuracoes['email_notificacao'];
        } else {
            $_SESSION['erro'] = "Não foi possível enviar o relatório. Verifique a configuração do e-mail.";
        }
    } catch (Exception $e) {
        $_SESSION['erro'] = "Não foi possível enviar o relatório. Verifique a configuração do e-mail.";
    }
    
    header("Location: configuracoes.php");
    exit;
}

// Processar configurações do sistema
if (isset($_POST['salvar_config'])) {
    $notificacoes = isset($_POST['notificacoes']) ? 1 : 0;
    $itens_por_pagina = (int)$_POST['itens_por_pagina'];
    $email_notificacao = filter_var($_POST['email_notificacao'], FILTER_VALIDATE_EMAIL);

    $stmt = $pdo->prepare("UPDATE tb_config SET notificacoes = ?, itens_por_pagina = ?, email_notificacao = ? WHERE id = 1");
    $stmt->execute([$notificacoes, $itens_por_pagina, $email_notificacao]);

    $_SESSION['mensagem'] = "Configurações salvas com sucesso!";
    header("Location: configuracoes.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <?php include 'head.php'; ?>
    <title>Configurações do Sistema</title>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <?php include 'sidebar.php'; ?>

            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Configurações do Sistema</h1>
                </div>

                <?php if (isset($_SESSION['mensagem'])): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <?= $_SESSION['mensagem'] ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php unset($_SESSION['mensagem']); endif; ?>
                
                <?php if (isset($_SESSION['erro'])): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <?= $_SESSION['erro'] ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php unset($_SESSION['erro']); endif; ?>

                <div class="card">
                    <div class="card-header">
                        Preferências do Usuário
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3 form-check">
                                <input type="checkbox" class="form-check-input" id="notificacoes" name="notificacoes" 
                                    <?= ($configuracoes['notificacoes'] ?? 1) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="notificacoes">Receber notificações por e-mail</label>
                            </div>
                            
                            <div class="mb-3">
                                <label for="email_notificacao" class="form-label">E-mail para notificações</label>
                                <input type="email" class="form-control" id="email_notificacao" name="email_notificacao" 
                                       value="<?= htmlspecialchars($configuracoes['email_notificacao'] ?? '') ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="itens_por_pagina" class="form-label">Itens por página</label>
                                <select class="form-select" id="itens_por_pagina" name="itens_por_pagina">
                                    <option value="10" <?= ($configuracoes['itens_por_pagina'] ?? 10) == 10 ? 'selected' : '' ?>>10 itens</option>
                                    <option value="25" <?= ($configuracoes['itens_por_pagina'] ?? 10) == 25 ? 'selected' : '' ?>>25 itens</option>
                                    <option value="50" <?= ($configuracoes['itens_por_pagina'] ?? 10) == 50 ? 'selected' : '' ?>>50 itens</option>
                                    <option value="100" <?= ($configuracoes['itens_por_pagina'] ?? 10) == 100 ? 'selected' : '' ?>>100 itens</option>
                                </select>
                            </div>
                            
                            <div class="d-flex justify-content-between">
                                <button type="submit" name="salvar_config" class="btn btn-primary">
                                    <i class="bi bi-save"></i> Salvar Configurações
                                </button>
                                
                                <button type="submit" name="enviar_email" class="btn btn-success">
                                    <i class="bi bi-envelope"></i> Enviar Relatório por E-mail
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card mt-4">
                    <div class="card-header">
                        Sobre o Sistema
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Dashboard de Peças Industriais</h5>
                        <p class="card-text">Versão 1.0.0</p>
                        <p class="card-text">Desenvolvido por Dashboard&copy; <?= date('Y') ?></p>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <?php include 'scripts.php'; ?>
</body>
</html>