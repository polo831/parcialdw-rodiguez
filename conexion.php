<?php
$dsn = "mysql:host=localhost;dbname=recuperatorio_parcial;charset=UTF8";
$user = "root";
$password = "";
$options = [
    PDO::ATTR_ERRMODE           => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ
];

try{
    $pdo = new PDO($dsn, $user, $password, $options);
}catch(PDOException $e){
    die("Error de conexión: " . $e);
}
?>