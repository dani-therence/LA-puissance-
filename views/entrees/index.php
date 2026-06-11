<?php
require_once '../../config/database.php';
require_once '../../models/Entree.php';

$database = new Database();
$db = $database->getConnection();
$entree = new Entree($db);

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$perPage = 10;

$total = $entree->count();
$totalPages = ceil($total / $perPage);
$entrees = $entree->readAll($page, $perPage);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entrées de Stock</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
    <?php include '../layouts/header.php'; ?>
    
    <div class="container">
        <div class="page-header">
            <h1>📥 Entrées de Stock</h1>
            <a href="create.php" class="btn btn-primary">+ Nouvelle Entrée</a>
        </div>

        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Médicament</th>
                        <th>Quantité</th>
                        <th>Fournisseur</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $entrees->fetch(PDO::FETCH_ASSOC)): ?>
                    <tr>
                        <td><?= date('d/m/Y', strtotime($row['date'])) ?></td>
                        <td><strong><?= htmlspecialchars($row['medicament_nom']) ?></strong></td>
                        <td><span class="badge success">+<?= $row['quantite'] ?></span></td>
                        <td><?= htmlspecialchars($row['fournisseur']) ?></td>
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
