<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/books-style.css">
    <title>Ma bibliothèque</title>
</head>

<body>
    <div class="books-header">

        <div class="logo">
            <img src="https://cdn.jsdelivr.net/npm/lucide-static@1.87.0/icons/library-big.svg" alt="Bibliothèque">
            <h1>Ma bibliothèque</h1>
        </div>

    </div>

       <div class="books-filter">

        <h2>Statistiques de la bibliothèque</h2>

        <div class="books-satatistics">

            <div class="available-books">
                <h3>Livres disponibles</h3>
                <p>
                    <?= countavailableBooks() ?>
                </p>
            </div>

            <div class="category1-books">
                <h3>Romans</h3>
                <p>
                    <?= $filterCategory1 ?>
                </p>
            </div>

            <div class="category2-books">
                <h3>Contes</h3>
                <p>
                    <?= $filterCategory2 ?>
                </p>
            </div>

            <div class="category3-books">
                <h3>Développement personnel</h3>
                <p>
                    <?= $filterCategory3 ?>
                </p>
            </div>

        </div>

    </div>

    <div class="books-list">

        <p> &rarr; Liste des livres publiés après 2000 </p>

        <?php foreach ($books2000 as $book2000) : ?>

        <div class="books-detail">

            <img src="https://cdn.jsdelivr.net/npm/lucide-static@1.87.0/icons/book-open.svg" alt="Livres">

            <div class="books">
                <p class="titre">
                    <?= htmlspecialchars ($book2000 ['titre']) ?>
                </p>
                <span class="auteur">
                    <?= htmlspecialchars ($book2000 ['auteur']) ?> &bull;
                </span>
                <span class="categorie">
                    <?= htmlspecialchars ($book2000 ['categorie']) ?>
                </span>
            </div>

            <span
                class="disponibilite <?php if ($book2000 ['disponibilite'] == true) : ?> vert <?php else : ?> marron <?php endif ; ?>">
                <?php if ($book2000 ['disponibilite'] == true) : ?> &bull; Disponible
                <?php else : ?> &bull; Emprunté
                <?php endif ; ?>
            </span>

        </div>

        <?php endforeach ; ?>

    </div>

</body>

</html>