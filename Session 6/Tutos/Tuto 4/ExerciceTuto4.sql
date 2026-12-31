-- =====================================================
-- EXERCICE : GESTION D'UNE BIBLIOTHEQUE
-- =====================================================


-- PARTIE 1 : CREATION DE LA BASE DE DONNEES

-- 1. Créer une base de données nommée bibliotheque.

CREATE DATABASE IF NOT EXISTS bibliotheque
DEFAULT CHARACTER SET utf8mb4
COLLATE utf8mb4_general_ci;

USE bibliotheque;


-- PARTIE 2 : CREATION DES TABLES

-- 2. Créer les deux tables suivantes :
-- Table categories et table livres.

CREATE TABLE IF NOT EXISTS categories (
    id_categorie INT PRIMARY KEY AUTO_INCREMENT,
    nom_categorie VARCHAR(50) NOT NULL,
    description_categorie VARCHAR(100)
);

CREATE TABLE IF NOT EXISTS livres (
    id_livre INT PRIMARY KEY AUTO_INCREMENT,
    titre_livre VARCHAR(100) NOT NULL,
    auteur_livre VARCHAR(100) NOT NULL,
    annee_publication INT,
    prix_livre DECIMAL(6,2),
    disponible BOOLEAN,
    id_categorie INT
);


-- 3. Définir une relation entre les deux tables
-- à l’aide d’une clé étrangère.

ALTER TABLE livres
ADD FOREIGN KEY (id_categorie)
REFERENCES categories(id_categorie);


-- PARTIE 3 : INSERTION DES DONNEES

-- 4. Insérer les données fournies dans les deux tables.

-- Table categories

INSERT INTO categories (nom_categorie, description_categorie)
VALUES
('Informatique', 'Livres sur la programmation'),
('Roman', 'Romans et littérature'),
('Science', 'Livres scientifiques');


-- Table livres

INSERT INTO livres (titre_livre, auteur_livre, annee_publication, prix_livre, disponible, id_categorie)
VALUES
('PHP pour débutants', 'Jean Martin', 2022, 120, TRUE, 1),
('Apprendre SQL', 'Sara Ali', 2023, 150, TRUE, 1),
('Le Petit Prince', 'Antoine de Saint-Exupéry', 1943, 80, TRUE, 2),
('Les Misérables', 'Victor Hugo', 1862, 100, FALSE, 2),
('L''univers', 'Marc Dupont', 2021, 200, TRUE, 3),
('JavaScript moderne', 'Paul Bernard', 2024, 180, FALSE, 1),
('La science du vivant', 'Nadia Karim', 2020, 130, TRUE, 3);


-- PARTIE 4 : REQUETES SELECT SIMPLES

-- 5. Afficher tous les livres.

SELECT *
FROM livres;


-- 6. Afficher uniquement les titres et les auteurs des livres.

SELECT titre_livre, auteur_livre
FROM livres;


-- 7. Afficher les livres dont le prix est supérieur à 120 DH.

SELECT *
FROM livres
WHERE prix_livre > 120;


-- 8. Afficher les livres disponibles.

SELECT *
FROM livres
WHERE disponible = 1;


-- 9. Afficher les livres publiés après l’année 2020.

SELECT *
FROM livres
WHERE annee_publication > 2020;


-- 10. Afficher les livres dont le prix est compris entre 100 et 180 DH.

SELECT *
FROM livres
WHERE prix_livre BETWEEN 100 AND 180;


-- 11. Afficher les livres dont le titre contient le mot « JavaScript ».

SELECT *
FROM livres
WHERE titre_livre LIKE '%JavaScript%';


-- 12. Afficher les livres classés par prix décroissant.

SELECT *
FROM livres
ORDER BY prix_livre DESC;


-- 13. Afficher les trois livres les plus chers.

SELECT *
FROM livres
ORDER BY prix_livre DESC
LIMIT 3;


-- 14. Afficher le nombre total de livres.

SELECT COUNT(*) AS nombre_total_livres
FROM livres;


-- 15. Afficher le prix moyen des livres.

SELECT ROUND(AVG(prix_livre), 2) AS prix_moyen_livres
FROM livres;


-- 16. Afficher le prix le plus élevé parmi les livres.

SELECT MAX(prix_livre) AS prix_max_livres
FROM livres;


-- 17. Afficher le livre le plus cher par catégorie.

SELECT
    id_categorie,
    MAX(prix_livre) AS prix_plus_cher
FROM livres
GROUP BY id_categorie;


-- 18. Afficher le nombre de livres disponibles.

SELECT COUNT(*) AS livres_disponibles
FROM livres
WHERE disponible = 1;


-- 19. Afficher le nombre de livres pour chaque catégorie.

SELECT
    id_categorie,
    COUNT(*) AS livres_par_categorie
FROM livres
GROUP BY id_categorie;

-- 20. Afficher les catégories qui possèdent plus de deux livres.

SELECT 
    id_categorie,
    COUNT(*) AS Nombre_livres
FROM livres
GROUP BY id_categorie
HAVING COUNT(*) > 2;


-- PARTIE 5 : REQUETES SELECT AVEC JOINTURE

-- 21. Afficher le titre de chaque livre avec le nom de sa catégorie.

SELECT
    livres.titre_livre,
    categories.nom_categorie
FROM livres
JOIN categories
    ON livres.id_categorie = categories.id_categorie;


-- 22. Afficher les livres appartenant à la catégorie « Informatique ».

SELECT
    categories.nom_categorie,
    livres.titre_livre
FROM livres
JOIN categories
    ON livres.id_categorie = categories.id_categorie
WHERE categories.nom_categorie = 'Informatique';


-- 23.	Afficher les livres disponibles avec le nom de leur catégorie.

SELECT titre_livre, nom_categorie
FROM livres
JOIN categories 
    ON categories.id_categorie = livres.id_categorie
WHERE disponible = 1;

-- 24.	Afficher le titre, l’auteur et le nom de la catégorie des livres publiés après 2020.

SELECT titre_livre, auteur_livre, nom_categorie
FROM livres
JOIN categories 
    ON categories.id_categorie = livres.id_categorie
WHERE annee_publication > 2020;

-- 25.	Afficher les catégories (nom) qui possèdent plus de deux livres.

SELECT nom_categorie, COUNT(*) AS nombre_livres
FROM livres
JOIN categories 
    ON categories.id_categorie = livres.id_categorie
GROUP BY nom_categorie
HAVING nombre_livres > 2;



