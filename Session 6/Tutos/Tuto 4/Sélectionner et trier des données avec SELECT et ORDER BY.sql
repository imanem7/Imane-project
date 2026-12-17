-- =====================================================
-- Sélectionner et trier des données avec SELECT et ORDER BY
-- =====================================================

-- Sélectionner la base de données
USE blog_n1;


-- 1. Sélectionner toutes les colonnes de la table articles
SELECT *
FROM articles;


-- 2. Sélectionner uniquement les colonnes nécessaires
SELECT id, titre, date_creation, image, categorie_id
FROM articles;


-- 3. Trier les articles du plus récent au plus ancien
SELECT id, titre, date_creation, image, categorie_id
FROM articles
ORDER BY date_creation DESC;


-- 4. Limiter le résultat aux 6 premiers articles
SELECT id, titre, date_creation, image, categorie_id
FROM articles
ORDER BY date_creation DESC
LIMIT 6;
