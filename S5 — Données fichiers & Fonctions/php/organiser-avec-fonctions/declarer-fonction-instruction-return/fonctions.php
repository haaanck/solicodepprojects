<?php

function get_derniers_articles(): array {
    return [
        ['id' => 1, 'titre' => 'Comment structurer ses composants UI', 'id_categorie' => 1],
        ['id' => 2, 'titre' => 'Maîtriser les micro-interactions UX',  'id_categorie' => 2],
    ];
}

function get_categories(): array {
    return [
        ['id' => 1, 'libelle' => 'Développement'],
        ['id' => 2, 'libelle' => 'Design UI/UX'],
    ];
}
