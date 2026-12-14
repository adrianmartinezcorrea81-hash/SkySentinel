<?php 
    session_start();
    //Para que se mande en formato json 
    header('Content-Type: application/json');

    $conexion=new mysqli("localhost","root","","SkySentinel");
    $conexion->set_charset("utf8");

    if($_SERVER['REQUEST_METHOD'==='POST']){
        //Nos guardamos el contenido del mensaje y el nombre del usuario que lo ha mandado 
        $texto=trim($_POST["mensaje"] ?? "")
        $usuario=$_SESSION["NombreUsuario"];

        //Si el texto tiene contenido lo guardamos en la base de datos
        if($texto!==""){
            $stmt = $conexion->prepare("INSERT INTO chat_mensajes (usuario, mensaje) VALUES (?, ?)");
            $stmt->bind_param("ss", $usuario, $texto);
            $stmt->execute();            
        }
        echo json_encode(['ok' => true]);
        exit;        
    }
    //Si no es post devolvemos los ultimos 30 mensajes
    $resultado=$conexion->query("SELECT usuario, mensaje, DATE_FORMAT(fecha, '%H:%i:%s') AS hora FROM chat_mensajes ORDER BY id DESC LIMIT 30")
    $mensajes=[];
    while ($fila = $resultado->fetch_assoc()) {
        $mensajes[] = $fila;
    }

    echo json_encode(array_reverse($mensajes));

?>
