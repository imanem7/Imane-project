<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ma bibliothèque</title>
    <link rel="stylesheet" href="style/style.css">
</head>

<body>

    <header>
        <h1>Ma bibliothèque</h1>
    </header>

    <main>

        <section class="statistiques">
            <h2>Statistiques</h2>

            <div class="statistiques-cartes">

                <div class="stat-card">
                    <h3>Total des livres</h3>
                    <p>
                        <?= $totalLivres[0]['total_livres'] ?>
                    </p>
                </div>

                <div class="stat-card">
                    <h3>Livres disponibles</h3>
                    <p>
                        <?= $livresDisponibles[0]['livres_disponibles'] ?>
                    </p>
                </div>

                <div class="stat-card">
                    <h3>Livres non disponibles</h3>
                    <p>
                        <?= $livresNonDisponibles[0]['livres_non_disponibles'] ?>
                    </p>
                </div>

            </div>
        </section>


        <section class="livres">
            <h2>Notre collection</h2>

            <div class="livres-container">

                <?php foreach ($livres as $livre): ?>

                <div class="livre-card">

                    <h3>
                        <?= htmlspecialchars($livre['titre_livre']) ?>
                    </h3>

                    <p>
                        <strong>Catégorie :</strong>
                        <?= htmlspecialchars($livre['nom_categorie']) ?>
                    </p>

                    <p>
                        <strong>Auteur :</strong>
                        <?= htmlspecialchars($livre['auteur_livre']) ?>
                    </p>

                    <p>
                        <strong>Année :</strong>
                        <?= $livre['annee_publication'] ?>
                    </p>

                    <p>
                        <strong>Prix :</strong>
                        <?= $livre['prix_livre'] ?> DH
                    </p>

                    <?php if ($livre['disponible'] == 1) { ?>

                    <p class="disponible">Disponible</p>

                    <?php } else { ?>

                    <p class="non-disponible">Non disponible</p>

                    <?php } ?>

                </div>

                <?php endforeach; ?>

            </div>
        </section>


    </main>

</body>

</html>