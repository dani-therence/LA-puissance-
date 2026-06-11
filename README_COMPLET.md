# 🏥 Système de Gestion de Pharmacie - Version Complète

## 📋 Description
Application web professionnelle de gestion de pharmacie avec **authentification sécurisée**, gestion des rôles, dashboard interactif avec Chart.js, alertes automatiques et suivi des ventes en temps réel.

## ✨ Fonctionnalités Principales

### 🔐 Authentification & Sécurité
- ✅ **Login/Logout sécurisé** avec sessions PHP
- ✅ **Gestion des rôles** : Admin, Pharmacien, User
- ✅ **Protection des pages** avec @login_required
- ✅ **Réinitialisation de mot de passe** par email
- ✅ **Validation stricte** : Min 4 caractères + 1 majuscule
- ✅ **Confirmation du mot de passe** à l'inscription
- ✅ **Hashage bcrypt** pour les mots de passe

### 👥 Gestion des Utilisateurs (Admin)
- CRUD complet des utilisateurs
- Attribution des rôles
- Activation/désactivation des comptes
- Logs d'activité détaillés

### 📊 Dashboard Moderne
- **Statistiques en temps réel** : stocks, ventes, alertes
- **Graphiques dynamiques Chart.js** : courbes de ventes, répartition par catégories
- **Filtres interactifs** : par date, catégorie, utilisateur
- **KPIs sur la page d'accueil**
- **Design responsive Bootstrap 5**

### 💊 Gestion des Médicaments
- CRUD complet (Create, Read, Update, Delete)
- **Barre de recherche** en temps réel
- **Filtrage par catégorie**
- **Pagination** (10 par page)
- Indicateurs de statut visuels
- Alertes de rupture/expiration

### 📦 Gestion des Stocks
- **Entrées** : Approvisionnement avec fournisseur + traçabilité
- **Sorties** : Retraits avec motif + vérification stock
- Mise à jour automatique du stock
- Historique complet

### 🛒 Gestion des Ventes
- Enregistrement simplifié
- **Calcul automatique du montant**
- Mise à jour automatique du stock
- Historique complet avec CA
- Graphiques de performance

### 🔔 Notifications
- **Messages flash** (succès, erreur, avertissement) avec Bootstrap
- **Notifications par email** (réinitialisation mot de passe)
- Alertes en temps réel sur le dashboard

## 🛠️ Technologies

### Backend
- **PHP 7.4+** avec architecture MVC
- **MySQL 5.7+** avec relations et contraintes
- **PDO** pour requêtes préparées (sécurité SQL Injection)
- **Sessions PHP** pour l'authentification

### Frontend
- **HTML5 / CSS3** sémantique
- **Bootstrap 5.3** pour design responsive
- **Bootstrap Icons** pour iconographie
- **Chart.js 4.4** pour graphiques dynamiques
- **JavaScript ES6** pour interactions

## 📁 Structure Complète
```
TP PHP/
├── config/
│   ├── database.php          # Connexion PDO
│   ├── auth.php              # Helper authentification
│   ├── schema.sql            # Schéma base (médicaments, stocks, ventes)
│   └── auth_schema.sql       # Schéma authentification (users, logs, notifs)
├── models/
│   ├── Medicament.php        # Modèle médicaments + alertes
│   ├── Entree.php            # Modèle entrées stock
│   ├── Sortie.php            # Modèle sorties stock
│   ├── Vente.php             # Modèle ventes + stats
│   └── Utilisateur.php       # Modèle users + auth
├── views/
│   ├── layouts/
│   │   ├── navbar.php        # Navigation Bootstrap
│   │   └── sidebar.php       # Menu latéral avec contrôle rôles
│   ├── medicaments/          # CRUD médicaments
│   ├── entrees/              # Gestion entrées
│   ├── sorties/              # Gestion sorties
│   ├── ventes/               # Gestion ventes
│   └── utilisateurs/         # Gestion users (Admin only)
├── auth/
│   ├── login.php             # Page connexion
│   ├── register.php          # Inscription avec validation
│   ├── logout.php            # Déconnexion
│   ├── forgot-password.php   # Demande reset
│   └── reset-password.php    # Reset avec token
├── assets/
│   ├── css/
│   │   └── dashboard.css     # Styles Bootstrap personnalisés
│   └── js/
│       └── main.js           # Interactions JS
├── install.php               # Installation automatique
└── index.php                 # Dashboard principal
```

## 🚀 Installation Rapide

### 1. Prérequis
- PHP 7.4 ou supérieur
- MySQL 5.7 ou supérieur
- Serveur web (Apache/Nginx) ou PHP Built-in Server

### 2. Installation Automatique
```bash
# Accédez à l'URL :
http://localhost/TP PHP/install.php
```

L'installateur va :
- ✅ Créer la base de données `pharmacie_db`
- ✅ Créer toutes les tables avec relations
- ✅ Insérer les données de test
- ✅ Créer 3 comptes utilisateurs

### 3. Connexion
```
Admin:      admin@pharmacie.ga / Admin123
Pharmacien: pharmacien@pharmacie.ga / User123
User:       user@pharmacie.ga / User123
```

### 4. Configuration Email (Optionnel)
Pour la réinitialisation de mot de passe, configurez PHP mail() ou SMTP dans `config/auth.php`

## 📊 Base de Données

### Tables Principales
1. **medicament** : Médicaments avec stock, prix, expiration
2. **entree** : Historique des approvisionnements + traçabilité
3. **sortie** : Historique des sorties + motifs
4. **vente** : Historique des ventes + montants

### Tables Authentification
5. **utilisateur** : Users avec rôles, hash password, tokens reset
6. **log_activite** : Logs détaillés des actions (audit trail)
7. **notification** : Système de notifications internes

### Relations & Index
- Clés étrangères avec `ON DELETE CASCADE`
- Index sur email, role, date, categorie
- Contraintes d'intégrité référentielle

## 🎨 Interface Utilisateur

### Design Responsive (Mobile-First)
- ✅ Adapté pour **Gabon : usage mobile dominant**
- ✅ Menu hamburger sur mobile
- ✅ Tables scrollables
- ✅ Cartes empilables
- ✅ Formulaires tactiles optimisés

### Thème Moderne
- Gradient violet/bleu
- Cartes avec ombres et animations
- Icons Bootstrap cohérentes
- Alerts colorées contextuelles

## 🔒 Sécurité Renforcée

### Protection des Données
- ✅ **Requêtes préparées PDO** (SQL Injection)
- ✅ **Échappement HTML** (XSS)
- ✅ **Password hashing bcrypt**
- ✅ **Tokens CSRF** recommandés
- ✅ **Validation côté serveur ET client**

### Contrôle d'Accès
- ✅ Middleware @login_required
- ✅ Vérification des rôles par page
- ✅ Sessions sécurisées
- ✅ Tokens expirables (reset password)

### Audit
- Logs d'activité avec IP
- Traçabilité complète
- Historique des modifications

## 📱 Fonctionnalités Mobile

- Barre de recherche sticky
- Swipe sur les tables
- Touch-friendly buttons (48x48px min)
- Chargement optimisé
- Offline-ready (progressive)

## 📈 Statistiques & Rapports

### Dashboard
- Total médicaments
- Stock global
- Alertes actives
- Chiffre d'affaires total

### Graphiques Chart.js
- Ventes 7 derniers jours (ligne)
- Répartition par catégorie (donut)
- Évolution du stock (future)

### Filtres
- Par date
- Par catégorie
- Par utilisateur
- Export PDF/Excel (futur)

## 🔔 Système de Notifications

### Messages Flash Bootstrap
```php
Auth::setFlash('success', 'Opération réussie');
Auth::setFlash('error', 'Une erreur est survenue');
Auth::setFlash('warning', 'Attention !');
```

### Emails Automatiques
- Réinitialisation de mot de passe
- Alertes de stock (futur)
- Confirmations de commande (futur)

## 👨‍💻 Rôles & Permissions

| Fonctionnalité | User | Pharmacien | Admin |
|----------------|------|------------|-------|
| Dashboard | ✅ | ✅ | ✅ |
| Voir médicaments | ✅ | ✅ | ✅ |
| Créer médicament | ❌ | ✅ | ✅ |
| Ventes | ✅ | ✅ | ✅ |
| Entrées/Sorties | ❌ | ✅ | ✅ |
| Gestion users | ❌ | ❌ | ✅ |
| Logs système | ❌ | ❌ | ✅ |

## 🌍 Contexte Gabon

### Adaptations Locales
- Devise : **FCFA** (franc CFA)
- Mobile-first design
- Connexions intermittentes gérées
- Langues : Français (extensible)

## 📝 TODO / Améliorations Futures
- [ ] Export PDF/Excel des rapports
- [ ] Graphiques avancés (stock par catégorie)
- [ ] Notifications push navigateur
- [ ] Mode hors-ligne (PWA)
- [ ] API REST pour mobile app
- [ ] Multi-pharmacies
- [ ] QR Code pour médicaments
- [ ] Gestion des fournisseurs
- [ ] Commandes automatiques
- [ ] Intégration paiement mobile (Orange Money, etc.)

## 🤝 Support

Pour toute question :
- Documentation inline dans le code
- Commentaires explicatifs
- Structure MVC claire

## 📜 License
Projet éducatif - Libre d'utilisation

---
Développé avec ❤️ pour la digitalisation des pharmacies au Gabon
