<?php

require_once __DIR__ . '/init.php';

$valeurs = [];
$erreurs = [];
$projets = lister_projets();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $valeurs = nettoyer_tache($_POST);
    $erreurs = valider_tache($valeurs);
}

require __DIR__ . '/vues/en-tete.php';
?>

<h1 class="text-3xl font-bold">Ajouter une tâche</h1>

<?php
require __DIR__ . '/vues/formulaire.php';
require __DIR__ . '/vues/pied.php';
