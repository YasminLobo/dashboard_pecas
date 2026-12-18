<?php
// Database connection
$host = '127.0.0.1';
$dbname = 'db_prod';
$username = 'root'; // Adjust as needed
$password = getenv('DB_PASSWORD');

if ($password === false || $password === '') {
    http_response_code(503);
    exit('Senha do banco não configurada.');
}

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    http_response_code(503);
    exit('Banco de dados indisponível.');
}

// Handle date filter
$date_filter = "";
if (isset($_GET['start_date']) && !empty($_GET['start_date'])) {
    $start_date = $_GET['start_date'];
    $date_filter .= " AND data_hora >= '$start_date'"; // Removido o alias p.
}
if (isset($_GET['end_date']) && !empty($_GET['end_date'])) {
    $end_date = $_GET['end_date'];
    $date_filter .= " AND data_hora <= '$end_date 23:59:59'"; // Removido o alias p.
}

// Handle export to Excel
if (isset($_POST['export'])) {
    $filename = "produtos_export_" . date('Ymd') . ".xls";
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=\"$filename\"");

    // Query to fetch product data with joins
    $export_query = $pdo->query("
        SELECT p.id_prod, c.cor, m.material, t.tamanho, DATE_FORMAT(p.data_hora, '%d/%m/%Y %H:%i:%s') as data_hora
        FROM tb_prod p
        LEFT JOIN tb_cor c ON p.cor = c.id_cor
        LEFT JOIN tb_material m ON p.material = m.id_material
        LEFT JOIN tb_tamanho t ON p.tamanho = t.id_tamanho
        WHERE 1=1 $date_filter
        ORDER BY p.id_prod
    ");
    $export_data = $export_query->fetchAll(PDO::FETCH_ASSOC);

    // Output column headers
    if (!empty($export_data)) {
        echo implode("\t", array_keys($export_data[0])) . "\n";
        // Output data rows
        foreach ($export_data as $row) {
            echo implode("\t", array_values($row)) . "\n";
        }
    }
    exit;
}

// Fetch data for charts and tables with date filter
// Colors data
$cores_query = $pdo->query("SELECT c.cor, COUNT(p.id_prod) as count FROM tb_cor c LEFT JOIN tb_prod p ON c.id_cor = p.cor WHERE 1=1 $date_filter GROUP BY c.id_cor, c.cor");
$cores_data = $cores_query->fetchAll(PDO::FETCH_ASSOC);
$cores_labels = array_column($cores_data, 'cor');
$cores_counts = array_column($cores_data, 'count');

// Materials data
$materiais_query = $pdo->query("SELECT m.material, COUNT(p.id_prod) as count FROM tb_material m LEFT JOIN tb_prod p ON m.id_material = p.material WHERE 1=1 $date_filter GROUP BY m.id_material, m.material");
$materiais_data = $materiais_query->fetchAll(PDO::FETCH_ASSOC);
$materiais_labels = array_column($materiais_data, 'material');
$materiais_counts = array_column($materiais_data, 'count');

// Sizes data
$tamanhos_query = $pdo->query("SELECT t.tamanho, COUNT(p.id_prod) as count FROM tb_tamanho t LEFT JOIN tb_prod p ON t.id_tamanho = p.tamanho WHERE 1=1 $date_filter GROUP BY t.id_tamanho, t.tamanho");
$tamanhos_data = $tamanhos_query->fetchAll(PDO::FETCH_ASSOC);
$tamanhos_labels = array_column($tamanhos_data, 'tamanho');
$tamanhos_counts = array_column($tamanhos_data, 'count');

// Monitoring data (by date) - CORRIGIDO: removido o alias p. da consulta
$monitoramento_query = $pdo->query("SELECT DATE_FORMAT(data_hora, '%d/%m') as data, COUNT(*) as count FROM tb_prod WHERE 1=1 $date_filter GROUP BY DATE(data_hora) ORDER BY data_hora");
$monitoramento_data = $monitoramento_query->fetchAll(PDO::FETCH_ASSOC);
$monitoramento_labels = array_column($monitoramento_data, 'data');
$monitoramento_counts = array_column($monitoramento_data, 'count');

// Daily distribution data for the new chart - CORRIGIDO: removido o alias p. da consulta
$daily_distribution_query = $pdo->query("
    SELECT 
        DATE_FORMAT(data_hora, '%d/%m/%Y') as data_completa,
        DATE_FORMAT(data_hora, '%d/%m') as data,
        COUNT(*) as count 
    FROM tb_prod 
    WHERE 1=1 $date_filter 
    GROUP BY DATE(data_hora) 
    ORDER BY data_hora
");
$daily_distribution_data = $daily_distribution_query->fetchAll(PDO::FETCH_ASSOC);
$daily_distribution_labels = array_column($daily_distribution_data, 'data');
$daily_distribution_counts = array_column($daily_distribution_data, 'count');

// Products table
$produtos_query = $pdo->query("SELECT id_prod, CONCAT('Peça ', id_prod) as nome FROM tb_prod WHERE 1=1 $date_filter LIMIT 5");
$produtos_data = $produtos_query->fetchAll(PDO::FETCH_ASSOC);

// Last monitorings
$ultimos_monitoramentos_query = $pdo->query("SELECT id_prod, CONCAT('Peça ', id_prod) as peca, DATE_FORMAT(data_hora, '%d/%m/%Y') as data FROM tb_prod WHERE 1=1 $date_filter ORDER BY data_hora DESC LIMIT 5");
$ultimos_monitoramentos_data = $ultimos_monitoramentos_query->fetchAll(PDO::FETCH_ASSOC);

// Stats with date filter
$total_pecas = $pdo->query("SELECT COUNT(*) as count FROM tb_prod WHERE 1=1 $date_filter")->fetchColumn();
$total_cores = $pdo->query("SELECT COUNT(DISTINCT cor) as count FROM tb_prod WHERE cor IS NOT NULL $date_filter")->fetchColumn();
$total_materiais = $pdo->query("SELECT COUNT(DISTINCT material) as count FROM tb_prod WHERE material IS NOT NULL $date_filter")->fetchColumn();
$total_monitoramentos = $total_pecas; // Assuming each product is one monitoring
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard de Peças Industriais</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #34495e;
            --accent-color: #3498db;
            --light-color: #ecf0f1;
            --success-color: #2ecc71;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f7fa;
        }
        
        .sidebar {
            background-color: var(--primary-color);
            color: white;
            height: 100vh;
            position: fixed;
            padding-top: 20px;
        }
        
        .sidebar .nav-link {
            color: var(--light-color);
            margin-bottom: 5px;
            border-radius: 5px;
        }
        
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background-color: var(--accent-color);
        }
        
        .sidebar .nav-link i {
            margin-right: 10px;
        }
        
        .main-content {
            margin-left: 250px;
            padding: 20px;
        }
        
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s;
            margin-bottom: 20px;
        }
        
        .card:hover {
            transform: translateY(-5px);
        }
        
        .card-header {
            background-color: var(--primary-color);
            color: white;
            border-radius: 10px 10px 0 0 !important;
        }
        
        .stat-card {
            text-align: center;
            padding: 20px;
        }
        
        .stat-card .value {
            font-size: 2.5rem;
            font-weight: bold;
            color: var(--primary-color);
        }
        
        .stat-card .label {
            font-size: 1rem;
            color: var(--secondary-color);
        }
        
        .table-responsive {
            border-radius: 10px;
            overflow: hidden;
        }
        
        .table {
            margin-bottom: 0;
        }
        
        .table thead {
            background-color: var(--primary-color);
            color: white;
        }
        
        .chart-container {
            position: relative;
            height: 300px;
            margin-bottom: 20px;
        }
        
        .date-filter {
            background-color: white;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        
        .date-filter label {
            font-weight: 500;
            margin-right: 10px;
        }
        
        .date-filter .btn {
            margin-left: 10px;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 d-md-block sidebar collapse">
                <div class="text-center mb-4">
                    <h4><i class="bi bi-speedometer2"></i> Dashboard Peças</h4>
                </div>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link active" href="#">
                            <i class="bi bi-house-door"></i> Visão Geral
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="cores.php">
                            <i class="bi bi-palette"></i> Cores
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="materiais.php">
                            <i class="bi bi-box-seam"></i> Materiais
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="monitoramento.php">
                            <i class="bi bi-calendar-check"></i> Monitoramento
                        </a>
                    </li>
                
                </ul>
            </div>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Visão Geral das Peças</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="btn-group me-2">
                            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                                <button type="submit" name="export" value="Export to Excel" class="btn btn-sm btn-outline-secondary">Exportar</button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Date Filter -->
                <div class="date-filter">
                    <form method="GET" action="" class="row g-3 align-items-center">
                        <div class="col-md-4">
                            <label for="start_date">Data Inicial:</label>
                            <input type="date" class="form-control" id="start_date" name="start_date" 
                                   value="<?php echo isset($_GET['start_date']) ? htmlspecialchars($_GET['start_date']) : ''; ?>">
                        </div>
                        <div class="col-md-4">
                            <label for="end_date">Data Final:</label>
                            <input type="date" class="form-control" id="end_date" name="end_date" 
                                   value="<?php echo isset($_GET['end_date']) ? htmlspecialchars($_GET['end_date']) : ''; ?>">
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-primary">Filtrar</button>
                            <button type="button" class="btn btn-secondary" onclick="resetDates()">Limpar</button>
                        </div>
                    </form>
                </div>

                <!-- Stats Cards -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card stat-card">
                            <div class="card-body">
                                <div class="value"><?php echo $total_pecas; ?></div>
                                <div class="label">Peças Cadastradas</div>
                                <i class="bi bi-box-seam" style="font-size: 2rem; color: var(--accent-color);"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card stat-card">
                            <div class="card-body">
                                <div class="value"><?php echo $total_cores; ?></div>
                                <div class="label">Cores Diferentes</div>
                                <i class="bi bi-palette" style="font-size: 2rem; color: var(--accent-color);"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card stat-card">
                            <div class="card-body">
                                <div class="value"><?php echo $total_materiais; ?></div>
                                <div class="label">Materiais Diferentes</div>
                                <i class="bi bi-gear" style="font-size: 2rem; color: var(--accent-color);"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card stat-card">
                            <div class="card-body">
                                <div class="value"><?php echo $total_monitoramentos; ?></div>
                                <div class="label">Monitoramentos</div>
                                <i class="bi bi-calendar-check" style="font-size: 2rem; color: var(--accent-color);"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Charts Row 1 -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                Distribuição de Cores
                            </div>
                            <div class="card-body">
                                <div class="chart-container">
                                    <canvas id="coresChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                Distribuição de Materiais
                            </div>
                            <div class="card-body">
                                <div class="chart-container">
                                    <canvas id="materiaisChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Charts Row 2 -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                Tamanhos Observados
                            </div>
                            <div class="card-body">
                                <div class="chart-container">
                                    <canvas id="tamanhosChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                Monitoramento por Data
                            </div>
                            <div class="card-body">
                                <div class="chart-container">
                                    <canvas id="monitoramentoChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- New Chart Row - Daily Distribution -->
                <div class="row mb-4">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                Distribuição Diária de Peças
                            </div>
                            <div class="card-body">
                                <div class="chart-container">
                                    <canvas id="dailyDistributionChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tables Row -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                Lista de Peças
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Nome</th>
                                                <th>Ações</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($produtos_data as $produto): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($produto['id_prod']); ?></td>
                                                <td><?php echo htmlspecialchars($produto['nome']); ?></td>
                                                <td>
                                                    <button class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></button>
                                                    <button class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></button>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                Últimos Monitoramentos
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Peça</th>
                                                <th>Data</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($ultimos_monitoramentos_data as $monitoramento): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($monitoramento['id_prod']); ?></td>
                                                <td><?php echo htmlspecialchars($monitoramento['peca']); ?></td>
                                                <td><?php echo htmlspecialchars($monitoramento['data']); ?></td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Function to reset date filters
        function resetDates() {
            document.getElementById('start_date').value = '';
            document.getElementById('end_date').value = '';
            window.location.href = window.location.pathname;
        }

        // Cores Chart
        const coresCtx = document.getElementById('coresChart').getContext('2d');
        const coresChart = new Chart(coresCtx, {
            type: 'doughnut',
            data: {
                labels: <?php echo json_encode($cores_labels); ?>,
                datasets: [{
                    data: <?php echo json_encode($cores_counts); ?>,
                    backgroundColor: [
                        '#00FF00', // Verde
                        '#FFFF00', // Amarelo
                        '#FF0000', // Vermelho
                        '#0000FF'  // Azul
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'right',
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return `${context.label}: ${context.raw}`;
                            }
                        }
                    }
                }
            }
        });

        // Materiais Chart
        const materiaisCtx = document.getElementById('materiaisChart').getContext('2d');
        const materiaisChart = new Chart(materiaisCtx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($materiais_labels); ?>,
                datasets: [{
                    label: 'Quantidade',
                    data: <?php echo json_encode($materiais_counts); ?>,
                    backgroundColor: [
                        '#2c3e50', // Metal
                        '#3498db'  // Plástico
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Quantidade'
                        }
                    }
                },
                plugins: {
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return `${context.raw}`;
                            }
                        }
                    }
                }
            }
        });

        // Tamanhos Chart
        const tamanhosCtx = document.getElementById('tamanhosChart').getContext('2d');
        const tamanhosChart = new Chart(tamanhosCtx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($tamanhos_labels); ?>,
                datasets: [{
                    label: 'Quantidade',
                    data: <?php echo json_encode($tamanhos_counts); ?>,
                    borderColor: '#2ecc71',
                    backgroundColor: 'rgba(46, 204, 113, 0.1)',
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Quantidade'
                        }
                    }
                }
            }
        });

        // Monitoramento Chart
        const monitoramentoCtx = document.getElementById('monitoramentoChart').getContext('2d');
        const monitoramentoChart = new Chart(monitoramentoCtx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($monitoramento_labels); ?>,
                datasets: [{
                    label: 'Monitoramentos',
                    data: <?php echo json_encode($monitoramento_counts); ?>,
                    backgroundColor: '#3498db'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });

        // Daily Distribution Chart
        const dailyDistributionCtx = document.getElementById('dailyDistributionChart').getContext('2d');
        const dailyDistributionChart = new Chart(dailyDistributionCtx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($daily_distribution_labels); ?>,
                datasets: [{
                    label: 'Peças Cadastradas',
                    data: <?php echo json_encode($daily_distribution_counts); ?>,
                    borderColor: '#e74c3c',
                    backgroundColor: 'rgba(231, 76, 60, 0.1)',
                    fill: true,
                    tension: 0.1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Quantidade de Peças'
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Data'
                        }
                    }
                },
                plugins: {
                    tooltip: {
                        callbacks: {
                            title: function(context) {
                                return <?php echo json_encode(array_column($daily_distribution_data, 'data_completa')); ?>[context[0].dataIndex];
                            }
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>