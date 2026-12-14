# Veille technologique : Bases de données et MySQL
- **Auteur :** [Votre Prénom et Nom]
- **Session de réalisation :** S5
- **Session préparée :** S6 — Persistance des données et MySQL
- **Lien public de la slide :** [Coller ici votre URL Google Slides en mode Lecteur]

## Synthèse de ma veille technologique
- **Définition en une phrase :** Une base de données relationnelle range les données dans des tables reliées par des clés.
- **MySQL :** un système de gestion de bases de données relationnelles.
- **SQL :** le langage pour créer, lire, modifier et supprimer les données.
- **PDO :** l'interface PHP pour se connecter à la base ; les requêtes préparées protègent des injections SQL.
- **Par rapport au JSON :** la base gère les relations, les recherches et les accès simultanés.

## Texte de la diapositive
1. Le problème : un fichier JSON devient difficile à gérer quand les données grandissent.
2. La solution : des tables (ARTICLE, CATEGORIE) reliées par des clés.
3. Exemple : `SELECT titre_article FROM article;`
4. En S6 : PHP se connectera à MySQL avec PDO.
