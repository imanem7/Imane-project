<?php

require_once 'db.php';

$sqlTotal = "SELECT COUNT(*) AS total_livres FROM livres";
$stmtTotal = $pdo->query($sqlTotal);
$totalLivres = $stmtTotal->fetchAll();

$sqlDisponibles = "
    SELECT COUNT(*) AS livres_disponibles
    FROM livres
    WHERE disponible = 1";
$stmtDisponibles = $pdo->query($sqlDisponibles);
$livresDisponibles = $stmtDisponibles->fetchAll();

$sqlNonDisponibles = "
    SELECT COUNT(*) AS livres_non_disponibles
    FROM livres
    WHERE disponible = 0";
$stmtNonDisponibles = $pdo->query($sqlNonDisponibles);
$livresNonDisponibles = $stmtNonDisponibles->fetchAll();

$sqlLivres = "
    SELECT
        livres.*,
        categories.nom_categorie
    FROM livres
    JOIN categories
        ON livres.id_categorie = categories.id_categorie
    ORDER BY livres.id_livre";
$stmtLivres = $pdo->query($sqlLivres);
$livres = $stmtLivres->fetchAll();

require 'index_template.php';

?>
