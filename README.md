# 🏥 Système de Gestion de Pharmacie

## 📋 Description
Application web complète de gestion de pharmacie avec dashboard interactif, gestion des stocks, alertes automatiques et suivi des ventes.

## ✨ Fonctionnalités

### 📊 Dashboard
- Statistiques en temps réel
- Alertes de rupture de stock
- Alertes d'expiration (30 jours)
- Chiffre d'affaires total
- Actions rapides

### 💊 Gestion des Médicaments
- CRUD complet (Create, Read, Update, Delete)
- Recherche par nom
- Filtrage par catégorie
- Pagination (10 par page)
- Indicateurs de statut visuels

### 📦 Gestion des Stocks
- **Entrées** : Approvisionnement avec fournisseur
- **Sorties** : Retraits avec motif
- Mise à jour automatique du stock

### 🛒 Gestion des Ventes
- Enregistrement simplifié
- Calcul automatique du montant
- Mise à jour automatique du stock
- Historique complet
- Statistiques de CA

## 🛠️ Technologies
- **Backend** : PHP 7.4+
- **Base de données** : MySQL 5.7+
- **Frontend** : HTML5, CSS3, JavaScript ES6
- **Architecture** : MVC (Model-View-Controller)

## 📁 Structure du Projet
```
TP PHP/
├── config/
│   ├── database.php       # Connexion PDO
│   └── schema.sql         # Schéma de la base
├── models/
│   ├── Medicament.php     # Modèle médicaments
│   ├── Entree.php         # Modèle entrées
│   ├── Sortie.php         # Modèle sorties
│   └── Vente.php          # Modèle ventes
├── views/
│   ├── layouts/
│   │   └── header.php     # Navigation
│   ├── medicaments/
│   ├── entrees/
│   ├── sorties/
│   └── ventes/
├── assets/
│   ├── css/
│   │   └── style.css      # Styles responsive
│   └── js/
│       └── main.js        # Interactions
└── index.php              # Dashboard principal
```

## 🚀 Installation

### 1. Configuration de la base de données
```sql
-- Exécuter le fichier config/schema.sql dans phpMyAdmin ou MySQL CLI
mysql -u root -p < config/schema.sql
```

### 2. Configuration de la connexion
Modifier `config/database.php` :
```php
private $host = "localhost";
private $db_name = "pharmacie_db";
private $username = "root";
private $password = "";  // Votre mot de passe MySQL
```

### 3. Démarrage du serveur
```bash
# Avec PHP Built-in Server
php -S localhost:8000

# Ou placez le projet dans htdocs/ (XAMPP/WAMP)
# Accédez via: http://localhost/TP PHP/
```

## 📊 Base de Données

### Tables
1. **medicament** : Stocke les médicaments avec stock et expiration
2. **entree** : Historique des approvisionnements
3. **sortie** : Historique des sorties (pertes, dons, etc.)
4. **vente** : Historique des ventes avec montants

### Relations
- Clés étrangères avec `ON DELETE CASCADE`
- Index sur `categorie`, `date_expiration`, `date`

## 🎨 Interface Utilisateur

### Dashboard
- Cards statistiques animées
- Liste des alertes actives
- Actions rapides (Ajouter, Vente, Entrée, Sortie)

### Listes
- Tables responsives
- Pagination automatique
- Filtres et recherche en temps réel
- Badges de statut colorés

### Formulaires
- Validation côté client et serveur
- Messages d'erreur explicites
- Design moderne et intuitif

## 🔒 Sécurité
- Requêtes préparées PDO (protection SQL Injection)
- Échappement HTML (htmlspecialchars)
- Transactions pour l'intégrité des données
- Validation des entrées utilisateur

## 📈 Améliorations Futures
- [ ] Authentification utilisateur
- [ ] Export PDF/Excel des rapports
- [ ] Graphiques de ventes
- [ ] Notifications email
- [ ] API REST
- [ ] Multi-pharmacies

## 👤 Utilisateurs Cibles
- Pharmaciens
- Gestionnaires de stock
- Responsables de pharmacie

## 📝 License
Projet éducatif - Libre d'utilisation

## 🤝 Contribution
Projet académique - Travaux Pratiques PHP

---
Développé avec ❤️ pour la gestion efficace des pharmacies
