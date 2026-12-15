
<?php

function getProjects() {
    $path = __DIR__ . '/data/portfolio.json';

    if (file_exists($path)) {
        $content = file_get_contents($path);
        $projects = json_decode($content, true);

        return is_array($projects) ? $projects : [];
    } else {
        return [];
    }
}

?>