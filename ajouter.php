<?php

require_once __DIR__ . '/init.php';

$valeurs = [];
$erreurs = [];
$projets = lister_projets();

require __DIR__ . '/vues/en-tete.php';
?>

<h1 class="text-3xl font-bold">Ajouter une tâche</h1>

<?php
require __DIR__ . '/vues/formulaire.php';
require __DIR__ . '/vues/pied.php';