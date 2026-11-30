<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    if (
        isset($_POST["usuario"], $_POST["contrasena"]) &&
        trim($_POST["usuario"]) !== "" &&
        $_POST["contrasena"] !== ""
    ) {
        $nombreInput = trim($_POST["usuario"]);
        $passwordInput = $_POST["contrasena"];

        try {
            $host = 'localhost';
            $usuario = 'root';
            $password = 'root';
            $bd = 'SkySentinel';

            $conexion = new mysqli($host, $usuario, $password, $bd);
            $conexion->set_charset("utf8mb4");

            $stmt = $conexion->prepare("SELECT idUsuario, NombreUsuario, `Contraseña`, idRol FROM Usuario WHERE NombreUsuario = ? LIMIT 1");
            $stmt->bind_param("s", $nombreInput);
            $stmt->execute();
            $stmt->bind_result($idUsuario, $nombreBD, $hashBD, $idRol);
            $existe = $stmt->fetch();

            $stmt->close();
            $conexion->close();

            if ($existe && password_verify($passwordInput, $hashBD)) {
                $_SESSION["idUsuario"] = $idUsuario;
                $_SESSION["NombreUsuario"] = $nombreBD;
                $_SESSION["idRol"] = $idRol;
                if($_SESSION["idRol"]===1){
                    $_SESSION["idRol"]="invitado";
                }
                else{
                    $_SESSION["idRol"]="admin";
                }

                header("Location: ../Pagina Principal/SkySentinel.php");
                exit;
            } else {
                $mensaje = "Usuario o contraseña incorrectos";
            }
        } catch (Throwable $e) {
            $mensaje = "<b>Error:</b> " . $e->getMessage();
        }
    } else {
        $mensaje = "Faltan datos: rellena usuario y contraseña";
    }
}
?>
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
        <form class="Formulario-Login" method="POST" action="login.php">
            <input name="usuario" id="usuario" type="text" placeholder="Usuario">
            <input name="contrasena" id="contrasena" type="password" placeholder="Contraseña">
            <button type="submit">Login</button>
            <a href="../Register/register.php">¿No tienes cuenta?</a>
        </form>

        <?php if ($mensaje !== ""): ?>
            <p style="background:#fff;color:#000;padding:10px;margin:10px 0;"><?php echo $mensaje; ?></p>
        <?php endif; ?>
    </div>
</body>
</html>