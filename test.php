<?php
require_once __DIR__ .'/fonctions/base.php';
require_once __DIR__ . '/connexion.php';
require_once __DIR__ . '/init.php';

// $projet = lire('SELECT id, nom FROM projet');
// $nom = "Fontaine de Fès";
// $projet = lire(
//     'SELECT * FROM projet WHERE nom = :nom',
//     ['nom' => $nom]
// );

// echo "<pre>";
// var_dump($projet);
// print_r($projet);
// echo "</pre>";
echo count(taches()) . ' tâches';

?>





