# Découpage du sprint S5

## Mission globale

Créer une page PHP modulaire qui charge une liste d’articles stockée dans un tableau et l’affiche proprement dans la page d’accueil.

## Plan des sous-tâches

| Étape | Action | Fichier cible | Condition de validation |
|:---:|---|---|---|
| 1 | Déclarer le tableau des articles en PHP. | `data/articles.php` | Le fichier contient un tableau `$articles` avec 3 articles valides. |
| 2 | Créer une fonction de formatage d'un article. | `includes/functions.php` | La fonction reçoit un article en paramètre et retourne son HTML correctement formaté. |
| 3 | Inclure les données et afficher les articles avec une boucle `foreach`. | `index.php` | La boucle parcourt les 3 articles sans erreur de syntaxe. |
| 4 | Tester et vérifier l'affichage dans le navigateur. | Navigateur Web | Les 3 articles apparaissent correctement avec leur titre et leur résumé, sans erreur PHP. |

## Ordre et dépendances

1. Préparer les données avant de les traiter.
2. Créer la fonction de formatage après avoir défini la structure des données.
3. Intégrer les données et la fonction dans la page d'accueil.
4. Vérifier le résultat final dans le navigateur.

Chaque étape doit être terminée et validée avant de commencer la suivante.

## Vérification finale

La quatrième sous-tâche est consacrée à la recette visuelle et technique.

**Résultat attendu :** les trois articles s'affichent correctement dans la page d'accueil, avec leur titre et leur résumé, sans message d'erreur PHP.