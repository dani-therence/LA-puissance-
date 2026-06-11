<?php
require_once '../config/database.php';
require_once '../config/auth.php';
require_once '../models/Utilisateur.php';

if (Auth::isLoggedIn()) {
    header("Location: ../index.php");
    exit();
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $database = new Database();
    $db = $database->getConnection();
    $user = new Utilisateur($db);
    
    $nom = trim($_POST['nom']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];
    
    if (empty($nom)) {
        $errors[] = "Le nom est requis";
    }
    
    if (empty($email)) {
        $errors[] = "L'email est requis";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email invalide";
    } elseif ($user->emailExists($email)) {
        $errors[] = "Cet email est déjà utilisé";
    }
    
    $passwordErrors = Auth::validatePassword($password);
    if (!empty($passwordErrors)) {
        $errors = array_merge($errors, $passwordErrors);
    }
    
    if ($password !== $password_confirm) {
        $errors[] = "Les mots de passe ne correspondent pas";
    }
    
    if (empty($errors)) {
        $user->nom = $nom;
        $user->email = $email;
        $user->password = $password;
        $user->role = 'User';
        
        if ($user->create()) {
            Auth::setFlash('success', 'Compte créé avec succès ! Vous pouvez maintenant vous connecter.');
            header("Location: login.php");
            exit();
        } else {
            $errors[] = "Erreur lors de la création du compte";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - Pharmacie Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #00bfff 0%, #1e90ff 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 2rem 0;
        }
        .register-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            padding: 3rem;
            max-width: 500px;
            margin: 0 auto;
        }
        .form-control:focus {
            border-color: #00bfff;
            box-shadow: 0 0 0 0.2rem rgba(0, 191, 255, 0.25);
        }
        .btn-register {
            background: linear-gradient(135deg, #00bfff 0%, #1e90ff 100%);
            border: none;
            padding: 12px;
            font-weight: 600;
        }
        .password-strength {
            height: 5px;
            border-radius: 3px;
            transition: all 0.3s;
        }
        .strength-weak { background: #dc3545; width: 33%; }
        .strength-medium { background: #ffc107; width: 66%; }
        .strength-strong { background: #28a745; width: 100%; }
    </style>
</head>
<body>
    <div class="container">
        <div class="register-card">
            <div class="text-center mb-4">
                <h2 class="mb-2">🏥 Créer un compte</h2>
                <p class="text-muted">Rejoignez Pharmacie Manager</p>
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

            <form method="POST" id="registerForm">
                <div class="mb-3">
                    <label class="form-label">Nom complet</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input type="text" name="nom" class="form-control" placeholder="Votre nom" 
                               value="<?= isset($_POST['nom']) ? htmlspecialchars($_POST['nom']) : '' ?>" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email" name="email" class="form-control" placeholder="votre@email.com" 
                               value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Mot de passe</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" name="password" id="password" class="form-control" 
                               placeholder="Min 4 caractères, 1 majuscule" required>
                    </div>
                    <div class="password-strength mt-2" id="strength"></div>
                    <small class="text-muted">Min. 4 caractères avec au moins 1 majuscule</small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Confirmer le mot de passe</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                        <input type="password" name="password_confirm" id="password_confirm" class="form-control" 
                               placeholder="Confirmer le mot de passe" required>
                    </div>
                    <small id="match-feedback" class="text-muted"></small>
                </div>

                <button type="submit" class="btn btn-primary btn-register w-100 mb-3">
                    <i class="bi bi-person-plus me-2"></i>Créer mon compte
                </button>

                <div class="text-center">
                    <small class="text-muted">Déjà un compte ? <a href="login.php">Se connecter</a></small>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const password = document.getElementById('password');
        const confirm = document.getElementById('password_confirm');
        const strength = document.getElementById('strength');
        const feedback = document.getElementById('match-feedback');

        password.addEventListener('input', function() {
            const val = this.value;
            const hasUpper = /[A-Z]/.test(val);
            const len = val.length;
            
            strength.className = 'password-strength mt-2';
            
            if (len < 4) {
                strength.classList.add('strength-weak');
            } else if (len >= 4 && !hasUpper) {
                strength.classList.add('strength-medium');
            } else if (len >= 4 && hasUpper) {
                strength.classList.add('strength-strong');
            }
        });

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
