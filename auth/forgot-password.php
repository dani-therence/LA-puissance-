<?php
require_once '../config/database.php';
require_once '../config/auth.php';
require_once '../models/Utilisateur.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $database = new Database();
    $db = $database->getConnection();
    $user = new Utilisateur($db);
    
    $email = trim($_POST['email']);
    $user->email = $email;
    
    if ($user->emailExists($email)) {
        $token = $user->generateResetToken();
        
        if ($token) {
            $resetLink = "http://" . $_SERVER['HTTP_HOST'] . "/TP PHP/auth/reset-password.php?token=" . $token;
            
            $subject = "Réinitialisation de votre mot de passe - Pharmacie Manager";
            $message = "
                <html>
                <head><title>Réinitialisation de mot de passe</title></head>
                <body style='font-family: Arial, sans-serif; padding: 20px;'>
                    <div style='max-width: 600px; margin: 0 auto; background: #f8f9fa; padding: 30px; border-radius: 10px;'>
                        <h2 style='color: #667eea;'>🏥 Pharmacie Manager</h2>
                        <p>Bonjour,</p>
                        <p>Vous avez demandé la réinitialisation de votre mot de passe.</p>
                        <p>Cliquez sur le bouton ci-dessous pour définir un nouveau mot de passe :</p>
                        <p style='text-align: center; margin: 30px 0;'>
                            <a href='$resetLink' style='background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
                                   color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; 
                                   display: inline-block;'>Réinitialiser mon mot de passe</a>
                        </p>
                        <p><small style='color: #6c757d;'>Ce lien est valide pendant 1 heure.</small></p>
                        <p><small style='color: #6c757d;'>Si vous n'avez pas demandé cette réinitialisation, ignorez ce message.</small></p>
                    </div>
                </body>
                </html>
            ";
            
            if (Auth::sendEmail($email, $subject, $message)) {
                $success = "Un email de réinitialisation a été envoyé à votre adresse.";
            } else {
                $error = "Erreur lors de l'envoi de l'email. Lien de réinitialisation : <a href='$resetLink'>$resetLink</a>";
            }
        } else {
            $error = "Erreur lors de la génération du lien";
        }
    } else {
        $success = "Si cet email existe, un lien de réinitialisation a été envoyé.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mot de passe oublié - Pharmacie Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #00bfff 0%, #1e90ff 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .forgot-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            padding: 3rem;
            max-width: 450px;
            margin: 0 auto;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="forgot-card">
            <div class="text-center mb-4">
                <i class="bi bi-key text-primary" style="font-size: 3rem;"></i>
                <h2 class="mt-3">Mot de passe oublié ?</h2>
                <p class="text-muted">Entrez votre email pour recevoir un lien de réinitialisation</p>
            </div>

            <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="bi bi-check-circle me-2"></i><?= $success ?>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle me-2"></i><?= $error ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Adresse email</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email" name="email" class="form-control" placeholder="votre@email.com" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 mb-3">
                    <i class="bi bi-send me-2"></i>Envoyer le lien
                </button>

                <div class="text-center">
                    <a href="login.php" class="text-decoration-none">
                        <i class="bi bi-arrow-left me-1"></i>Retour à la connexion
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
