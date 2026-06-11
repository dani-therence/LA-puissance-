<?php
require_once '../../config/database.php';
require_once '../../config/auth.php';
require_once '../../models/Medicament.php';

Auth::check();

$database = new Database();
$db = $database->getConnection();
$medicament = new Medicament($db);

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$search = isset($_GET['search']) ? $_GET['search'] : '';
$categorie = isset($_GET['categorie']) ? $_GET['categorie'] : '';
$perPage = 10;

$total = $medicament->count($search, $categorie);
$totalPages = ceil($total / $perPage);
$medicaments = $medicament->readAll($page, $perPage, $search, $categorie);
$categories = $medicament->getCategories();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Médicaments</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../../assets/css/dashboard.css">
</head>
<body>
    <?php include '../layouts/navbar.php'; ?>

    <div class="container-fluid">
        <div class="row">
            <?php include '../layouts/sidebar.php'; ?>

            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <?php 
                $flash = Auth::getFlash();
                if ($flash): 
                ?>
                    <div class="alert alert-<?= $flash['type'] ?> alert-dismissible fade show mt-3" role="alert">
                        <?= htmlspecialchars($flash['message']) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2"><i class="bi bi-capsule me-2"></i>Médicaments</h1>
                    <a href="create.php" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-2"></i>Ajouter
                    </a>
                </div>

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <form method="GET" class="row g-3">
                            <div class="col-md-5">
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                                    <input type="text" name="search" class="form-control" placeholder="Rechercher..." value="<?= htmlspecialchars($search) ?>">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <select name="categorie" class="form-select">
                                    <option value="">Toutes catégories</option>
                                    <?php while($cat = $categories->fetch(PDO::FETCH_ASSOC)): ?>
                                        <option value="<?= $cat['categorie'] ?>" <?= $categorie == $cat['categorie'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($cat['categorie']) ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-primary w-100">Filtrer</button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Catégorie</th>
                        <th>Stock</th>
                        <th>Seuil Min</th>
                        <th>Expiration</th>
                        <th>Prix</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $medicaments->fetch(PDO::FETCH_ASSOC)): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($row['nom']) ?></strong></td>
                        <td><span class="badge"><?= htmlspecialchars($row['categorie']) ?></span></td>
                        <td><?= $row['stock_actuel'] ?></td>
                        <td><?= $row['seuil_min'] ?></td>
                        <td><?= date('d/m/Y', strtotime($row['date_expiration'])) ?></td>
                        <td><?= number_format($row['prix'], 2) ?> €</td>
                        <td>
                            <?php if ($row['stock_actuel'] <= $row['seuil_min']): ?>
                                <span class="status-badge danger">Stock faible</span>
                            <?php elseif (strtotime($row['date_expiration']) - time() < 30*24*60*60): ?>
                                <span class="status-badge warning">Expire bientôt</span>
                            <?php else: ?>
                                <span class="status-badge success">OK</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Confirmer la suppression ?')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>

                        <?php if ($totalPages > 1): ?>
                        <nav class="mt-4">
                            <ul class="pagination justify-content-center">
                                <?php if ($page > 1): ?>
                                    <li class="page-item"><a class="page-link" href="?page=<?= $page-1 ?>&search=<?= $search ?>&categorie=<?= $categorie ?>">Précédent</a></li>
                                <?php endif; ?>
                                <li class="page-item active"><span class="page-link">Page <?= $page ?> / <?= $totalPages ?></span></li>
                                <?php if ($page < $totalPages): ?>
                                    <li class="page-item"><a class="page-link" href="?page=<?= $page+1 ?>&search=<?= $search ?>&categorie=<?= $categorie ?>">Suivant</a></li>
                                <?php endif; ?>
                            </ul>
                        </nav>
                        <?php endif; ?>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
