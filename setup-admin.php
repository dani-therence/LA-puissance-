<?php
require_once 'config/database.php';

echo "<!DOCTYPE html>
<html lang='fr'>
<head>
    <meta charset='UTF-8'>
    <title>Création Compte Admin</title>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>
</head>
<body class='bg-light'>
<div class='container mt-5'>
    <div class='card shadow'>
        <div class='card-header bg-success text-white'>
            <h3>🔑 Création Compte Administrateur</h3>
        </div>
        <div class='card-body'>";

try {
    $database = new Database();
    $db = $database->getConnection();
    
    // Mot de passe en clair
    $plainPassword = 'admin123';
    $email = 'superadmin@test.com';
    $nom = 'Super Admin';
    
    // Hasher le mot de passe
    $hashedPassword = password_hash($plainPassword, PASSWORD_BCRYPT);
    
    echo "<div class='alert alert-info'>
            <strong>Étape 1 :</strong> Suppression de l'ancien compte...<br>
            Hash généré : <code>" . substr($hashedPassword, 0, 20) . "...</code>
          </div>";
    
    // Supprimer si existe
    $stmt = $db->prepare("DELETE FROM utilisateur WHERE email = ?");
    $stmt->execute([$email]);
    
    echo "<div class='alert alert-info'>
            <strong>Étape 2 :</strong> Création du nouveau compte...
          </div>";
    
    // Créer le compte
    $query = "INSERT INTO utilisateur (nom, email, password, role, actif) VALUES (?, ?, ?, 'Admin', 1)";
    $stmt = $db->prepare($query);
    $stmt->execute([$nom, $email, $hashedPassword]);
    
    echo "<div class='alert alert-success'>
            <h4>✅ COMPTE CRÉÉ AVEC SUCCÈS !</h4>
          </div>";
    
    // Vérifier la création
    $stmt = $db->prepare("SELECT * FROM utilisateur WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user) {
        echo "<div class='alert alert-success'>
                <strong>✓ Vérification :</strong> Le compte existe bien dans la base de données
              </div>";
        
        // Tester le mot de passe
        if (password_verify($plainPassword, $user['password'])) {
            echo "<div class='alert alert-success'>
                    <strong>✓ Test :</strong> Le mot de passe fonctionne correctement !
                  </div>";
        }
    }
    
    echo "<div class='card bg-light mt-4'>
            <div class='card-body'>
                <h3 class='text-center mb-4'>📋 VOS IDENTIFIANTS</h3>
                <table class='table table-bordered table-lg'>
                    <tr>
                        <td class='bg-primary text-white'><strong>Email</strong></td>
                        <td><h4><code>$email</code></h4></td>
                    </tr>
                    <tr>
                        <td class='bg-primary text-white'><strong>Mot de passe</strong></td>
                        <td><h4><code>$plainPassword</code></h4></td>
                    </tr>
                </table>
                
                <div class='alert alert-warning mt-3'>
                    <strong>⚠️ IMPORTANT :</strong><br>
                    1. Copiez EXACTEMENT : <strong>$email</strong><br>
                    2. Copiez EXACTEMENT : <strong>$plainPassword</strong><br>
                    3. Pas d'espace avant ou après !
                </div>
                
                <div class='text-center mt-4'>
                    <a href='auth/login.php' class='btn btn-primary btn-lg'>
                        <i class='bi bi-box-arrow-in-right'></i> ALLER À LA PAGE DE CONNEXION
                    </a>
                </div>
            </div>
          </div>";
    
} catch(Exception $e) {
    echo "<div class='alert alert-danger'>
            <h4>❌ ERREUR</h4>
            <p><strong>Message :</strong> " . $e->getMessage() . "</p>
            <hr>
            <strong>Solutions :</strong>
            <ol>
                <li>Vérifiez que MySQL est démarré</li>
                <li>Vérifiez que la base 'pharmacie_db' existe</li>
                <li>Vérifiez que la table 'utilisateur' existe</li>
            </ol>
          </div>";
}

echo "</div></div></div></body></html>";
?>
