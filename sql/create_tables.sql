CREATE DATABASE IF NOT EXISTS projet_duo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE projet_duo;

DROP TABLE IF EXISTS tournee;
DROP TABLE IF EXISTS panne;
DROP TABLE IF EXISTS trajet;
DROP TABLE IF EXISTS config_salaire;
DROP TABLE IF EXISTS zone;
DROP TABLE IF EXISTS depot;
DROP TABLE IF EXISTS livreur;
DROP TABLE IF EXISTS moto;

CREATE TABLE moto (
  id INT AUTO_INCREMENT PRIMARY KEY,
  immatriculation VARCHAR(20) NOT NULL UNIQUE,
  versement_minimum DECIMAL(12,2) NOT NULL DEFAULT 0
);

CREATE TABLE livreur (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL
);

CREATE TABLE depot (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL
);

CREATE TABLE zone (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL
);

CREATE TABLE trajet (
  id INT AUTO_INCREMENT PRIMARY KEY,
  depot_id INT NOT NULL,
  zone_id INT NOT NULL,
  distance_km DECIMAL(8,2) NOT NULL,
  UNIQUE (depot_id, zone_id),
  FOREIGN KEY (depot_id) REFERENCES depot(id),
  FOREIGN KEY (zone_id) REFERENCES zone(id)
);

CREATE TABLE tournee (
  id INT AUTO_INCREMENT PRIMARY KEY,
  moto_id INT NOT NULL,
  livreur_id INT NOT NULL,
  trajet_id INT NOT NULL,
  date_debut DATETIME NOT NULL,
  date_fin DATETIME NOT NULL,
  recette DECIMAL(12,2) NOT NULL,
  carburant DECIMAL(12,2) NOT NULL,
  CHECK (date_fin > date_debut),
  FOREIGN KEY (moto_id) REFERENCES moto(id),
  FOREIGN KEY (livreur_id) REFERENCES livreur(id),
  FOREIGN KEY (trajet_id) REFERENCES trajet(id),
  INDEX (date_debut)
);

CREATE TABLE panne (
  id INT AUTO_INCREMENT PRIMARY KEY,
  moto_id INT NOT NULL,
  date_debut DATE NOT NULL,
  date_fin DATE NOT NULL,
  CHECK (date_fin >= date_debut),
  FOREIGN KEY (moto_id) REFERENCES moto(id)
);

CREATE TABLE config_salaire (
  id INT AUTO_INCREMENT PRIMARY KEY,
  date_effet DATE NOT NULL UNIQUE,
  pct_haut DECIMAL(5,2) NOT NULL,  
  pct_bas  DECIMAL(5,2) NOT NULL  
);
