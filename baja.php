<?php
include "conexion.php";
$id = $_GET["id"];
$stmt = $pdo->prepare("SELECT * FROM peliculas WHERE id = :id limit 1");
$stmt->execute([":id" => $id]);
$peliculas= $stmt->fetch();

$stmt = $pdo->prepare("UPDATE peliculas SET estado = 0 WHERE id = :id");
$stmt->execute([":id" => $id]);
echo 'Se elimino logicamente a: '. $peliculas->titulo;
echo '<br><a href="index.php">Regresar al listado</a>';
?>