<?php

require_once __DIR__ . "/init.php";


$texte = trim($_GET['texte'] ?? '');
$etat = $_GET['etat'] ?? '';
$lignes = filtrer_taches($texte, $etat);
$resume = resumer_par_etat($lignes);

require_once __DIR__ . "/vues/en-tete.php";
require_once __DIR__ . "/vues/liste.php";
require_once __DIR__ . "/vues/pied.php";
?>
