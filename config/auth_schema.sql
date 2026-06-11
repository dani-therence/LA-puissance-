CREATE TABLE IF NOT EXISTS utilisateur (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('Admin', 'User', 'Pharmacien') DEFAULT 'User',
    avatar VARCHAR(255) DEFAULT NULL,
    actif TINYINT(1) DEFAULT 1,
    reset_token VARCHAR(100) DEFAULT NULL,
    reset_token_expiry DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL,
    INDEX idx_email (email),
    INDEX idx_role (role)
);

-- Utilisateurs par défaut (password: Admin123 et User123)
INSERT INTO utilisateur (nom, email, password, role) VALUES
('Administrateur', 'admin@pharmacie.ga', '$2y$10$YwKZPqVVEjCUt5LxQhKIUOaEz/hLRqIvgXhvx2WKxBx8kXkXqKqBG', 'Admin'),
('Pharmacien Principal', 'pharmacien@pharmacie.ga', '$2y$10$8JqHLlK7YlZpPxBqoqQZEOqPTxhZYfQZxGqZ5qQZEOqPTxhZYfQZE', 'Pharmacien'),
('Utilisateur Test', 'user@pharmacie.ga', '$2y$10$8JqHLlK7YlZpPxBqoqQZEOqPTxhZYfQZxGqZ5qQZEOqPTxhZYfQZE', 'User');

-- Ajouter colonne utilisateur_id aux tables existantes
ALTER TABLE entree ADD COLUMN utilisateur_id INT DEFAULT NULL AFTER fournisseur;
ALTER TABLE sortie ADD COLUMN utilisateur_id INT DEFAULT NULL AFTER motif;
ALTER TABLE vente ADD COLUMN utilisateur_id INT DEFAULT NULL AFTER date;

-- Clés étrangères
ALTER TABLE entree ADD FOREIGN KEY (utilisateur_id) REFERENCES utilisateur(id) ON DELETE SET NULL;
ALTER TABLE sortie ADD FOREIGN KEY (utilisateur_id) REFERENCES utilisateur(id) ON DELETE SET NULL;
ALTER TABLE vente ADD FOREIGN KEY (utilisateur_id) REFERENCES utilisateur(id) ON DELETE SET NULL;

-- Table des logs d'activité
CREATE TABLE IF NOT EXISTS log_activite (
    id INT AUTO_INCREMENT PRIMARY KEY,
    utilisateur_id INT NOT NULL,
    action VARCHAR(100) NOT NULL,
    entite VARCHAR(50) NOT NULL,
    entite_id INT DEFAULT NULL,
    details TEXT DEFAULT NULL,
    ip_address VARCHAR(45) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateur(id) ON DELETE CASCADE,
    INDEX idx_utilisateur (utilisateur_id),
    INDEX idx_created (created_at)
);

-- Table des notifications
CREATE TABLE IF NOT EXISTS notification (
    id INT AUTO_INCREMENT PRIMARY KEY,
    utilisateur_id INT NOT NULL,
    titre VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    type ENUM('info', 'success', 'warning', 'error') DEFAULT 'info',
    lu TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateur(id) ON DELETE CASCADE,
    INDEX idx_utilisateur_lu (utilisateur_id, lu)
);
