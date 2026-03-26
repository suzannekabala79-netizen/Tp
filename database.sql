CREATE DATABASE IF NOT EXISTS gestion_entreprise CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE gestion_entreprise;

DROP TABLE IF EXISTS commandes;
DROP TABLE IF EXISTS sorties;
DROP TABLE IF EXISTS entrees;
DROP TABLE IF EXISTS produits;

CREATE TABLE produits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(150) NOT NULL UNIQUE,
    stock INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE entrees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    produit_id INT NOT NULL,
    quantite INT NOT NULL,
    date_operation DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_entrees_produit FOREIGN KEY (produit_id) REFERENCES produits(id)
);

CREATE TABLE sorties (
    id INT AUTO_INCREMENT PRIMARY KEY,
    produit_id INT NOT NULL,
    quantite INT NOT NULL,
    date_operation DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_sorties_produit FOREIGN KEY (produit_id) REFERENCES produits(id)
);

CREATE TABLE commandes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    produit_id INT NOT NULL,
    quantite INT NOT NULL,
    date_operation DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_commandes_produit FOREIGN KEY (produit_id) REFERENCES produits(id)
);

INSERT INTO produits (nom, stock) VALUES
('Riz 25kg', 120),
('Huile 5L', 75),
('Sucre 50kg', 40);

INSERT INTO entrees (produit_id, quantite, date_operation) VALUES
(1, 50, '2026-03-20'),
(2, 25, '2026-03-21'),
(3, 15, '2026-03-22');

INSERT INTO sorties (produit_id, quantite, date_operation) VALUES
(1, 10, '2026-03-23'),
(2, 5, '2026-03-23'),
(3, 3, '2026-03-24');

INSERT INTO commandes (produit_id, quantite, date_operation) VALUES
(1, 20, '2026-03-24'),
(2, 10, '2026-03-24'),
(3, 6, '2026-03-25');
