<?php

require __DIR__ . '/connexion.php';

try{
    $pdo ->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
    echo "Connexion réussie";
} catch(PDOException $e) {
    echo "connexion n'est pas reussite " .$e->getMessage();
}
?>