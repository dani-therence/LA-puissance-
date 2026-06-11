<?php
require_once '../../config/database.php';
require_once '../../models/Medicament.php';

$database = new Database();
$db = $database->getConnection();
$medicament = new Medicament($db);

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $medicament->nom = $_POST['nom'];
    $medicament->categorie = $_POST['categorie'];
    $medicament->stock_actuel = $_POST['stock_actuel'];
    $medicament->seuil_min = $_POST['seuil_min'];
    $medicament->date_expiration = $_POST['date_expiration'];
    $medicament->prix = $_POST['prix'];
    
    if ($medicament->create()) {
        header("Location: index.php");
        exit();
    } else {
        $message = "Erreur lors de l'ajout";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un Médicament</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
    <?php include '../layouts/header.php'; ?>
    
    <div class="container">
        <div class="form-container">
            <h1>➕ Ajouter un Médicament</h1>
            
            <?php if ($message): ?>
                <div class="alert alert-error"><?= $message ?></div>
            <?php endif; ?>
            
            <form method="POST" class="form">
                <div class="form-group">
                    <label>Nom du médicament</label>
                    <input type="text" name="nom" required>
                </div>
                
                <div class="form-group">
                    <label>Catégorie</label>
                    <input type="text" name="categorie" required>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Stock actuel</label>
                        <input type="number" name="stock_actuel" value="0" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Seuil minimum</label>
                        <input type="number" name="seuil_min" value="10" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Date d'expiration</label>
                        <input type="date" name="date_expiration" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Prix (€)</label>
                        <input type="number" step="0.01" name="prix" required>
                    </div>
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
