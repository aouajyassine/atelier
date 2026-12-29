<?php
require_once __DIR__ . '/../init.php';

foreach (taches() as $taches) {
    echo e($taches['titre']) . '<br>';
}