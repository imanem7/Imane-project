
<?php

require_once 'functions.php';

$oeuvres = getOeuvres();

$totalOeuvres = countOeuvres();

$nombreFilms = countOeuvresParCategorie('Film');
$nombreLivres = countOeuvresParCategorie('Livre');
$nombrePodcasts = countOeuvresParCategorie('Podcast');
$nombreReflexions = countOeuvresParCategorie('Réflexion');

require 'StorytimeDécouvrir.php';

?>
