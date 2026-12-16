-- =====================================================
-- LIVRABLE : Création d'une base de données
-- contenant des tables relationnelles
-- Base de données : blog_n1
-- =====================================================


-- 1. Création de la base de données
CREATE DATABASE IF NOT EXISTS blog_n1
DEFAULT CHARACTER SET utf8mb4
COLLATE utf8mb4_general_ci;


-- 2. Sélection de la base de données
USE blog_n1;


-- 3. Création de la table utilisateurs
CREATE TABLE IF NOT EXISTS utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL
);


-- 4. Création de la table auteurs
CREATE TABLE IF NOT EXISTS auteurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50) NOT NULL,
    image_profil VARCHAR(255) DEFAULT NULL
);


-- 5. Création de la table categories
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    libelle VARCHAR(50) NOT NULL,
    couleur VARCHAR(20) NOT NULL DEFAULT 'bleu'
);


-- 6. Création de la table articles
-- avec deux clés étrangères pour établir les relations
CREATE TABLE IF NOT EXISTS articles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(255) NOT NULL,
    contenu TEXT NOT NULL,
    image VARCHAR(255) DEFAULT NULL,
    date_creation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    categorie_id INT NOT NULL,
    auteur_id INT NOT NULL,

    CONSTRAINT fk_article_categorie
        FOREIGN KEY (categorie_id)
        REFERENCES categories(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_article_auteur
        FOREIGN KEY (auteur_id)
        REFERENCES auteurs(id)
        ON DELETE CASCADE
);
