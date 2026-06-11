<?php
require_once '../../config/database.php';
require_once '../../models/Vente.php';
require_once '../../models/Medicament.php';

$database = new Database();
$db = $database->getConnection();
$vente = new Vente($db);
$medicament = new Medicament($db);

$medicaments = $medicament->readAll(1, 1000);
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $vente->medicament_id = $_POST['medicament_id'];
    $vente->quantite = $_POST['quantite'];
    $vente->date = $_POST['date'];
    
    if ($vente->create()) {
        header("Location: index.php");
        exit();
    } else {
        $error = "Stock insuffisant pour cette vente";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouvelle Vente</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
    <?php include '../layouts/header.php'; ?>
    
    <div class="container">
        <div class="form-container">
            <h1>🛒 Nouvelle Vente</h1>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?= $error ?></div>
            <?php endif; ?>
            
            <form method="POST" class="form">
                <div class="form-group">
                    <label>Médicament</label>
                    <select name="medicament_id" id="medicament_select" required>
                        <option value="">Sélectionner...</option>
                        <?php while($row = $medicaments->fetch(PDO::FETCH_ASSOC)): ?>
                            <option value="<?= $row['id'] ?>" data-prix="<?= $row['prix'] ?>" data-stock="<?= $row['stock_actuel'] ?>">
                                <?= htmlspecialchars($row['nom']) ?> - <?= number_format($row['prix'], 2) ?> € (Stock: <?= $row['stock_actuel'] ?>)
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Quantité</label>
                        <input type="number" name="quantite" id="quantite" min="1" value="1" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Date</label>
                        <input type="date" name="date" value="<?= date('Y-m-d') ?>" required>
                    </div>
                </div>
                
                <div class="montant-preview">
                    <strong>Montant total:</strong> <span id="montant_total">0.00 €</span>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Enregistrer la Vente</button>
                    <a href="index.php" class="btn btn-secondary">Annuler</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        const select = document.getElementById('medicament_select');
        const quantiteInput = document.getElementById('quantite');
        const montantSpan = document.getElementById('montant_total');

        function calculerMontant() {
            const option = select.options[select.selectedIndex];
            const prix = parseFloat(option.dataset.prix || 0);
            const quantite = parseInt(quantiteInput.value || 0);
            const montant = prix * quantite;
            montantSpan.textContent = montant.toFixed(2) + ' €';
        }

        select.addEventListener('change', calculerMontant);
        quantiteInput.addEventListener('input', calculerMontant);
    </script>
</body>
</html>
