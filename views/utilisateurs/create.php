<?php
require_once '../../config/database.php';
require_once '../../config/auth.php';
require_once '../../models/Utilisateur.php';

Auth::requireRole('Admin');

$errors = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $database = new Database();
    $db = $database->getConnection();
    $user = new Utilisateur($db);
    
    $nom = trim($_POST['nom']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];
    $role = $_POST['role'];
    
    if (empty($nom)) $errors[] = "Le nom est requis";
    if (empty($email)) $errors[] = "L'email est requis";
    if ($user->emailExists($email)) $errors[] = "Cet email existe déjà";
    
    $passwordErrors = Auth::validatePassword($password);
    if (!empty($passwordErrors)) $errors = array_merge($errors, $passwordErrors);
    
    if ($password !== $password_confirm) $errors[] = "Les mots de passe ne correspondent pas";
    
    if (empty($errors)) {
        $user->nom = $nom;
        $user->email = $email;
        $user->password = $password;
        $user->role = $role;
        
        if ($user->create()) {
            Auth::logActivity($db, 'CREATE', 'utilisateur', null, "Utilisateur $nom créé");
            Auth::setFlash('success', 'Utilisateur créé avec succès');
            header("Location: index.php");
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouvel Utilisateur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../../assets/css/dashboard.css">
</head>
<body>
    <?php include '../layouts/navbar.php'; ?>

    <div class="container-fluid">
        <div class="row">
            <?php include '../layouts/sidebar.php'; ?>

            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2"><i class="bi bi-person-plus me-2"></i>Nouvel Utilisateur</h1>
                </div>

                <div class="row">
                    <div class="col-md-8">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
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
                                        <label class="form-label">Nom complet</label>
                                        <input type="text" name="nom" class="form-control" required>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Email</label>
                                        <input type="email" name="email" class="form-control" required>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Rôle</label>
                                        <select name="role" class="form-select" required>
                                            <option value="User">Utilisateur</option>
                                            <option value="Pharmacien">Pharmacien</option>
                                            <option value="Admin">Administrateur</option>
                                        </select>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Mot de passe</label>
                                            <input type="password" name="password" class="form-control" required>
                                            <small class="text-muted">Min. 4 caractères avec 1 majuscule</small>
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Confirmer</label>
                                            <input type="password" name="password_confirm" class="form-control" required>
                                        </div>
                                    </div>

                                    <div class="d-flex gap-2">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="bi bi-check-circle me-2"></i>Créer
                                        </button>
                                        <a href="index.php" class="btn btn-secondary">Annuler</a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
