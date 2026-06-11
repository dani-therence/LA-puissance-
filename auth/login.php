<?php
require_once '../config/database.php';
require_once '../config/auth.php';
require_once '../models/Utilisateur.php';

if (Auth::isLoggedIn()) {
    header("Location: ../index.php");
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $database = new Database();
    $db = $database->getConnection();
    $user = new Utilisateur($db);
    
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    if ($user->login($email, $password)) {
        Auth::login($user);
        Auth::logActivity($db, 'LOGIN', 'utilisateur', $user->id);
        Auth::setFlash('success', 'Bienvenue ' . $user->nom . ' !');
        header("Location: ../index.php");
        exit();
    } else {
        $error = 'Email ou mot de passe incorrect';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Pharmacie Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #00bfff 0%, #1e90ff 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .login-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
        }
        .login-left {
            background: linear-gradient(135deg, #00bfff 0%, #1e90ff 100%);
            color: white;
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .login-right {
            padding: 3rem;
        }
        .brand-title {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 1rem;
        }
        .form-control:focus {
            border-color: #00bfff;
            box-shadow: 0 0 0 0.2rem rgba(0, 191, 255, 0.25);
        }
        .btn-login {
            background: linear-gradient(135deg, #00bfff 0%, #1e90ff 100%);
            border: none;
            padding: 12px;
            font-weight: 600;
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(0, 191, 255, 0.4);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="login-card">
                    <div class="row g-0">
                        <div class="col-lg-5 d-none d-lg-block login-left">
                            <div class="brand-title">🏥 Pharmacie Manager</div>
                            <p class="lead">Système de gestion intelligent pour votre pharmacie</p>
                            <ul class="list-unstyled mt-4">
                                <li class="mb-3"><i class="bi bi-check-circle-fill me-2"></i> Gestion des stocks en temps réel</li>
                                <li class="mb-3"><i class="bi bi-check-circle-fill me-2"></i> Alertes automatiques</li>
                                <li class="mb-3"><i class="bi bi-check-circle-fill me-2"></i> Statistiques avancées</li>
                                <li class="mb-3"><i class="bi bi-check-circle-fill me-2"></i> Multi-utilisateurs sécurisé</li>
                            </ul>
                        </div>
                        <div class="col-lg-7 login-right">
                            <h2 class="mb-4">Connexion</h2>
                            
                            <?php if ($error): ?>
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <i class="bi bi-exclamation-triangle me-2"></i><?= $error ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            <?php endif; ?>

                            <form method="POST">
                                <div class="mb-3">
                                    <label class="form-label">Email</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                        <input type="email" name="email" class="form-control" placeholder="votre@email.com" required autofocus>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Mot de passe</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="remember">
                                        <label class="form-check-label" for="remember">Se souvenir</label>
                                    </div>
                                    <a href="forgot-password.php" class="text-decoration-none">Mot de passe oublié ?</a>
                                </div>

                                <button type="submit" class="btn btn-primary btn-login w-100 mb-3">
                                    <i class="bi bi-box-arrow-in-right me-2"></i>Se connecter
                                </button>

                                <div class="text-center">
                                    <small class="text-muted">Pas encore de compte ? <a href="register.php">Créer un compte</a></small>
                                </div>
                            </form>

                            <div class="mt-4 pt-4 border-top">
                                <p class="text-muted small mb-2">Comptes de test :</p>
                                <small class="d-block text-muted">Admin: admin@pharmacie.ga / Admin123</small>
                                <small class="d-block text-muted">User: user@pharmacie.ga / User123</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
