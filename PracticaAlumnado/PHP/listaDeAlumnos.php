<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>TABLA DE ALUMNOS CON TODOS SUS DATOS PERSONALES</title>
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
    $sql = "SELECT * FROM alumnos ORDER BY curso, apellidos";
    $resultado = mysqli_query($conn,$sql);

    # Creamos la tabla, sus partes fijas las vamos a escribir directamente
    // NO HE CONSEGUIDO HACERLO POR LISTA POR ESO LO HE HECHO POR TABLA EXPLICAMELO EL PROXIMO DIA.
    /*if ($resultado) {
        if (mysqli_num_rows($resultado) > 0) {
            echo "<table border='1'>";
            echo "<tr>
                    <th>Nombre</th>
                    <th>Apellidos</th>
                    <th>Fecha de nacimiento</th>
                    <th>Curso</th>
                    <th>Email</th>
                </tr>";

            while ($fila = mysqli_fetch_assoc($resultado)) {
                echo "<tr>";
                echo "<td>" . $fila['nombre'] . "</td>";
                echo "<td>" . $fila['apellidos'] . "</td>";
                echo "<td>" . $fila['fecha_nacimiento'] . "</td>";
                echo "<td>" . $fila['curso'] . "</td>";
                echo "<td>" . $fila['email'] . "</td>";
                echo "</tr>";
            }

            echo "</table><br>";
        } else {

        echo "<p>No hay alumnos registrados actualmente</p>";
        }
    } else {
        echo "<p style='color:red;'>Error en la consulta: " . mysqli_error($conn) . "</p>";
    }*/
    # Lo voy a hacer por lista para que veas que ya se hacerlo por lista tambien.
    if ($resultado) {
        if (mysqli_num_rows($resultado) > 0) {

            echo "<ul>";

            while ($fila = mysqli_fetch_assoc($resultado)) {
                echo "<li>";
                    echo "<strong>Nombre:</strong> " . $fila['nombre'] . "<br>";
                    echo "<strong>Apellidos:</strong> " . $fila['apellidos'] . "<br>";
                    echo "<strong>Fecha de Nacimiento:</strong> " . $fila['fecha_nacimiento'] . "<br>";
                    echo "<strong>Curso:</strong> " . $fila['curso'] . "<br>";
                    echo "<strong>Email:</strong> " . $fila['email'] . "<br>";
                echo "</li><hr>"; //hr es una linea separadora entre alumnos
            }

            echo "</ul>";
        } else {
            echo "<p>No hay alumnos registrados actualmente</p>";
        }
    } else {
        echo "<p style='color:red;'>Error en la consulta: " . mysqli_error($conn) . "</p>";
    }
// Cerramos la conexión
mysqli_close($conn);
?>
<a href="/PracticaAlumnado/formularioAlumnos.html" class="boton-lista"> Volver al formulario</a>
</body>
</html>


