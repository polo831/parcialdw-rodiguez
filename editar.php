<?php
include "conexion.php";
$id = $_GET["id"];
$stmt = $pdo->prepare("SELECT * FROM peliculas WHERE id = :id limit 1");
$stmt->execute([":id" => $id]);
$peliculas= $stmt->fetch();

$error = [
    "titulo de pelicula" => "",
    "genero" => "",
    "duracion" => ""
    
];

$datos = [
    "titulo de peliculas" => "",
    "genero" => "",
    "duracion" => ""

];

if($_SERVER["REQUEST_METHOD"] == "POST"){
    
    $datos["titulo de peliculas"] = trim ($_POST["titulo de peliculas"]);
    $datos["genero"] = trim ($_POST["genero"]);
    $datos["duracion"] = trim ($_POST["duracion"]);
    

    if(empty($datos["titulo de peliculas"])){
        $error["titulo de peliculas"] = "titulo de pelicula es requerido";
    } else if (empty($datos["genero"])){
        $error["genero"] = "Ingrese genero";
    } else if (empty($datos["duracion"])){
        $error["duracion"] = "Ingrese duracion";
    
        
    };
    $stmt = $pdo->prepare("UPDATE peliculas SET titulo de peliculas = :titulo de peliculas, genero = :genero, duracion = :duracion,  WHERE id = :id");
    $resultado = $stmt->execute(
        [
            ":titulo de peliculas" => $datos["titulo de peliculas"],
            ":genero" => $datos["genero"],
            ":duracion" => $datos["duracion"],
            ":id" => $id
        ]
    );
    if ($resultado){
        $error['titulo de peliculas']="Película editada correctamente";
    };
};
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Película</title>
</head>
<body>
    <form action="" method= "POST"> 
        
        <label for="titulo de pelicula">Nombre:</label> <br>
        <input type="text" id="titulo de pelicula" name="titulo de pelicula" required><br><br>
        <?=$error["titulo de pelicula"]?> <br>

        <label for="genero">genero:</label> <br>
        <input type="text" id="genero" name="genero" required><br><br>
        <?=$error["genero"]?> <br>

        <label for="duracion">Duración:</label> <br>
        <input type="text" id="duracion" name="duracion" required><br><br>
        <?=$error["duracion"]?> <br>

    

        <input type="submit" value="Editar">
    </form>
<a href="index.php">Volver al inicio</a>
</body>
</html>