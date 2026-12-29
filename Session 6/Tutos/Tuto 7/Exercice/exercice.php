<?php

require_once 'db.php';

$sql1 = "select articles.id, titre, libelle
from articles
join categories
on articles.categorie_id = categories.id
where libelle = 'UI / UX'";

$stmt1 = $pdo->query($sql1);

$articles1 = $stmt1->fetchAll();

print_r($articles1);

$sql2 = "select *
from articles
where date_creation >= '2022-01-01'";

$stmt2 = $pdo->query($sql2);

$articles2 = $stmt2->fetchAll();

print_r($articles2);

?>