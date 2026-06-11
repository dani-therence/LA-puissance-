<?php
require_once 'config/database.php';

echo "<!DOCTYPE html>
<html lang='fr'>
<head>
    <meta charset='UTF-8'>
    <title>Réinitialisation Comptes</title>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>
</head>
<body class='bg-light'>
<div class='container mt-5'>
    <div class='card shadow'>
        <div class='card-header bg-warning text-dark'>
            <h3>🔄 Réinitialisation des Comptes Utilisateurs</h3>
        </div>
        <div class='card-body'>";

try {
    $database = new Database();
    $db = $database->getConnection();
    
    // Supprimer les anciens comptes (avec désactivation des clés étrangères)
    $db->exec("SET FOREIGN_KEY_CHECKS = 0");
    $db->exec("TRUNCATE TABLE utilisateur");
    $db->exec("SET FOREIGN_KEY_CHECKS = 1");
    echo "<div class='alert alert-info'>✓ Anciens comptes supprimés</div>";
    
    // Créer les nouveaux comptes avec mots de passe simples
    $password1 = password_hash('Admin123', PASSWORD_BCRYPT);
    $password2 = password_hash('Pharma123', PASSWORD_BCRYPT);
    $password3 = password_hash('User123', PASSWORD_BCRYPT);
    
    $query = "INSERT INTO utilisateur (nom, email, password, role) VALUES
              ('Administrateur', 'admin@pharmacie.ga', ?, 'Admin'),
              ('Pharmacien Principal', 'pharmacien@pharmacie.ga', ?, 'Pharmacien'),
              ('Utilisateur Test', 'user@pharmacie.ga', ?, 'User')";
    
    $stmt = $db->prepare($query);
    $stmt->execute([$password1, $password2, $password3]);
    
    echo "<div class='alert alert-success'>
            <h4>✅ Comptes recréés avec succès !</h4>
            <hr>
            <h5>Nouveaux identifiants :</h5>
            <table class='table table-bordered mt-3'>
                <thead class='table-dark'>
                    <tr>
                        <th>Rôle</th>
                        <th>Email</th>
                        <th>Mot de passe</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><span class='badge bg-danger'>Admin</span></td>
                        <td><code>admin@pharmacie.ga</code></td>
                        <td><code>Admin123</code></td>
                    </tr>
                    <tr>
                        <td><span class='badge bg-primary'>Pharmacien</span></td>
                        <td><code>pharmacien@pharmacie.ga</code></td>
                        <td><code>Pharma123</code></td>
                    </tr>
                    <tr>
                        <td><span class='badge bg-secondary'>User</span></td>
                        <td><code>user@pharmacie.ga</code></td>
                        <td><code>User123</code></td>
                    </tr>
                </tbody>
            </table>
            <hr>
            <a href='auth/login.php' class='btn btn-primary btn-lg'>
                <i class='bi bi-box-arrow-in-right'></i> Se connecter maintenant
            </a>
          </div>";
    
} catch(PDOException $e) {
    echo "<div class='alert alert-danger'>
            <h4>❌ Erreur</h4>
            <p>" . $e->getMessage() . "</p>
          </div>";
}

echo "</div></div></div></body></html>";
?>
