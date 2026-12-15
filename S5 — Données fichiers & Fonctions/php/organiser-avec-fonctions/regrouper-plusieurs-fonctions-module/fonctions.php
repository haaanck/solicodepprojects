<?php

function get_derniers_articles(): array {
    return [
        ['id' => 1, 'titre' => 'Comment structurer ses composants UI', 'resume' => 'Bonnes pratiques UI.', 'id_categorie' => 1],
        ['id' => 2, 'titre' => 'Maîtriser les micro-interactions UX',  'resume' => 'Détails d\'animation.', 'id_categorie' => 2],
    ];
}

function get_categories(): array {
    return [
        ['id' => 1, 'libelle' => 'Développement'],
        ['id' => 2, 'libelle' => 'Design UI/UX'],
    ];
}

function get_libelle_categorie(array $categories, int $id_categorie): string {
    foreach ($categories as $categorie) {
        if ($categorie['id'] === $id_categorie) {
            return $categorie['libelle'];
        }
    }
    return 'Sans catégorie';
}
