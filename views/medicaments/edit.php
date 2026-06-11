<?php
require_once '../../config/database.php';
require_once '../../models/Medicament.php';

$database = new Database();
$db = $database->getConnection();
$medicament = new Medicament($db);

$medicament->id = isset($_GET['id']) ? $_GET['id'] : die('ID manquant');
$medicament->readOne();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $medicament->nom = $_POST['nom'];
    $medicament->categorie = $_POST['categorie'];
    $medicament->stock_actuel = $_POST['stock_actuel'];
    $medicament->seuil_min = $_POST['seuil_min'];
    $medicament->date_expiration = $_POST['date_expiration'];
    $medicament->prix = $_POST['prix'];
    
    if ($medicament->update()) {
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
    <title>Modifier le Médicament</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
    <?php include '../layouts/header.php'; ?>
    
    <div class="container">
        <div class="form-container">
            <h1>✏️ Modifier le Médicament</h1>
            
            <form method="POST" class="form">
                <div class="form-group">
                    <label>Nom du médicament</label>
                    <input type="text" name="nom" value="<?= htmlspecialchars($medicament->nom) ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Catégorie</label>
                    <input type="text" name="categorie" value="<?= htmlspecialchars($medicament->categorie) ?>" required>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Stock actuel</label>
                        <input type="number" name="stock_actuel" value="<?= $medicament->stock_actuel ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Seuil minimum</label>
                        <input type="number" name="seuil_min" value="<?= $medicament->seuil_min ?>" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Date d'expiration</label>
                        <input type="date" name="date_expiration" value="<?= $medicament->date_expiration ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Prix (€)</label>
                        <input type="number" step="0.01" name="prix" value="<?= $medicament->prix ?>" required>
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Mettre à jour</button>
                    <a href="index.php" class="btn btn-secondary">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
