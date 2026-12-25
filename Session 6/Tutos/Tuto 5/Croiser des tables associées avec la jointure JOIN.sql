
-- =====================================================
-- TUTO 5 : CROISER DES TABLES ASSOCIEES AVEC JOIN
-- Projet : Blog Personnel N1
-- Objectif : Afficher les articles avec les informations
--            de leurs categories.
-- =====================================================

USE blog_n1;

-- 1. Afficher les articles avec le nom et la couleur
--    de leur categorie.

SELECT
    articles.titre,
    categories.libelle,
    categories.couleur
FROM articles
JOIN categories
    ON articles.categorie_id = categories.id;


-- 2. Utiliser des alias de tables et de colonnes.

SELECT
    a.*,
    c.libelle AS categorie_libelle,
    c.couleur AS categorie_couleur
FROM articles AS a
JOIN categories AS c
    ON a.categorie_id = c.id;


-- 3. Trier les articles du plus récent au plus ancien
--    et limiter le résultat aux 6 premiers articles.

SELECT
    a.*,
    c.libelle AS categorie_libelle,
    c.couleur AS categorie_couleur
FROM articles AS a
JOIN categories AS c
    ON a.categorie_id = c.id
ORDER BY a.date_creation DESC
LIMIT 6;
