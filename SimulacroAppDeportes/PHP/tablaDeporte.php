<html>
    <head>
        <title>TABLA DEPORTES CON SU PRECIO POR HORA</title>
    </head>
<body>
<?php
// Conexión a la base de datos
$servername = "localhost";
$username = "root";       
$password = "";           
$database = "simulacro_dwes_1"; 

// Crea la conexión
$conn = mysqli_connect($servername, $username, $password, $database) or die("Problemas al establecer conexion");
    if ($conn) {
        echo "Conexión exitosa con MySQLi <br>";
    }
# Creamos el array
    # Aquí, en vuestro proyecto deberíais de recoger los datos con SQL
    $datos = "SELECT nombre, precioHora FROM deporte";
    $resultado = mysqli_query($conn,$datos);

    # Creamos la tabla, sus partes fijas las vamos a escribir directamente
    echo "<table>";
        echo "<tr>";
            echo "<td><b>Nombre</b></td>";
            echo "<td><b>Precio/Hora (€)</b></td>";
        echo "</tr>";

        #Vamos a generar las filas de forma dinámica, dependiendo de los items que haya
        foreach($resultado as $registro ){
            echo "<tr>";
                echo "<td>" . $registro['nombre'] . "</td>";
                echo "<td>" . $registro['precioHora'] . "</td>";
                
            echo "</tr>";
        }
        

    echo "</table>";

// Cerramos la conexión
$conn->close();
?>
</body>
</html>