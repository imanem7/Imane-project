
<?php

function getOeuvres() {
    $path = __DIR__ . '/data/découvrir.json';

    if (file_exists($path)) {
        $content = file_get_contents($path);
        $oeuvres = json_decode($content, true);

        return is_array($oeuvres) ? $oeuvres : [];
    } else {
        return [];
    }
}


function countOeuvres() {
    $oeuvres = getOeuvres();

    return count($oeuvres);
}

function countOeuvresParCategorie($categorie) {
    $oeuvres = getOeuvres();
    $nombre = 0;

    foreach ($oeuvres as $oeuvre) {
        if ($oeuvre['category'] == $categorie) {
            $nombre++;
        }
    }

    return $nombre;
}


?>