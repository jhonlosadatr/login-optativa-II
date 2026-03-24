<?php 
session_start();

if(!isset($_SESSION['usuario'])) {
    header('Location: index.php');
    session_destroy();
    die();
}



?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenido</title>
    <link rel="stylesheet" href="bienvenido.css">
</head>
<body>
    <h1>¡Bienvenido al sistema!</h1>
    <p>Has iniciado sesión correctamente</p>
    <a href="php/cerrar_sesion.php">Cerrar Sesión</a>
</body>
</html>
