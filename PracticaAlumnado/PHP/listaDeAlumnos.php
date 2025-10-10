<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>LISTA DE ALUMNOS CON TODOS SUS DATOS PERSONALES</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
        <h1>Listado del Alumnado de la ESO</h1>
<?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "practicaalumnado";

// Crea la conexión
$conn = mysqli_connect($servername, $username, $password, $dbname) or die("Problemas al establecer conexion");
    if ($conn) {
        echo "Conexión exitosa con MySQLi <br>";
    }

# Creamos el array
    # Aquí, en vuestro proyecto deberíais de recoger los datos con SQL
    $sql = "SELECT nombre, apellidos, fecha, curso, email FROM alumno ORDER BY curso, apellidos";
    $resultado = mysqli_query($conn,$sql);

    # Creamos la lista, sus partes fijas las vamos a escribir directamente
    if (mysqli_num_rows($resultado) > 0){
         echo "<ul class='lista-alumnos'>";
         while($fila = mysqli_fetch_assoc($resultado)) {
            echo "<li>";
            echo "<strong>{$fila['nombre']} {$fila['apellidos']}</strong><br>";
            echo "Fecha de nacimiento: {$fila['fecha']}<br>";
            echo "Curso: {$fila['curso']}<br>";
            echo "Email: {$fila['email']}<br>";
            echo "</li>";
        }
        echo "</ul>";
    } else {

        echo "<p>No hay alumnos registrados actualmente</p>";
    }

// Cerramos la conexión
mysqli_close($conn);
?>
<a href="/PracticaAlumnado/formularioAlumnos.html" class="boton-lista"> Volver al formulario</a>
</body>
</html>


