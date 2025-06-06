<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AutoParts - Gestão de Peças Automotivas</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Estilos básicos */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial', sans-serif;
        }
        
        body {
            background-color: #f5f5f5;
            color: #333;
            line-height: 1.6;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        .btn {
            display: inline-block;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            margin: 10px 5px;
            transition: all 0.3s ease;
            cursor: pointer;
            border: none;
        }
        
        .btn__primary {
            background-color: #2c3e50;
            color: white;
        }
        
        .btn__primary:hover {
            background-color: #1a252f;
        }
        
        .btn__secondary {
            background-color: transparent;
            color: #2c3e50;
            border: 2px solid #2c3e50;
        }
        
        .btn__secondary:hover {
            background-color: #2c3e50;
            color: white;
        }
        
        /* Navbar */
        nav {
            background-color: white;
            padding: 20px 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .nav__header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .nav__logo a {
            font-size: 24px;
            font-weight: bold;
            text-decoration: none;
            color: #2c3e50;
        }
        
        .nav__logo span {
            color: #e74c3c;
        }
        
        /* Header */
        header {
            padding: 80px 0;
            text-align: center;
        }
        
        header h1 {
            font-size: 2.5rem;
            margin: 20px 0;
        }
        
        header h1 span {
            color: #e74c3c;
        }
        
        /* Sobre */
        .about {
            padding: 60px 0;
            background-color: white;
        }
        
        .about__content {
            text-align: center;
            max-width: 800px;
            margin: 0 auto;
        }
        
        .about__content h2 {
            margin-bottom: 20px;
            color: #2c3e50;
        }
        
        /* Equipe */
        .team {
            padding: 60px 0;
            background-color: #f9f9f9;
            text-align: center;
        }
        
        .team h2 {
            color: #2c3e50;
            margin-bottom: 40px;
        }
        
        .team__grid {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 30px;
        }
        
        .team__member {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            width: 280px;
        }
        
        .team__member img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 15px;
            border: 5px solid #f1f1f1;
        }
        
        .team__member h3 {
            color: #2c3e50;
            margin-bottom: 5px;
            font-size: 1.2rem;
        }
        
        .team__member p {
            color: #7f8c8d;
            font-size: 1rem;
        }
        
        /* Modal de Login */
        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }
        
        .modal__content {
            background-color: white;
            margin: 10% auto;
            padding: 30px;
            border-radius: 10px;
            width: 400px;
            max-width: 90%;
            position: relative;
        }
        
        .close {
            position: absolute;
            top: 15px;
            right: 20px;
            font-size: 24px;
            cursor: pointer;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        
        /* Footer */
        footer {
            background-color: #2c3e50;
            color: white;
            padding: 30px 0;
            text-align: center;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav>
        <div class="container nav__header">
            <div class="nav__logo">
                <a href="#">Auto<span>Parts</span></a>
            </div>
            <button class="btn btn__secondary" id="loginBtn">Login</button>
        </div>
    </nav>

    <!-- Header -->
    <header>
        <div class="container">
            <h1>Gestão Inteligente para <span>Peças Automotivas</span></h1>
            <p>
                A solução completa para controlar seu estoque, vendas e fornecedores em uma única plataforma.
            </p>
            <div class="header__btns">
                <a href="#about" class="btn btn__primary">Conheça Mais</a>
                <a href="#" class="btn btn__secondary">Demonstração</a>
            </div>
        </div>
    </header>

    <!-- Sobre -->
    <section class="about" id="about">
        <div class="container">
            <div class="about__content">
                <h2>Sobre o Projeto</h2>
                <p>
                    O AutoParts foi desenvolvido por uma pequena equipe apaixonada por tecnologia e automóveis.
                    Nosso objetivo é oferecer a melhor solução de gestão para lojas de peças automotivas.
                </p>
                <a href="#team" class="btn btn__primary">Conheça nossa equipe</a>
            </div>
        </div>
    </section>

    <!-- Equipe (3 pessoas) -->
    <section class="team" id="team">
        <div class="container">
            <h2>Nossa Equipe</h2>
            <div class="team__grid">
                <!-- Integrante 1 -->
                <div class="team__member">
                    <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="João Silva">
                    <h3>João Silva</h3>
                    <p>CEO & Desenvolvedor</p>
                    <p>Responsável pela visão estratégica e desenvolvimento backend</p>
                </div>
                
                <!-- Integrante 2 -->
                <div class="team__member">
                    <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="Maria Santos">
                    <h3>Maria Santos</h3>
                    <p>Desenvolvedora Front-end</p>
                    <p>Cria a interface e experiência do usuário</p>
                </div>
                
                <!-- Integrante 3 -->
                <div class="team__member">
                    <img src="https://randomuser.me/api/portraits/men/75.jpg" alt="Carlos Oliveira">
                    <h3>Carlos Oliveira</h3>
                    <p>Especialista em Negócios</p>
                    <p>Gestão de clientes e estratégia comercial</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Rodapé -->
    <footer>
        <div class="container">
            <p>&copy; 2023 AutoParts - Todos os direitos reservados</p>
        </div>
    </footer>

    <!-- Modal de Login -->
    <div class="modal" id="authModal">
        <div class="modal__content">
            <span class="close">&times;</span>
            <div class="form-container" id="loginForm">
                <h2>Acessar Dashboard</h2>
                <form id="loginFormElement">
                    <div class="form-group">
                        <input type="email" id="loginEmail" placeholder="Email" required>
                    </div>
                    <div class="form-group">
                        <input type="password" id="loginPassword" placeholder="Senha" required>
                    </div>
                    <button type="submit" class="btn btn__primary">Entrar</button>
                </form>
                <p>Não tem uma conta? <a href="#" id="contactLink">Contate-nos</a></p>
            </div>
        </div>
    </div>

    <script>
        // Modal de Login
        const modal = document.getElementById("authModal");
        const btn = document.getElementById("loginBtn");
        const span = document.getElementsByClassName("close")[0];
        
        btn.onclick = function() {
            modal.style.display = "block";
        }
        
        span.onclick = function() {
            modal.style.display = "none";
        }
        
        window.onclick = function(event) {
            if (event.target == modal) {
                modal.style.display = "none";
            }
        }
        
        // Formulário de Login
        document.getElementById("loginFormElement").addEventListener("submit", function(e) {
            e.preventDefault();
            alert("Login enviado! (Esta é uma demonstração)");
            modal.style.display = "none";
        });
    </script>
</body>
</html>