<?php
$currentPage = basename($_SERVER['PHP_SELF']);
$isAdmin = Auth::isAdmin();
$isPharma = Auth::isPharma();
// URL de base complète
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'];
$baseUrl = $protocol . '://' . $host;
?>
<nav id="sidebar" class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse">
    <div class="position-sticky pt-3">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link <?= $currentPage == 'index.php' ? 'active' : '' ?>" href="<?= $baseUrl ?>/index.php">
                    <i class="bi bi-speedometer2 me-2"></i>Dashboard
                </a>
            </li>
            
            <li class="nav-item">
                <a class="nav-link" href="<?= $baseUrl ?>/views/medicaments/index.php">
                    <i class="bi bi-capsule me-2"></i>Médicaments
                </a>
            </li>
            
            <li class="nav-item">
                <a class="nav-link" href="<?= $baseUrl ?>/views/ventes/index.php">
                    <i class="bi bi-cart3 me-2"></i>Ventes
                </a>
            </li>
            
            <?php if ($isPharma): ?>
            <li class="nav-item">
                <a class="nav-link" href="<?= $baseUrl ?>/views/entrees/index.php">
                    <i class="bi bi-box-arrow-in-down me-2"></i>Entrées
                </a>
            </li>
            
            <li class="nav-item">
                <a class="nav-link" href="<?= $baseUrl ?>/views/sorties/index.php">
                    <i class="bi bi-box-arrow-up me-2"></i>Sorties
                </a>
            </li>
            <?php endif; ?>
            
            <?php if ($isAdmin): ?>
            <li class="nav-item mt-3">
                <h6 class="sidebar-heading px-3 text-muted">
                    <span>Administration</span>
                </h6>
            </li>
            
            <li class="nav-item">
                <a class="nav-link" href="<?= $baseUrl ?>/views/utilisateurs/index.php">
                    <i class="bi bi-people me-2"></i>Utilisateurs
                </a>
            </li>
            
            <li class="nav-item">
                <a class="nav-link" href="<?= $baseUrl ?>/views/logs/index.php">
                    <i class="bi bi-clock-history me-2"></i>Logs Activité
                </a>
            </li>
            <?php endif; ?>
        </ul>
        
        <hr class="my-3">
        
        <ul class="nav flex-column mb-2">
            <li class="nav-item">
                <a class="nav-link text-muted" href="<?= $baseUrl ?>/views/rapports/index.php">
                    <i class="bi bi-file-earmark-text me-2"></i>Rapports
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-muted" href="#">
                    <i class="bi bi-gear me-2"></i>Paramètres
                </a>
            </li>
        </ul>
    </div>
</nav>

<style>
.sidebar {
    position: fixed;
    top: 56px;
    bottom: 0;
    left: 0;
    z-index: 100;
    padding: 0;
    box-shadow: inset -1px 0 0 rgba(0, 0, 0, .1);
    overflow-y: auto;
}

.sidebar .nav-link {
    font-weight: 500;
    color: #333;
    padding: 0.75rem 1rem;
    border-left: 3px solid transparent;
    transition: all 0.3s;
}

.sidebar .nav-link:hover {
    color: #00bfff;
    background-color: rgba(0, 191, 255, 0.1);
}

.sidebar .nav-link.active {
    color: #00bfff;
    background-color: rgba(0, 191, 255, 0.1);
    border-left-color: #00bfff;
}

.sidebar .nav-link i {
    font-size: 1.1rem;
}

.sidebar-heading {
    font-size: .75rem;
    text-transform: uppercase;
    letter-spacing: 1px;
}
</style>
