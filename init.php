<?php

require_once __DIR__ ."/connexion.php";
require_once __DIR__ ."/fonctions/base.php";
require_once __DIR__ ."/fonctions/taches.php";
$taches = taches();
require_once __DIR__ . "/vues/liste.php";

?>