<?php

require_once 'fonctions.php';

$articles = get_derniers_articles();

echo count($articles) . " articles récupérés\n";
