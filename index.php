<?php

    session_start();

    if(isset($_SESSION['usuario'])) {
        header('Location: bienvenido.php');
        exit();
    }


?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login y Registro</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main>
    <div class="contenedor_todo">
        <div class="caja_trasera">
            <div class="caja_trasera-login">
                <h3>¿Ya tienes una cuenta?</h3>
                <p>Inicia sesión para continuar</p>
                <button id="btn__iniciar-sesion">Iniciar Sesión</button>
            </div>

            <div class="caja_trasera-registro">
                <h3>¿Aún no tienes una cuenta?</h3>
                <p>Regístrate para crear una cuenta</p>
                <button id="btn__registrarse">Registrarse</button>
            </div>
        </div>
<!--FORMULARIO DE LOGIN Y REGISTRO-->
        <div class="contenedor_login-registro">
            <!--Login-->
            <form action="php/login_usuario_be.php" method="POST" class="formulario_login">
                <h2>Iniciar Sesión</h2>
                <input type="text" placeholder="Correo Electronico" name="correo">
                <input type="password" placeholder="Contraseña" name="contrasena">
                <button>Entrar</button>
            </form>
            <!--Registro-->
            <form action="php/registro_usuario_be.php" method="POST" class="formulario_registro">
                
                <h2>Registrarse</h2>
                <input type="text" placeholder="Nombre" name ="nombre">
                <input type="text" placeholder="Correo Electronico" name="correo">
                <input type="password" placeholder="Contraseña" name="contrasena">
                <input type="password" placeholder="Confirmar Contraseña">
                <button>Registrarse</button>
            </form>
        </div>
    </div>
    </main>

    <script src="script.js"></script>
</body>
</html>