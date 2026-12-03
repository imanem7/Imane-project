<?php

function get_derniers_articles() {
    $path = __DIR__. '/data/articles.json';
    if (file_exists($path)) {
        $content = file_get_contents($path);
        $articles = json_decode ($content, true);
        return is_array($articles) ? $articles : [];
    }
    else {
        return [];
    }
}
function get_categories() {
    $path = __DIR__. '/data/categories.json';
    if (file_exists($path)) {
        $content = file_get_contents($path);
        $categories = json_decode ($content, true);
        return is_array($categories) ? $categories : [];
    }
    else {
        return [];
    }
}

?>