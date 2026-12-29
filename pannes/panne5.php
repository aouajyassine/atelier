<?php
require_once __DIR__ . '/../init.php';

$taches = lire(
    'SELECT * FROM tache WHERE etat = :etat AND projet_id = 1',
    ['etat' => 'à faire']
);

echo count($taches) . ' tâche(s)';