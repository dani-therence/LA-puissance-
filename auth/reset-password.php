<?php
require_once '../config/database.php';
require_once '../config/auth.php';
require_once '../models/Utilisateur.php';

$token = isset($_GET['token']) ? $_GET['token'] : '';
$errors = [];

if (empty($token)) {
    header("Location: login.php");
    exit();
}

$database = new Database();
$db = $database->getConnection();
$user = new Utilisateur($db);

if (!$user->validateResetToken($token)) {
    Auth::setFlash('error', 'Lien de réinitialisation invalide ou expiré');
    header("Location: forgot-password.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $password = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];
    
    $passwordErrors = Auth::validatePassword($password);
    if (!empty($passwordErrors)) {
        $errors = array_merge($errors, $passwordErrors);
    }
    
    if ($password !== $password_confirm) {
        $errors[] = "Les mots de passe ne correspondent pas";
    }
    
    if (empty($errors)) {
        if ($user->resetPassword($token, $password)) {
            Auth::setFlash('success', 'Mot de passe réinitialisé avec succès ! Vous pouvez maintenant vous connecter.');
            header("Location: login.php");
            exit();
        } else {
            $errors[] = "Erreur lors de la réinitialisation";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouveau mot de passe - Pharmacie Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #00bfff 0%, #1e90ff 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .reset-card {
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
        <div class="reset-card">
            <div class="text-center mb-4">
                <i class="bi bi-shield-lock text-primary" style="font-size: 3rem;"></i>
                <h2 class="mt-3">Nouveau mot de passe</h2>
                <p class="text-muted">Choisissez un mot de passe sécurisé</p>
            </div>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach($errors as $error): ?>
                            <li><?= $error ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Nouveau mot de passe</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" name="password" id="password" class="form-control" 
                               placeholder="Min 4 caractères, 1 majuscule" required>
                    </div>
                    <small class="text-muted">Min. 4 caractères avec au moins 1 majuscule</small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Confirmer le mot de passe</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                        <input type="password" name="password_confirm" id="password_confirm" class="form-control" 
                               placeholder="Confirmer" required>
                    </div>
                    <small id="match-feedback"></small>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-check-circle me-2"></i>Réinitialiser le mot de passe
                </button>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const password = document.getElementById('password');
        const confirm = document.getElementById('password_confirm');
        const feedback = document.getElementById('match-feedback');

        confirm.addEventListener('input', function() {
            if (this.value === '') {
                feedback.textContent = '';
                feedback.className = 'text-muted';
            } else if (this.value === password.value) {
                feedback.textContent = '✓ Les mots de passe correspondent';
                feedback.className = 'text-success';
            } else {
                feedback.textContent = '✗ Les mots de passe ne correspondent pas';
                feedback.className = 'text-danger';
            }
        });
    </script>
</body>
</html>
