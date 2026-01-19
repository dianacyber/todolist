
-- Suppression si la base existe déjà
DROP DATABASE IF EXISTS todolist_db;
CREATE DATABASE todolist_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE todolist_db;

-- Table UTILISATEUR
CREATE TABLE UTILISATEUR (
    id_utilisateur INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    motdepasse VARCHAR(255),
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Table LISTE
CREATE TABLE LISTE (
    id_liste INT AUTO_INCREMENT PRIMARY KEY,
    id_utilisateur INT,
    nom_liste VARCHAR(100),
    FOREIGN KEY (id_utilisateur) REFERENCES UTILISATEUR(id_utilisateur) ON DELETE CASCADE
);

-- Table PRIORITE
CREATE TABLE PRIORITE (
    id_priorite INT AUTO_INCREMENT PRIMARY KEY,
    niveau VARCHAR(50),
    description VARCHAR(255)
);

-- Table STATUT_TACHE
CREATE TABLE STATUT_TACHE (
    id_statut INT AUTO_INCREMENT PRIMARY KEY,
    nom_statut VARCHAR(50)
);

-- Table TACHE
CREATE TABLE TACHE (
    id_tache INT AUTO_INCREMENT PRIMARY KEY,
    id_liste INT,
    titre VARCHAR(255),
    description TEXT,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    date_echeance DATETIME,
    id_statut INT,
    id_priorite INT,
    FOREIGN KEY (id_liste) REFERENCES LISTE(id_liste) ON DELETE CASCADE,
    FOREIGN KEY (id_statut) REFERENCES STATUT_TACHE(id_statut),
    FOREIGN KEY (id_priorite) REFERENCES PRIORITE(id_priorite)
);

-- Table CATEGORIE
CREATE TABLE CATEGORIE (
    id_categories INT AUTO_INCREMENT PRIMARY KEY,
    nom_cat VARCHAR(100),
    description_cat VARCHAR(255)
);

-- Table APPARTIENT (relation TACHE - CATEGORIE)
CREATE TABLE APPARTIENT (
    id_tache INT,
    id_categories INT,
    commentaire TEXT,
    date_attribution DATETIME DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_tache, id_categories),
    FOREIGN KEY (id_tache) REFERENCES TACHE(id_tache) ON DELETE CASCADE,
    FOREIGN KEY (id_categories) REFERENCES CATEGORIE(id_categories) ON DELETE CASCADE
);
