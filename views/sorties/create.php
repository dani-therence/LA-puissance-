<?php
require_once '../../config/database.php';
require_once '../../models/Sortie.php';
require_once '../../models/Medicament.php';

$database = new Database();
$db = $database->getConnection();
$sortie = new Sortie($db);
$medicament = new Medicament($db);

$medicaments = $medicament->readAll(1, 1000);
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $sortie->medicament_id = $_POST['medicament_id'];
    $sortie->quantite = $_POST['quantite'];
    $sortie->date = $_POST['date'];
    $sortie->motif = $_POST['motif'];
    
    if ($sortie->create()) {
        header("Location: index.php");
        exit();
    } else {
        $error = "Stock insuffisant pour cette sortie";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouvelle Sortie</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
    <?php include '../layouts/header.php'; ?>
    
    <div class="container">
        <div class="form-container">
            <h1>📤 Nouvelle Sortie de Stock</h1>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?= $error ?></div>
            <?php endif; ?>
            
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
                    <label>Motif</label>
                    <input type="text" name="motif" placeholder="Ex: Périmé, Endommagé, Don..." required>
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
