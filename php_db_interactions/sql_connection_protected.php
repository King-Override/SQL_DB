<?php

  // Variables necesarias para la conexión
  $server = "localhost"; // La maquina local
  $username = "override"; // El usuario
  $password = "override123"; // La contraseña
  $database = "Friends"; // La base de datos

  // Establecemos la conexión
  $conn = new mysqli($server, $username, $password, $database); // La conexión - MAQUINA, USUARIO, CONTRASEÑA, BASE DE DATOS

  // Convirtiendo todas las requests de POST a GET -- PROTEGIDA
  $id = mysqli_real_escape_string($conn, $_GET['id']); // POST -> GET

  // TRAZA
  // echo "[+] Los valores introducios son: " . $id . "<br>----------------------------------------------------<br>";

  // Como va a responder la pagina a travez de la url
  $data = mysqli_query($conn, "select username from users where id = $id") or die(mysqli_error($conn)); // Comando en el fondo que se ejecuta en la base de datos SQL // Mata la session cuando ve un error

  // La respuesta que devuelve la pagina
  $response = mysqli_fetch_array($data); // Respuesta de la web

  // Mostrar la respuesta
  // echo $response['username']; // ECHO

  // Respuesta 404
  if(!isset($response['username'])){ # Revisamos el contenido de id
    http_response_code(404); # Codigo de estado 404 cuanto sea incorrecto
  }

?>
