<?php
require_once 'config/database.php';
require_once 'config/auth.php';
require_once 'models/Medicament.php';
require_once 'models/Vente.php';

// Rediriger vers la page d'accueil si non connecté
if (!Auth::isLoggedIn()) {
    header("Location: welcome.php");
    exit();
}

$database = new Database();
$db = $database->getConnection();

$medicament = new Medicament($db);
$vente = new Vente($db);

$stats = $medicament->getStats();
$alertes = $medicament->getAlertes();
$ca_total = $vente->getTotalCA();
$user = Auth::user();

// Statistiques pour graphiques
$query = "SELECT DATE(date) as date, SUM(montant) as total FROM vente 
          WHERE date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY) 
          GROUP BY DATE(date) ORDER BY date";
$stmt = $db->prepare($query);
$stmt->execute();
$ventesGraphData = $stmt->fetchAll(PDO::FETCH_ASSOC);

$query = "SELECT categorie, COUNT(*) as count FROM medicament GROUP BY categorie";
$stmt = $db->prepare($query);
$stmt->execute();
$categoriesData = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Pharmacie Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/dashboard.css">
</head>
<body>
    <?php include 'views/layouts/navbar.php'; ?>

    <div class="container-fluid">
        <div class="row">
            <?php include 'views/layouts/sidebar.php'; ?>

            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <?php 
                $flash = Auth::getFlash();
                if ($flash): 
                ?>
                    <div class="alert alert-<?= $flash['type'] ?> alert-dismissible fade show mt-3" role="alert">
                        <i class="bi bi-<?= $flash['type'] == 'success' ? 'check-circle' : 'exclamation-triangle' ?> me-2"></i>
                        <?= htmlspecialchars($flash['message']) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2"><i class="bi bi-speedometer2 me-2"></i>Dashboard</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="btn-group me-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-calendar3"></i> Aujourd'hui
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Stats Cards -->
                <div class="row g-3 mb-4">
                    <div class="col-xl-3 col-md-6">
                        <div class="card stat-card border-0 shadow-sm">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <p class="text-muted mb-1">Médicaments</p>
                                        <h3 class="mb-0"><?= $stats['total_medicaments'] ?></h3>
                                    </div>
                                    <div class="stat-icon bg-primary">
                                        <i class="bi bi-capsule"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6">
                        <div class="card stat-card border-0 shadow-sm">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <p class="text-muted mb-1">Stock Total</p>
                                        <h3 class="mb-0"><?= $stats['stock_total'] ?></h3>
                                    </div>
                                    <div class="stat-icon bg-success">
                                        <i class="bi bi-box-seam"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6">
                        <div class="card stat-card border-0 shadow-sm">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <p class="text-muted mb-1">Alertes</p>
                                        <h3 class="mb-0 text-warning"><?= $stats['ruptures'] + $stats['expirations'] ?></h3>
                                    </div>
                                    <div class="stat-icon bg-warning">
                                        <i class="bi bi-exclamation-triangle"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6">
                        <div class="card stat-card border-0 shadow-sm">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <p class="text-muted mb-1">Chiffre d'Affaires</p>
                                        <h3 class="mb-0"><?= number_format($ca_total, 0) ?> FCFA</h3>
                                    </div>
                                    <div class="stat-icon bg-info">
                                        <i class="bi bi-currency-dollar"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Charts -->
                <div class="row g-3 mb-4">
                    <div class="col-lg-8">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-white">
                                <h5 class="mb-0"><i class="bi bi-graph-up me-2"></i>Ventes - 7 derniers jours</h5>
                            </div>
                            <div class="card-body">
                                <canvas id="ventesChart" height="80"></canvas>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-white">
                                <h5 class="mb-0"><i class="bi bi-pie-chart me-2"></i>Catégories</h5>
                            </div>
                            <div class="card-body">
                                <canvas id="categoriesChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Alertes -->
                <?php if ($alertes->rowCount() > 0): ?>
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="bi bi-bell me-2"></i>Alertes Actives</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Médicament</th>
                                        <th>Stock</th>
                                        <th>Expiration</th>
                                        <th>Statut</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($row = $alertes->fetch(PDO::FETCH_ASSOC)): ?>
                                    <tr>
                                        <td><strong><?= htmlspecialchars($row['nom']) ?></strong></td>
                                        <td>
                                            <span class="badge bg-<?= $row['stock_actuel'] <= $row['seuil_min'] ? 'danger' : 'success' ?>">
                                                <?= $row['stock_actuel'] ?> / <?= $row['seuil_min'] ?>
                                            </span>
                                        </td>
                                        <td><?= date('d/m/Y', strtotime($row['date_expiration'])) ?></td>
                                        <td>
                                            <?php if ($row['type_alerte'] == 'rupture'): ?>
                                                <span class="badge bg-danger">Stock faible</span>
                                            <?php else: ?>
                                                <span class="badge bg-warning">Expire bientôt</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <a href="views/medicaments/edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-primary">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Actions Rapides -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="bi bi-lightning me-2"></i>Actions Rapides</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <a href="views/medicaments/create.php" class="btn btn-outline-primary w-100 p-3">
                                    <i class="bi bi-plus-circle d-block fs-3 mb-2"></i>
                                    Ajouter Médicament
                                </a>
                            </div>
                            <div class="col-md-3">
                                <a href="views/ventes/create.php" class="btn btn-outline-success w-100 p-3">
                                    <i class="bi bi-cart-plus d-block fs-3 mb-2"></i>
                                    Nouvelle Vente
                                </a>
                            </div>
                            <div class="col-md-3">
                                <a href="views/entrees/create.php" class="btn btn-outline-info w-100 p-3">
                                    <i class="bi bi-box-arrow-in-down d-block fs-3 mb-2"></i>
                                    Entrée Stock
                                </a>
                            </div>
                            <div class="col-md-3">
                                <a href="views/sorties/create.php" class="btn btn-outline-warning w-100 p-3">
                                    <i class="bi bi-box-arrow-up d-block fs-3 mb-2"></i>
                                    Sortie Stock
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        // Graphique des ventes
        const ventesData = <?= json_encode($ventesGraphData) ?>;
        const ventesCtx = document.getElementById('ventesChart').getContext('2d');
        new Chart(ventesCtx, {
            type: 'line',
            data: {
                labels: ventesData.map(v => new Date(v.date).toLocaleDateString('fr-FR', {day: 'numeric', month: 'short'})),
                datasets: [{
                    label: 'Ventes (FCFA)',
                    data: ventesData.map(v => v.total),
                    borderColor: '#00bfff',
                    backgroundColor: 'rgba(0, 191, 255, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false }
                }
            }
        });

        // Graphique des catégories
        const categoriesData = <?= json_encode($categoriesData) ?>;
        const categoriesCtx = document.getElementById('categoriesChart').getContext('2d');
        new Chart(categoriesCtx, {
            type: 'doughnut',
            data: {
                labels: categoriesData.map(c => c.categorie),
                datasets: [{
                    data: categoriesData.map(c => c.count),
                    backgroundColor: ['#00bfff', '#28a745', '#ffc107', '#dc3545', '#17a2b8']
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });
    </script>
</body>
</html>
