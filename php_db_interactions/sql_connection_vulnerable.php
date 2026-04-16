<?php

  // Variables necesarias para la conexion
  $server = "localhost";
  $username = "override";
  $password = "override123";
  $database = "Friends";

  // Conexion a la base de datos
  $conn = new mysqli($server, $username, $password, $database);

  // Establecemos la peticion de id de POST a GET
  $id = $_GET['id'];

  // Establecemos el comando que se va a ejecutar en el fondo
  $data = mysqli_query($conn, "select username from users where id = '$id'");

  // Establecemos la respuesta
  $response = mysqli_fetch_array($data);

  // Echo
  echo $response['username'];

?>
