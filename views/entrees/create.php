<?php
require_once '../../config/database.php';
require_once '../../models/Entree.php';
require_once '../../models/Medicament.php';

$database = new Database();
$db = $database->getConnection();
$entree = new Entree($db);
$medicament = new Medicament($db);

$medicaments = $medicament->readAll(1, 1000);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $entree->medicament_id = $_POST['medicament_id'];
    $entree->quantite = $_POST['quantite'];
    $entree->date = $_POST['date'];
    $entree->fournisseur = $_POST['fournisseur'];
    
    if ($entree->create()) {
        header("Location: index.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouvelle Entrée</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
    <?php include '../layouts/header.php'; ?>
    
    <div class="container">
        <div class="form-container">
            <h1>📥 Nouvelle Entrée de Stock</h1>
            
            <form method="POST" class="form">
                <div class="form-group">
                    <label>Médicament</label>
                    <select name="medicament_id" required>
                        <option value="">Sélectionner...</option>
                        <?php while($row = $medicaments->fetch(PDO::FETCH_ASSOC)): ?>
                            <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['nom']) ?> (Stock: <?= $row['stock_actuel'] ?>)</option>
                        <?php endwhile; ?>
                    </select>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Quantité</label>
                        <input type="number" name="quantite" min="1" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Date</label>
                        <input type="date" name="date" value="<?= date('Y-m-d') ?>" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Fournisseur</label>
                    <input type="text" name="fournisseur" required>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                    <a href="index.php" class="btn btn-secondary">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
