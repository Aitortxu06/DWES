<?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "practicaaalumnado";

// Crea la conexión
$conn = mysqli_connect($servername, $username, $password, $dbname) or die("Problemas al establecer conexion");
    if ($conn) {
        echo "Conexión exitosa con MySQLi <br>";
    }

$nombre = $_POST['nombre'];
$apellidos = $_POST['apellidos'];
$fecha = $_POST['fecha'];
$curso = $_POST['curso'];
$email = $_POST['email'];
$password = $_POST['password'];


# Introducir deporte $_POST
$insert = mysqli_query(
    $conn,
    "INSERT INTO deporte (nombre, precioHora, fechaCreacion) 
     VALUES ('$nombre', '$precioHora', NOW())"
) or die("Problemas al insertar registros en la tabla deporte: " . mysqli_error($conn));

if ($insert) {
    echo "✅ Registro insertado correctamente.";
}


// Cierra la conexión al finalizar
$conn->close();
?>

<!DOCTYPE html>
<body>
    <footer>
        <a href="../formularioDeporte.html"><br>Volver<br></a>
    </footer>
</body>
</html>
?>