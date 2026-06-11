<?php 
$user = Auth::user();
// Déterminer l'URL de base dynamiquement
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'];
$baseUrl = $protocol . '://' . $host;
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-gradient-primary sticky-top shadow">
    <div class="container-fluid">
        <a class="navbar-brand d-flex align-items-center" href="<?= $baseUrl ?>/index.php">
            <i class="bi bi-heart-pulse-fill me-2 fs-4"></i>
            <span class="fw-bold">Pharmacie Manager</span>
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item me-3">
                    <form class="d-flex" action="<?= $baseUrl ?>/views/medicaments/index.php" method="GET">
                        <input class="form-control form-control-sm" type="search" name="search" 
                               placeholder="Rechercher un médicament..." style="width: 250px;">
                    </form>
                </li>
                
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="userDropdown" 
                       data-bs-toggle="dropdown">
                        <?php if ($user->avatar): ?>
                            <img src="<?= htmlspecialchars($user->avatar) ?>" class="rounded-circle me-2" 
                                 width="32" height="32" alt="Avatar">
                        <?php else: ?>
                            <div class="bg-white text-primary rounded-circle d-flex align-items-center justify-content-center me-2" 
                                 style="width: 32px; height: 32px;">
                                <strong><?= strtoupper(substr($user->nom, 0, 1)) ?></strong>
                            </div>
                        <?php endif; ?>
                        <span><?= htmlspecialchars($user->nom) ?></span>
                        <span class="badge bg-light text-dark ms-2"><?= $user->role ?></span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="<?= $baseUrl ?>/views/utilisateurs/profile.php">
                            <i class="bi bi-person me-2"></i>Mon Profil
                        </a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="<?= $baseUrl ?>/auth/logout.php">
                            <i class="bi bi-box-arrow-right me-2"></i>Déconnexion
                        </a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<style>
.bg-gradient-primary {
    background: linear-gradient(135deg, #00bfff 0%, #1e90ff 100%);
}
</style>
