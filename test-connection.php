<?php
echo "<!DOCTYPE html>
<html lang='fr'>
<head>
    <meta charset='UTF-8'>
    <title>Test Connexion MySQL</title>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>
</head>
<body class='bg-light'>
<div class='container mt-5'>
    <div class='card shadow'>
        <div class='card-header bg-info text-white'>
            <h3>🔧 Test de Connexion MySQL</h3>
        </div>
        <div class='card-body'>";

try {
    require_once 'config/database.php';
    $database = new Database();
    $db = $database->getConnection();
    
    echo "<div class='alert alert-success'>
            <h4>✅ Connexion MySQL réussie !</h4>
            <hr>
            <p><strong>Serveur:</strong> localhost</p>
            <p><strong>Base:</strong> pharmacie_db</p>
            <p class='mb-0'>Vous pouvez maintenant installer l'application.</p>
          </div>";
    
    echo "<a href='install.php' class='btn btn-primary btn-lg'>
            <i class='bi bi-download'></i> Installer l'application
          </a>";
    
} catch(PDOException $e) {
    echo "<div class='alert alert-danger'>
            <h4>❌ Erreur de connexion MySQL</h4>
            <hr>
            <p><strong>Message:</strong> " . $e->getMessage() . "</p>
            <hr>
            <h5>Solutions possibles :</h5>
            <ol>
                <li>Vérifiez que <strong>MySQL est démarré</strong> (XAMPP/WAMP)</li>
                <li>Vérifiez les identifiants dans <code>config/database.php</code></li>
                <li>Créez manuellement la base : <code>CREATE DATABASE pharmacie_db;</code></li>
            </ol>
            <hr>
            <h5>Configuration actuelle :</h5>
            <pre>Host: localhost
Database: pharmacie_db
Username: root
Password: [vide ou votre mot de passe]</pre>
          </div>";
}

echo "</div></div></div></body></html>";
?>
