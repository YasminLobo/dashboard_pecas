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