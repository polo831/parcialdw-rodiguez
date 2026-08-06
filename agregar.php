<?php
include "conexion.php";
$error = [
    ":titulo" => "",
    ":genero" => "",
    ":duracion" => ""
];
$datos = [
    ":titulo" => "",
    ":genero" => "",
    ":duracion" => "" 
];
if($_SERVER["REQUEST_METHOD"] == "POST"){
    
    $datos["titulo"] = trim ($_POST["titulo"]);
    $datos["genero"] = trim ($_POST["genero"]);
    $datos["duracion"] = trim ($_POST["duracion"]);

    if(empty($datos["titulo"])){
        $error["titulo"] = "Ingrese pelicula";
    } else if (empty($datos["genero"])){
        $error["genero"] = "genero";
    } else if (empty($datos["duracion"])){
        $error["duracion"] = "ingrese duracion";
    } else {
        $stmt = $pdo->prepare("INSERT INTO peliculas (titulo, genero, duracion, estado) VALUES (:titulo, :genero, :duracion, 1)");
        $resultado = $stmt->execute(
            [
                ":titulo" => $datos["titulo"],
                ":genero" => $datos["genero"],
                ":duracion" => $datos["duracion"]
            ]
        );
        if ($resultado){
            $error['titulo'] = "Película registrada correctamente";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Pelicula</title>
</head>
<body>
    <form action="" method="POST"> 
        
        <label for="titulo"> peliculas:</label> <br>
        <input type="text" id="titulo" name="titulo"><br><br>
        <?= isset($error["titulo"]) ? $error["titulo"] : "" ?> <br>

        <label for="genero">genero:</label> <br>
        <input type="text" id="genero" name="genero"><br><br>
        <?= isset($error["genero"]) ? $error["genero"] : "" ?> <br>

        <label for="duracion">duracion:</label> <br>
        <input type="text" id="duracion" name="duracion"><br><br>
        <?= isset($error["duracion"]) ? $error["duracion"] : "" ?> <br>

        <input type="submit" value="Agregar">
    </form>
<a href="index.php">Volver al inicio</a>
</body>
</html>