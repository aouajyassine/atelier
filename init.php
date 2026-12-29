<?php

session_start();
require_once __DIR__ . "/connexion.php";
require_once __DIR__ . "/fonctions/base.php";
require_once __DIR__ . "/fonctions/taches.php";
require_once __DIR__ . "/fonctions/projets.php";

$taches = taches();
$resume = resumer_par_etat($taches);
require_once __DIR__ . '/fonctions/messages.php';

?>
