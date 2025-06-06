<div class="col-md-3 col-lg-2 d-md-block sidebar collapse">
    <div class="text-center mb-4">
        <h4><i class="bi bi-speedometer2"></i> Dashboard Peças</h4>
    </div>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>" href="index.php">
                <i class="bi bi-house-door"></i> Visão Geral
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'cores.php' ? 'active' : ''; ?>" href="cores.php">
                <i class="bi bi-palette"></i> Cores
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'materiais.php' ? 'active' : ''; ?>" href="materiais.php">
                <i class="bi bi-box-seam"></i> Materiais
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'monitoramento.php' ? 'active' : ''; ?>" href="monitoramento.php">
                <i class="bi bi-calendar-check"></i> Monitoramento
            </a>
        </li>
       
    </ul>
</div>