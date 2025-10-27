<?php
    function ObtenerPilotos($piloto){

    $curl = curl_init(); //inicia la sesión cUR

    curl_setopt_array($curl, array(
            CURLOPT_URL => "https://api.openf1.org/v1/drivers?driver_number=$piloto&session_key=9158", //url a la que se conecta
            CURLOPT_RETURNTRANSFER => true, //devuelve el resultado como una cadena del tipo curl_exec
            CURLOPT_FOLLOWLOCATION => true, //sigue el encabezado que le envíe el servidor
            CURLOPT_ENCODING => "", // permite decodificar la respuesta y puede ser"identity", "deflate", y "gzip", si está vacío recibe todos los disponibles.
            CURLOPT_MAXREDIRS => 10, // Si usamos CURLOPT_FOLLOWLOCATION le dice el máximo de encabezados a seguir
            CURLOPT_TIMEOUT => 30, // Tiempo máximo para ejecutar
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1, // usa la versión declarada
            CURLOPT_CUSTOMREQUEST => "GET", // el tipo de petición, puede ser PUT, POST, GET o Delete dependiendo del servicio
    )); //curl_setopt_array configura las opciones para una transferencia cURL

    $response = curl_exec($curl);// respuesta generada
    $err = curl_error($curl); // muestra errores en caso de existir

    curl_close($curl); // termina la sesión

    if ($err) {
	echo "cURL Error #:" . $err; // mostramos el error
    } else {
            //echo $response; // mostramos la respuesta
            $data = json_decode($response, true); // decodificamos/pasamos la respuesta de JSON y lo ponemos en true por que como es un array hay que decirle si lo que le pasamos es verdad y coincide.
           
            // Procesamos los datos según sea necesario
            foreach ($data as $item) {
                echo "<b>Información del piloto de Formula 1: </b> <br><br>" ;
                echo "<b>Nombre Completo: </b>" . $item['full_name'] . "<br>";
                echo "<b>Nombre: </b>" . $item['first_name'] . "<br>";
                echo "<b>Apellido : </b>" . $item['last_name'] . "<br>";
                echo "<b>Numero del piloto: </b>" . $item['driver_number'] . "<br>";
                echo "<b>País: </b>" . $item['country_code'] . "<br>";
                echo "<b>Acronymo: </b>" . $item['name_acronym'] . "<br>";
                echo "<b>Nombre de transmisión: </b>" . $item['broadcast_name'] . "<br>";
                echo "<b>Equipo: </b>" . $item['team_name'] . "<br>";
                echo "<b>Color del equipo: </b>" . $item['team_colour'] . "<br>";
                echo "<b>Foto url: </b>" . $item['headshot_url'] . "<br>"; //Esto solo es la url que le pasas y para verla tiene que copiar en link en google.
                echo '<a href="' . $item['headshot_url'] . '" target="_blank">
                        <img src="' . $item['headshot_url'] . '" alt="' . $item['full_name'] . '"></a><br>'; 
                        //Esto es para que te muestre la imagen en la informacion del piloto pasandole el link y su nombre completo con la etiqueta img.
                echo "<b>Metting key: </b>" . $item['meeting_key'] . "<br>";
                echo "<b>Session key: </b>" . $item['session_key'] . "<br>";
                echo "-------------------\n <br><br>";
            }
    }
}
ObtenerPilotos(16);
ObtenerPilotos(44);
?>