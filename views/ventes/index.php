<?php
require_once '../../config/database.php';
require_once '../../models/Vente.php';

$database = new Database();
$db = $database->getConnection();
$vente = new Vente($db);

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$perPage = 10;

$total = $vente->count();
$totalPages = ceil($total / $perPage);
$ventes = $vente->readAll($page, $perPage);
$ca_total = $vente->getTotalCA();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ventes</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
    <?php include '../layouts/header.php'; ?>
    
    <div class="container">
        <div class="page-header">
            <h1>🛒 Ventes</h1>
            <a href="create.php" class="btn btn-primary">+ Nouvelle Vente</a>
        </div>

        <div class="stats-mini">
            <div class="stat-mini">
                <strong>CA Total:</strong> <?= number_format($ca_total, 2) ?> €
            </div>
            <div class="stat-mini">
                <strong>Ventes:</strong> <?= $total ?>
            </div>
        </div>

        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Médicament</th>
                        <th>Quantité</th>
                        <th>Montant</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $ventes->fetch(PDO::FETCH_ASSOC)): ?>
                    <tr>
                        <td><?= date('d/m/Y', strtotime($row['date'])) ?></td>
                        <td><strong><?= htmlspecialchars($row['medicament_nom']) ?></strong></td>
                        <td><?= $row['quantite'] ?></td>
                        <td><span class="amount"><?= number_format($row['montant'], 2) ?> €</span></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <?php if ($totalPages > 1): ?>
        <div class="pagination">
            <?php if ($page > 1): ?>
                <a href="?page=<?= $page-1 ?>">← Précédent</a>
            <?php endif; ?>
            
            <span class="page-info">Page <?= $page ?> sur <?= $totalPages ?></span>
            
            <?php if ($page < $totalPages): ?>
                <a href="?page=<?= $page+1 ?>">Suivant →</a>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>
