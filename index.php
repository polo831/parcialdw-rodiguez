<?php
include "conexion.php";
$stmt = $pdo->query("SELECT * FROM peliculas WHERE estado = 1");
$peliculas = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de películas</title>
</head>
<body>
     <a href="agregar.php">Agregar películas</a>
    <table border="1">
        <thead>
            <tr>
                <th>Título</th>
                <th>Género</th>
                <th>Duración</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (count($peliculas) > 0) {
                foreach($peliculas as $p) {
                    echo '<tr>
                            <td>'.$p->titulo.'</td>
                            <td>'.$p->genero.'</td>
                            <td>'.$p->duracion.'</td>
                            <td>
                                <a href="editar.php?id='.$p->id.'">EDITAR</a>
                                <a href="baja.php?id='.$p->id.'">ELIMINAR</a>
                            </td>
                          </tr>';
                }
            } else {
                echo '<tr>
                        <td colspan="4">No hay películas registradas.</td>
                      </tr>';
            }
            ?>
        </tbody>
    </table>
</body>
</html>