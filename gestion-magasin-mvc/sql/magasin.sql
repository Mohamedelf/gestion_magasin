CREATE DATABASE IF NOT EXISTS gestion_magasin CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE gestion_magasin;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS lignes_vente;
DROP TABLE IF EXISTS ventes;
DROP TABLE IF EXISTS stocks;
DROP TABLE IF EXISTS produits;
DROP TABLE IF EXISTS clients;
DROP TABLE IF EXISTS utilisateurs;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    role ENUM('admin', 'vendeur', 'fournisseur') NOT NULL,
    telephone VARCHAR(30) DEFAULT NULL,
    adresse VARCHAR(255) DEFAULT NULL,
    actif TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE clients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(120) DEFAULT NULL,
    telephone VARCHAR(30) DEFAULT NULL,
    adresse VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE produits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(120) NOT NULL,
    description TEXT DEFAULT NULL,
    categorie VARCHAR(80) NOT NULL,
    prix_achat DECIMAL(10,2) NOT NULL DEFAULT 0,
    prix_vente DECIMAL(10,2) NOT NULL,
    image VARCHAR(255) DEFAULT NULL,
    fournisseur_id INT NOT NULL,
    actif TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_produit_fournisseur FOREIGN KEY (fournisseur_id) REFERENCES utilisateurs(id)
) ENGINE=InnoDB;

CREATE TABLE stocks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    produit_id INT NOT NULL UNIQUE,
    quantite INT NOT NULL DEFAULT 0,
    seuil_alerte INT NOT NULL DEFAULT 5,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_stock_produit FOREIGN KEY (produit_id) REFERENCES produits(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE ventes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    vendeur_id INT NOT NULL,
    client_id INT DEFAULT NULL,
    date_vente DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    montant_total DECIMAL(10,2) NOT NULL DEFAULT 0,
    statut ENUM('validee', 'annulee') NOT NULL DEFAULT 'validee',
    CONSTRAINT fk_vente_vendeur FOREIGN KEY (vendeur_id) REFERENCES utilisateurs(id),
    CONSTRAINT fk_vente_client FOREIGN KEY (client_id) REFERENCES clients(id)
) ENGINE=InnoDB;

CREATE TABLE lignes_vente (
    id INT AUTO_INCREMENT PRIMARY KEY,
    vente_id INT NOT NULL,
    produit_id INT NOT NULL,
    quantite INT NOT NULL,
    prix_unitaire DECIMAL(10,2) NOT NULL,
    sous_total DECIMAL(10,2) NOT NULL,
    CONSTRAINT fk_ligne_vente FOREIGN KEY (vente_id) REFERENCES ventes(id) ON DELETE CASCADE,
    CONSTRAINT fk_ligne_produit FOREIGN KEY (produit_id) REFERENCES produits(id)
) ENGINE=InnoDB;

CREATE INDEX idx_produit_nom ON produits(nom);
CREATE INDEX idx_produit_categorie ON produits(categorie);
CREATE INDEX idx_produit_fournisseur ON produits(fournisseur_id);
CREATE INDEX idx_vente_date ON ventes(date_vente);

INSERT INTO utilisateurs (id, nom, email, mot_de_passe, role, telephone, adresse, actif) VALUES
(1, 'Admin Principal', 'admin@example.com', '$2y$12$HUuzLsliZu6MgRn87SmXTOncek4VcqyrfK2p6WeR9/YX1f4NKXGPO', 'admin', '0600000001', 'Casablanca', 1),
(2, 'Vendeur Caisse', 'vendeur@example.com', '$2y$12$odQ3TZ8r6f3fZQ/1OSn65.HRMCNVuoja/2/GppmKq2UOZ0wJ7OM22', 'vendeur', '0600000002', 'Casablanca', 1),
(3, 'Fournisseur Tech', 'fournisseur@example.com', '$2y$12$rDZC/52dQzHLsJ1ZlYeMzuQkusH4F3Oa.CIO8WibFcYryqIsKnC9y', 'fournisseur', '0600000003', 'Rabat', 1);

INSERT INTO clients (id, nom, email, telephone, adresse) VALUES
(1, 'Client Comptoir', NULL, NULL, NULL),
(2, 'Fatima Zahra', 'fatima@example.com', '0611111111', 'Rabat');

INSERT INTO produits (id, nom, description, categorie, prix_achat, prix_vente, image, fournisseur_id, actif) VALUES
(1, 'Ordinateur Portable HP', 'Laptop bureautique 15 pouces', 'Informatique', 5200.00, 6400.00, NULL, 3, 1),
(2, 'Souris Sans Fil Logitech', 'Souris ergonomique avec nano-récepteur', 'Accessoires', 70.00, 120.00, NULL, 3, 1),
(3, 'Clavier Mécanique', 'Clavier RGB compact 87 touches', 'Accessoires', 260.00, 430.00, NULL, 3, 1),
(4, 'Écran 24 pouces', 'Moniteur Full HD IPS', 'Moniteurs', 980.00, 1350.00, NULL, 3, 1),
(5, 'Imprimante Jet d''Encre', 'Imprimante couleur multifonction', 'Bureautique', 780.00, 1090.00, NULL, 3, 1);

INSERT INTO stocks (produit_id, quantite, seuil_alerte) VALUES
(1, 8, 3),
(2, 18, 5),
(3, 4, 5),
(4, 6, 2),
(5, 2, 3);

INSERT INTO ventes (id, vendeur_id, client_id, date_vente, montant_total, statut) VALUES
(1, 2, 2, NOW(), 670.00, 'validee');

INSERT INTO lignes_vente (vente_id, produit_id, quantite, prix_unitaire, sous_total) VALUES
(1, 2, 2, 120.00, 240.00),
(1, 3, 1, 430.00, 430.00);
