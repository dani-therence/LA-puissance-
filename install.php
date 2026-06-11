<?php
// Script d'installation automatique de la base de données
require_once 'config/database.php';

echo "<!DOCTYPE html>
<html lang='fr'>
<head>
    <meta charset='UTF-8'>
    <title>Installation - Pharmacie Manager</title>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>
</head>
<body class='bg-light'>
<div class='container mt-5'>
    <div class='card shadow'>
        <div class='card-header bg-primary text-white'>
            <h3>🏥 Installation Pharmacie Manager</h3>
        </div>
        <div class='card-body'>";

try {
    $database = new Database();
    $db = $database->getConnection();
    
    echo "<div class='alert alert-info'>✓ Connexion à MySQL établie</div>";
    
    // Lire et exécuter schema.sql
    echo "<h5>Installation des tables principales...</h5>";
    $sql = file_get_contents('config/schema.sql');
    $db->exec($sql);
    echo "<div class='alert alert-success'>✓ Tables principales créées</div>";
    
    // Lire et exécuter auth_schema.sql
    echo "<h5>Installation du système d'authentification...</h5>";
    $sql = file_get_contents('config/auth_schema.sql');
    $db->exec($sql);
    echo "<div class='alert alert-success'>✓ Système d'authentification installé</div>";
    
    echo "<div class='alert alert-success mt-4'>
            <h4>✅ Installation terminée avec succès !</h4>
            <hr>
            <p><strong>Comptes de test créés :</strong></p>
            <ul>
                <li><strong>Admin:</strong> admin@pharmacie.ga / Admin123</li>
                <li><strong>Pharmacien:</strong> pharmacien@pharmacie.ga / User123</li>
                <li><strong>User:</strong> user@pharmacie.ga / User123</li>
            </ul>
            <hr>
            <a href='auth/login.php' class='btn btn-primary btn-lg'>
                <i class='bi bi-box-arrow-in-right'></i> Se connecter
            </a>
          </div>";
    
} catch(PDOException $e) {
    echo "<div class='alert alert-danger'>
            <h4>❌ Erreur d'installation</h4>
            <p>" . $e->getMessage() . "</p>
            <hr>
            <p><strong>Vérifiez :</strong></p>
            <ul>
                <li>MySQL est démarré</li>
                <li>Les identifiants dans config/database.php sont corrects</li>
                <li>L'utilisateur a les droits de créer des bases de données</li>
            </ul>
          </div>";
}

echo "</div></div></div></body></html>";
?>
