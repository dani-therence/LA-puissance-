<?php
require_once 'config/database.php';

$database = new Database();
$db = $database->getConnection();

// Créer un compte admin simple
$email = 'admin@test.com';
$password = 'admin';
$hash = password_hash($password, PASSWORD_BCRYPT);

try {
    // Supprimer si existe
    $db->exec("DELETE FROM utilisateur WHERE email = 'admin@test.com'");
    
    // Créer le nouveau compte
    $query = "INSERT INTO utilisateur (nom, email, password, role, actif) VALUES (?, ?, ?, ?, ?)";
    $stmt = $db->prepare($query);
    $stmt->execute(['Admin Test', $email, $hash, 'Admin', 1]);
    
    echo "<!DOCTYPE html>
    <html><head><meta charset='UTF-8'>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>
    </head><body class='bg-light'><div class='container mt-5'>
    <div class='alert alert-success'>
        <h3>✅ Compte Admin créé !</h3>
        <hr>
        <p><strong>Email :</strong> <code>admin@test.com</code></p>
        <p><strong>Mot de passe :</strong> <code>admin</code></p>
        <hr>
        <a href='auth/login.php' class='btn btn-primary'>Se connecter</a>
    </div></div></body></html>";
    
} catch(Exception $e) {
    echo "Erreur : " . $e->getMessage();
}
?>
