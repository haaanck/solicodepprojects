# Découpage du sprint S5

## Mission globale

Créer une page PHP modulaire qui charge une liste d'articles stockée dans un tableau et l'affiche proprement dans la page d'accueil.

## Plan de travail

| Étape | Action | Fichier cible | Condition de validation |
| ----- | ------ | ------------- | ----------------------- |
| 1 | Déclarer le tableau d'articles en PHP | `data/articles.php` | Le fichier contient un tableau `$articles` avec 3 entrées valides. |
| 2 | Écrire la fonction de formatage d'un article | `includes/functions.php` | La fonction prend un article en paramètre et renvoie du HTML propre. |
| 3 | Inclure les données et boucler dans la page | `index.php` | La boucle `foreach` parcourt le tableau sans erreur de syntaxe. |
| 4 | Recette visuelle et test dans le navigateur | Navigateur Web | Les 3 articles apparaissent à l'écran avec leur titre et résumé. |

## Ordre et dépendances

Les étapes suivent l'ordre logique de production : les données d'abord (étape 1), puis le traitement (étape 2), puis l'affichage (étape 3), et enfin la vérification (étape 4). Chaque étape est terminée et testée avant de commencer la suivante.

## Étape finale de vérification

Oui : l'étape 4 est dédiée à la recette. J'ouvre la page dans le navigateur et je vérifie que les 3 articles s'affichent avec leur titre et résumé, sans message d'erreur PHP.
