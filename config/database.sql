-- Base de données : projet

CREATE DATABASE IF NOT EXISTS projet CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE projet;

-- Table users
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  mot_de_passe VARCHAR(255) NOT NULL,
  role ENUM('reclamant','gestionnaire','admin') NOT NULL DEFAULT 'reclamant',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Table categories
CREATE TABLE IF NOT EXISTS categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

-- Table reclamations
CREATE TABLE IF NOT EXISTS reclamations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  categorie_id INT NOT NULL,
  objet VARCHAR(255) NOT NULL,
  description TEXT NOT NULL,
  statut ENUM('En attente','En cours','Acceptée','Fermée') DEFAULT 'En attente',
  date_soumission TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_reclam_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_reclam_cat FOREIGN KEY (categorie_id) REFERENCES categories(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Table pièces jointes
CREATE TABLE IF NOT EXISTS pieces_jointes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  reclamation_id INT NOT NULL,
  fichier VARCHAR(255) NOT NULL,
  CONSTRAINT fk_piece_reclam FOREIGN KEY (reclamation_id) REFERENCES reclamations(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Table commentaires
CREATE TABLE IF NOT EXISTS commentaires (
  id INT AUTO_INCREMENT PRIMARY KEY,
  reclamation_id INT NOT NULL,
  user_id INT NOT NULL,
  message TEXT NOT NULL,
  date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_com_reclam FOREIGN KEY (reclamation_id) REFERENCES reclamations(id) ON DELETE CASCADE,
  CONSTRAINT fk_com_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Table historique des statuts
CREATE TABLE IF NOT EXISTS historique_statuts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  reclamation_id INT NOT NULL,
  ancien_statut VARCHAR(50),
  nouveau_statut VARCHAR(50) NOT NULL,
  date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_hist_reclam FOREIGN KEY (reclamation_id) REFERENCES reclamations(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Données de base
INSERT INTO categories (nom) VALUES 
('Soins'),('Hébergement'),('Hygiène'),('Facturation')
ON DUPLICATE KEY UPDATE nom = VALUES(nom);

INSERT INTO users (nom,email,mot_de_passe,role) VALUES
('Admin Principal','admin@reclamapp.local', SHA2('admin123',256),'admin'),
('Client Test','client@test.local', SHA2('client123',256),'reclamant'),
('Agent Test','agent@test.local', SHA2('agent123',256),'gestionnaire')
ON DUPLICATE KEY UPDATE email = email;


