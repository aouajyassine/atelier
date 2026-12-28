<?php

$servername = "db";
$database = "atelier";
$user = "root";
$password = "atelier";

try{
    $pdo = new PDO("mysql:host=$servername;dbname=$database;charset=utf8mb4",$user,$password);
    
}
catch(PDOException $e) {
    echo "connexion n'est pas reussite " .$e->getMessage();
}
?>