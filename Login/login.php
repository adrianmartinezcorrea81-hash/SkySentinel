<!DOCTYPE html>
<html lang="en">
    <?php
    $conex
    ?>
<head>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=VT323&display=swap" rel="stylesheet">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/login.css">

    <title>Login</title>
</head>
<body>
    <header>
        <img class="logo" alt="Logo1" src="../imagenes/logosinfondo.png">
        <p class="efecto-terminal">Sentinel <span class="efecto-terminal apagado">beta  </span></p>
        <p class="efecto-terminal espaciado">Funcionando Correctamente</p>
    </header>
    <div class="Tarjeta-Login">
        <div class="logo-texto">
            <img class="logo2" alt="Logo2" src="../imagenes/logosinfondo.png">
            <h2 class="efecto-terminal Login">SkySentinel</h2>
        </div>
        <form class="Formulario-Login">
            <input type="text" placeholder="Usuario">
            <input type="password" placeholder="Contraseña">
            <button  type="submit">Login</button>
            <a href="../Register/register.php" class="boton-registro" >¿No tienes cuenta?</a>        
        </form>
    </div>  
</body>
</html>
