function renderCharts(tamanhos, cores, materiais) {
    // Tamanho Chart (Bar Chart)
    const tamanhoCtx = document.getElementById('tamanhoChart').getContext('2d');
    new Chart(tamanhoCtx, {
        type: 'bar',
        data: {
            labels: tamanhos.map((_, index) => `Item ${index + 1}`),
            datasets: [{
                label: 'Tamanho (cm)',
                data: tamanhos,
                backgroundColor: '#ff6f61',
                borderColor: '#ff8561',
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { color: '#ffffff' },
                    grid: { color: 'rgba(255, 255, 255, 0.1)' }
                },
                x: {
                    ticks: { color: '#ffffff' },
                    grid: { color: 'rgba(255, 255, 255, 0.1)' }
                }
            },
            plugins: {
                legend: {
                    labels: { color: '#ffffff' }
                }
            }
        }
    });

    // Cor Chart (Pie Chart)
    const corCtx = document.getElementById('corChart').getContext('2d');
    new Chart(corCtx, {
        type: 'pie',
        data: {
            labels: cores.map(item => item.cor),
            datasets: [{
                data: cores.map(item => item.porcentagem),
                backgroundColor: ['#ff6f61', '#6b5b95', '#88b04b', '#f7cac9', '#92a8d1', '#ffcc5c']
            }]
        },
        options: {
            plugins: {
                legend: {
                    labels: { color: '#ffffff' }
                }
            }
        }
    });

    // Material Chart (Pie Chart)
    const materialCtx = document.getElementById('materialChart').getContext('2d');
    new Chart(materialCtx, {
        type: 'pie',
        data: {
            labels: materiais.map(item => item.material),
            datasets: [{
                data: materiais.map(item => item.porcentagem),
                backgroundColor: ['#ff6f61', '#6b5b95', '#88b04b', '#f7cac9', '#92a8d1']
            }]
        },
        options: {
            plugins: {
                legend: {
                    labels: { color: '#ffffff' }
                }
            }
        }
    });
}
document.addEventListener('DOMContentLoaded', function() {
    // Menu mobile
    const navMenuBtn = document.querySelector('.nav__menu__btn');
    const navLinks = document.querySelector('.nav__links');
    
    navMenuBtn.addEventListener('click', function() {
        navLinks.classList.toggle('open');
    });
    
    // Modal de login/cadastro
    const modal = document.getElementById('authModal');
    const loginBtn = document.getElementById('loginBtn');
    const registerBtn = document.getElementById('registerBtn');
    const closeBtn = document.querySelector('.close');
    const showRegister = document.getElementById('showRegister');
    const showLogin = document.getElementById('showLogin');
    const loginForm = document.getElementById('loginForm');
    const registerForm = document.getElementById('registerForm');
    
    // Abrir modal de login
    loginBtn.addEventListener('click', function() {
        modal.style.display = 'block';
        loginForm.style.display = 'block';
        registerForm.style.display = 'none';
    });
    
    // Abrir modal de cadastro
    registerBtn.addEventListener('click', function() {
        modal.style.display = 'block';
        loginForm.style.display = 'none';
        registerForm.style.display = 'block';
    });
    
    // Alternar entre login e cadastro
    showRegister.addEventListener('click', function(e) {
        e.preventDefault();
        loginForm.style.display = 'none';
        registerForm.style.display = 'block';
    });
    
    showLogin.addEventListener('click', function(e) {
        e.preventDefault();
        loginForm.style.display = 'block';
        registerForm.style.display = 'none';
    });
    
    // Fechar modal
    closeBtn.addEventListener('click', function() {
        modal.style.display = 'none';
    });
    
    // Fechar modal ao clicar fora
    window.addEventListener('click', function(e) {
        if (e.target === modal) {
            modal.style.display = 'none';
        }
    });
    
    // Formulário de login
    document.getElementById('loginFormElement').addEventListener('submit', function(e) {
        e.preventDefault();
        const email = document.getElementById('loginEmail').value;
        const password = document.getElementById('loginPassword').value;
        
        // Aqui você pode adicionar a lógica de autenticação
        console.log('Login:', email, password);
        alert('Login realizado com sucesso!');
        modal.style.display = 'none';
    });
    
    // Formulário de cadastro
    document.getElementById('registerFormElement').addEventListener('submit', function(e) {
        e.preventDefault();
        const name = document.getElementById('registerName').value;
        const email = document.getElementById('registerEmail').value;
        const password = document.getElementById('registerPassword').value;
        const confirmPassword = document.getElementById('registerConfirmPassword').value;
        
        if (password !== confirmPassword) {
            alert('As senhas não coincidem!');
            return;
        }
        
        // Aqui você pode adicionar a lógica de cadastro
        console.log('Cadastro:', name, email, password);
        alert('Cadastro realizado com sucesso!');
        
        // Mostrar formulário de login após cadastro
        loginForm.style.display = 'block';
        registerForm.style.display = 'none';
    });
});