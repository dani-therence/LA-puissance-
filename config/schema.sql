CREATE DATABASE IF NOT EXISTS pharmacie_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE pharmacie_db;

CREATE TABLE IF NOT EXISTS medicament (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    categorie VARCHAR(50) NOT NULL,
    stock_actuel INT NOT NULL DEFAULT 0,
    seuil_min INT NOT NULL DEFAULT 10,
    date_expiration DATE NOT NULL,
    prix DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_categorie (categorie),
    INDEX idx_expiration (date_expiration)
);

CREATE TABLE IF NOT EXISTS entree (
    id INT AUTO_INCREMENT PRIMARY KEY,
    medicament_id INT NOT NULL,
    quantite INT NOT NULL,
    date DATE NOT NULL,
    fournisseur VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (medicament_id) REFERENCES medicament(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS sortie (
    id INT AUTO_INCREMENT PRIMARY KEY,
    medicament_id INT NOT NULL,
    quantite INT NOT NULL,
    date DATE NOT NULL,
    motif VARCHAR(200) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (medicament_id) REFERENCES medicament(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS vente (
    id INT AUTO_INCREMENT PRIMARY KEY,
    medicament_id INT NOT NULL,
    quantite INT NOT NULL,
    montant DECIMAL(10,2) NOT NULL,
    date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (medicament_id) REFERENCES medicament(id) ON DELETE CASCADE,
    INDEX idx_date (date)
);

-- Données de test
INSERT INTO medicament (nom, categorie, stock_actuel, seuil_min, date_expiration, prix) VALUES
('Paracétamol 500mg', 'Analgésique', 150, 20, '2025-12-31', 2.50),
('Ibuprofène 400mg', 'Anti-inflammatoire', 8, 15, '2025-06-30', 3.80),
('Amoxicilline 1g', 'Antibiotique', 45, 10, '2024-03-15', 8.50),
('Aspirine 100mg', 'Antiagrégant', 200, 25, '2026-01-20', 1.90),
('Oméprazole 20mg', 'Antiulcéreux', 12, 15, '2025-08-10', 5.20);
