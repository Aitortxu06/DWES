<?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "practicaalumnado";

// Crea la conexión
$conn = mysqli_connect($servername, $username, $password, $dbname) or die("Problemas al establecer conexion");
    if ($conn) {
        echo "Conexión exitosa con MySQLi <br>";
    } else {
        die(" Error de conexión con MySQL: " . mysqli_connect_error());
    }

// Recibir datos del formulario
$nombre = $_POST['nombre'];
$apellidos = $_POST['apellidos'];
$fecha = $_POST['fecha_nacimiento'];
$curso = $_POST['curso'];
$email = $_POST['email'];
$contrasena = $_POST['pass'];


# paso 1: hacer un select * from alumnos y contar el numero de filas
# paso 2: si hay menos de 25 alumnos --> insert
# paso 2.1: sino no hacemos el insert, echo mensaje de error


// Paso 1: Comprobar número de alumnos en ese curso
$sql_insert = "SELECT COUNT(*) AS total FROM alumnos WHERE curso = '$curso'";
$result = mysqli_query($conn, $sql_insert);
$filas = mysqli_fetch_assoc($result);

if ($filas['total']>= 25){
     echo "<p style='color:red; font-weight:bold;'> No se pueden matricular mas de 25 alumnos en $curso.</p>";
// Paso 2: Si hay menos de 25 alumnos hacemos el insert
} else {
    $sql_insert = "INSERT INTO alumnos (nombre, apellidos, fecha_nacimiento, curso, email, `pass`) 
     VALUES ('$nombre', '$apellidos', NOW(), '$curso', '$email', '$contrasena')";
        //paso 2.1: sino no hacemos el insert, echo mensaje de error
     $result = mysqli_query($conn, $sql_insert) or die("Problemas al insertar registros en la tabla alumnos: " . mysqli_error($conn));
}

if ($result) {
     echo "<p style='color:green; font-weight:bold;'> Alumno/a registrado correctamente.</p>";
} else {
     echo "<p style='color:red;'> Error al insertar registro: " . mysqli_error($conn) . "</p>";
}


// Cierra la conexión al finalizar
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado de Registro</title>
    <link rel="stylesheet" href="../CSS/formularioAlumnos.css">
</head>
<body>
    <br>
    <a href="/PracticaAlumnado/formularioAlumnos.html" class="boton-lista"> Volver al formulario</a>
    <a href="/PracticaAlumnado/PHP/listaDeAlumnos.php" class="boton-lista"> Ver lista de alumnos</a>
</body>
</html>
