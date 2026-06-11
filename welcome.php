<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenue sur PharmaGest</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #00bfff 0%, #1e90ff 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .welcome-card {
            background: white;
            border-radius: 30px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
            max-width: 1200px;
        }
        
        .welcome-left {
            background: linear-gradient(135deg, #00bfff 0%, #1e90ff 100%);
            color: white;
            padding: 4rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        .brand-title {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .feature-list {
            list-style: none;
            padding: 0;
            margin: 2rem 0;
        }
        
        .feature-list li {
            padding: 1rem 0;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .feature-icon {
            width: 50px;
            height: 50px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }
        
        .welcome-right {
            padding: 4rem;
        }
        
        .btn-action {
            padding: 1rem 2rem;
            border-radius: 15px;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }
        
        .btn-action:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 2rem;
            margin-top: 3rem;
        }
        
        .stat-box {
            text-align: center;
            padding: 1.5rem;
            background: #f8f9fa;
            border-radius: 15px;
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: #00bfff;
        }
        
        .stat-label {
            color: #6c757d;
            margin-top: 0.5rem;
        }
        
        @media (max-width: 991px) {
            .welcome-left {
                padding: 3rem 2rem;
            }
            .welcome-right {
                padding: 3rem 2rem;
            }
            .brand-title {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="welcome-card">
            <div class="row g-0">
                <div class="col-lg-6 welcome-left">
                    <div class="brand-title">
                        <i class="bi bi-heart-pulse-fill"></i>
                        PharmaGest
                    </div>
                    <p class="lead mb-4">
                        Solution professionnelle de gestion de pharmacie
                    </p>
                    
                    <ul class="feature-list">
                        <li>
                            <div class="feature-icon">
                                <i class="bi bi-speedometer2"></i>
                            </div>
                            <div>
                                <strong>Dashboard en Temps Réel</strong><br>
                                <small>Visualisez vos performances instantanément</small>
                            </div>
                        </li>
                        <li>
                            <div class="feature-icon">
                                <i class="bi bi-bell-fill"></i>
                            </div>
                            <div>
                                <strong>Alertes Automatiques</strong><br>
                                <small>Ruptures de stock et expirations</small>
                            </div>
                        </li>
                        <li>
                            <div class="feature-icon">
                                <i class="bi bi-shield-check"></i>
                            </div>
                            <div>
                                <strong>100% Sécurisé</strong><br>
                                <small>Données protégées et cryptées</small>
                            </div>
                        </li>
                        <li>
                            <div class="feature-icon">
                                <i class="bi bi-phone"></i>
                            </div>
                            <div>
                                <strong>Mobile-Friendly</strong><br>
                                <small>Gérez de n'importe où</small>
                            </div>
                        </li>
                    </ul>
                </div>
                
                <div class="col-lg-6 welcome-right">
                    <h2 class="mb-4">Bienvenue !</h2>
                    <p class="text-muted mb-4">
                        Gérez votre pharmacie efficacement avec notre solution complète : 
                        stocks, ventes, alertes et statistiques en temps réel.
                    </p>
                    
                    <div class="d-grid gap-3 mb-4">
                        <a href="auth/login.php" class="btn btn-primary btn-action btn-lg">
                            <i class="bi bi-box-arrow-in-right"></i>
                            Se Connecter
                        </a>
                        <a href="auth/register.php" class="btn btn-outline-primary btn-action btn-lg">
                            <i class="bi bi-person-plus"></i>
                            Créer un Compte
                        </a>
                    </div>
                    
                    <div class="text-center mb-4">
                        <small class="text-muted">
                            <i class="bi bi-shield-check me-1"></i>
                            Aucune carte bancaire requise
                        </small>
                    </div>
                    
                    <div class="stats-grid">
                        <div class="stat-box">
                            <div class="stat-number">500+</div>
                            <div class="stat-label">Pharmacies Clientes</div>
                        </div>
                        <div class="stat-box">
                            <div class="stat-number">50K+</div>
                            <div class="stat-label">Médicaments Gérés</div>
                        </div>
                        <div class="stat-box">
                            <div class="stat-number">99.9%</div>
                            <div class="stat-label">Disponibilité</div>
                        </div>
                        <div class="stat-box">
                            <div class="stat-number">24/7</div>
                            <div class="stat-label">Support Client</div>
                        </div>
                    </div>
                    
                    <div class="mt-4 pt-4 border-top text-center">
                        <p class="mb-2 text-muted">
                            <small>Comptes de démonstration :</small>
                        </p>
                        <small class="d-block text-muted">Admin: admin@pharmacie.ga / Admin123</small>
                        <small class="d-block text-muted">User: user@pharmacie.ga / User123</small>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="text-center mt-4 text-white">
            <small>&copy; 2024 PharmaGest. Tous droits réservés.</small>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
