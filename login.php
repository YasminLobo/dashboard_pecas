<?php
// Conexão com o banco de dados
$host = getenv('LOGIN_DB_HOST');
$dbname = getenv('LOGIN_DB_NAME');
$username = getenv('LOGIN_DB_USER');
$password = getenv('LOGIN_DB_PASSWORD');

if (!$host || !$dbname || !$username || $password === false || $password === '') {
    http_response_code(503);
    exit('Banco de login não configurado.');
}

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ATTR_ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    http_response_code(503);
    exit('Banco de login indisponível.');
}

// Processar formulários
$login_error = $register_error = $register_success = '';
$active_tab = 'login';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['login'])) {
        // Processar login
        $email = $_POST['email'];
        $senha = $_POST['password'];
        
        $stmt = $pdo->prepare("SELECT * FROM tb_usuarios WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($senha, $user['senha'])) {
            session_start();
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['nome'];
            header('Location: dashboard.php');
            exit;
        } else {
            $login_error = 'E-mail ou senha incorretos';
            $active_tab = 'login';
        }
    } elseif (isset($_POST['register'])) {
        // Processar cadastro
        $nome = $_POST['name'];
        $email = $_POST['email'];
        $senha = $_POST['password'];
        $confirm_senha = $_POST['confirm'];
        
        // Validações
        if ($senha !== $confirm_senha) {
            $register_error = 'As senhas não coincidem';
            $active_tab = 'register';
        } elseif (strlen($senha) < 6) {
            $register_error = 'A senha deve ter no mínimo 6 caracteres';
            $active_tab = 'register';
        } else {
            // Verificar se email já existe
            $stmt = $pdo->prepare("SELECT id FROM tb_usuarios WHERE email = ?");
            $stmt->execute([$email]);
            
            if ($stmt->rowCount() > 0) {
                $register_error = 'Este e-mail já está cadastrado';
                $active_tab = 'register';
            } else {
                // Criar hash da senha
                $senha_hash = password_hash($senha, PASSWORD_DEFAULT);
                
                // Inserir novo usuário
                $stmt = $pdo->prepare("INSERT INTO tb_usuarios (nome, email, senha) VALUES (?, ?, ?)");
                $stmt->execute([$nome, $email, $senha_hash]);
                
                $register_success = 'Cadastro realizado com sucesso! Faça login para continuar.';
                $active_tab = 'login';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AutoParts - Acesso</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial', sans-serif;
        }
        
        body {
            background-color: #f5f7fa;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        
        .auth-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            width: 450px;
            max-width: 90%;
            overflow: hidden;
        }
        
        .logo {
            text-align: center;
            padding: 30px 0;
            background-color: #2c3e50;
            color: white;
        }
        
        .logo h1 {
            font-size: 28px;
        }
        
        .logo span {
            color: #e74c3c;
        }
        
        .tabs {
            display: flex;
            border-bottom: 1px solid #ddd;
        }
        
        .tab {
            flex: 1;
            text-align: center;
            padding: 15px;
            cursor: pointer;
            font-weight: bold;
            color: #7f8c8d;
            transition: all 0.3s;
        }
        
        .tab.active {
            color: #2c3e50;
            border-bottom: 3px solid #e74c3c;
        }
        
        .form-container {
            padding: 30px;
        }
        
        .form-content {
            display: none;
        }
        
        .form-content.active {
            display: block;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #2c3e50;
            font-weight: bold;
        }
        
        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }
        
        button[type="submit"] {
            width: 100%;
            padding: 12px;
            background-color: #e74c3c;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s;
            margin-top: 10px;
        }
        
        button[type="submit"]:hover {
            background-color: #c0392b;
        }
        
        .message {
            margin-top: 15px;
            padding: 10px;
            border-radius: 5px;
            text-align: center;
        }
        
        .error {
            background-color: #fdecea;
            color: #e74c3c;
        }
        
        .success {
            background-color: #e8f5e9;
            color: #2e7d32;
        }
        
        .forgot-password {
            display: block;
            margin-top: 15px;
            color: #7f8c8d;
            text-decoration: none;
            text-align: center;
            font-size: 14px;
        }
        
        .forgot-password:hover {
            color: #e74c3c;
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="logo">
            <h1>Auto<span>Parts</span></h1>
            <p>Gestão de Peças Automotivas</p>
        </div>
        
        <div class="tabs">
            <div class="tab <?= $active_tab === 'login' ? 'active' : '' ?>" onclick="switchTab('login')">Login</div>
            <div class="tab <?= $active_tab === 'register' ? 'active' : '' ?>" onclick="switchTab('register')">Cadastro</div>
        </div>
        
        <div class="form-container">
            <!-- Formulário de Login -->
            <div class="form-content <?= $active_tab === 'login' ? 'active' : '' ?>" id="login-form">
                <form method="POST" action="">
                    <input type="hidden" name="login" value="1">
                    
                    <div class="form-group">
                        <label for="login-email">E-mail</label>
                        <input type="email" id="login-email" name="email" required placeholder="seu@email.com" 
                               value="<?= isset($_POST['email']) && isset($_POST['login']) ? htmlspecialchars($_POST['email']) : '' ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="login-password">Senha</label>
                        <input type="password" id="login-password" name="password" required placeholder="Sua senha">
                    </div>
                    
                    <button type="submit">Entrar</button>
                    
                    <a href="#" class="forgot-password">Esqueci minha senha</a>
                    
                    <?php if ($login_error): ?>
                        <div class="message error"><?= $login_error ?></div>
                    <?php endif; ?>
                    
                    <?php if ($register_success): ?>
                        <div class="message success"><?= $register_success ?></div>
                    <?php endif; ?>
                </form>
            </div>
            
            <!-- Formulário de Cadastro -->
            <div class="form-content <?= $active_tab === 'register' ? 'active' : '' ?>" id="register-form">
                <form method="POST" action="">
                    <input type="hidden" name="register" value="1">
                    
                    <div class="form-group">
                        <label for="register-name">Nome Completo</label>
                        <input type="text" id="register-name" name="name" required placeholder="Seu nome completo"
                               value="<?= isset($_POST['name']) && isset($_POST['register']) ? htmlspecialchars($_POST['name']) : '' ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="register-email">E-mail</label>
                        <input type="email" id="register-email" name="email" required placeholder="seu@email.com"
                               value="<?= isset($_POST['email']) && isset($_POST['register']) ? htmlspecialchars($_POST['email']) : '' ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="register-password">Senha</label>
                        <input type="password" id="register-password" name="password" required placeholder="Mínimo 6 caracteres">
                    </div>
                    
                    <div class="form-group">
                        <label for="register-confirm">Confirmar Senha</label>
                        <input type="password" id="register-confirm" name="confirm" required placeholder="Digite a senha novamente">
                    </div>
                    
                    <button type="submit">Cadastrar</button>
                    
                    <?php if ($register_error): ?>
                        <div class="message error"><?= $register_error ?></div>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>

    <script>
        function switchTab(tabName) {
            // Atualiza a aba ativa
            document.querySelectorAll('.tab').forEach(tab => {
                tab.classList.toggle('active', tab.textContent.toLowerCase().includes(tabName));
            });
            
            // Atualiza o formulário visível
            document.querySelectorAll('.form-content').forEach(form => {
                form.classList.toggle('active', form.id.includes(tabName));
            });
        }
    </script>
</body>
</html>