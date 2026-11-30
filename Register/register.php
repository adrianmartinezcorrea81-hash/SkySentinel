<!DOCTYPE html>
<html lang="en">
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
        <form class="Formulario-Login" method="POST" action="">
            <input id="usuario" name="usuario" type="text" placeholder="Usuario">
            <input id="correo" name="correo" type="email" placeholder="Correo">
            <input id="contrasena" name="contrasena" type="password" placeholder="Contraseña">
            <button type="submit">Register</button>
            <a href="../Login/login.php" class="boton-registro" >¿Ya tienes cuenta?</a>
        </form>
    </div>
<?php 
    $mensaje = "";

    if ($_SERVER["REQUEST_METHOD"] === "POST") {

        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

        if (
            isset($_POST["usuario"], $_POST["contrasena"]) &&
            trim($_POST["usuario"]) !== "" &&
            $_POST["contrasena"] !== ""
        ) {
            $nombreaInsertar = trim($_POST["usuario"]);
            $idRolInsertar = 1;
            $passwordaInsertar = password_hash($_POST["contrasena"], PASSWORD_DEFAULT);

            try {
                $host = 'localhost';
                $usuario = 'root';
                $password = 'root';
                $bd   = 'SkySentinel';

                $conexion = new mysqli($host, $usuario, $password, $bd);
                $conexion->set_charset("utf8mb4");

                $stmt = $conexion->prepare("INSERT INTO Usuario (NombreUsuario, `Contraseña`, idRol) VALUES (?, ?, ?)");
                $stmt->bind_param("ssi", $nombreaInsertar, $passwordaInsertar, $idRolInsertar);
                $stmt->execute();
                $stmt->close();
                $conexion->close();

                $mensaje = "Insertado correctamente";
            } catch (Exception $e) {
                $mensaje = "<b>Error al insertar:</b> " . $e->getMessage();
            }
        } else {
            $mensaje = "Faltan datos: rellena usuario y contraseña";
        }
    }

    if ($mensaje !== "") {
        echo "<p style=\"background:#fff;color:#000;padding:10px;margin:10px;\">" . $mensaje . "</p>";
    }
?>

</body>
</html>