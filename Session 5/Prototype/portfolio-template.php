
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/style.css">
    <title>Portfolio</title>
</head>

<body>

    <header>
        <div class="logo">Mon♡Portfolio</div>

        <nav class="nav-bar">
            <a href="#">Accueil</a>
            <a href="#projets">Projets</a>
            <a href="#contact">Contact</a>
        </nav>
    </header>

    <section class="mes-projets-intro">
        <h1>Bienvenue sur mon portfolio</h1>
        <p>
            Étudiante en développement web, je découvre et explore le monde de la programmation.
            À travers mes projets, je développe mes compétences et transforme mes idées en expériences web.
        </p>
        <a href="#projets">Découvrir mes projets</a>
    </section>

    <section class="mes-projets" id="projets">
        <h2>Mes projets</h2>

        <div class="mes-projets-detail">

            <?php foreach ($projects as $project): ?>

                <div class="carte-projet">

                    <img src="<?= htmlspecialchars($project['image']) ?>" alt="<?= htmlspecialchars($project['title']) ?>">

                    <a href="index.php?id=<?= htmlspecialchars($project['id']) ?>">
                        <h3><?= htmlspecialchars($project['title']) ?></h3>
                    </a>

                    <p><?= htmlspecialchars($project['description']) ?></p>

                    <p><?= htmlspecialchars(implode(" - ", $project['technologies'])) ?></p>

                    <div class="carte-projet-footer">

                        <span class="category <?php if ($project['category'] == 'Web'): ?>blue<?php elseif ($project['category'] == 'JavaScript'): ?>rose<?php else: ?>violet<?php endif; ?>">
                            <?= htmlspecialchars($project['category']) ?>
                        </span>

                        <span class="status <?php if ($project['status'] == 'Terminé'): ?>vert<?php else: ?>rouge<?php endif; ?>">
                            <?= htmlspecialchars($project['status']) ?>
                        </span>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>
    </section>

    <footer id="contact">
        <h3>Contactez-moi</h3>
        <p>Vous avez un projet en tête ? N'hésitez pas à me contacter !</p>
        <a href="mailto:contact@example.com">Me contacter</a>
        <span>© 2026 Mon Portfolio - Tous droits réservés</span>
    </footer>

</body>
</html>
