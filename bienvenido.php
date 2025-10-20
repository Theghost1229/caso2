<?php
    session_start();
    if(!isset($_SESSION['usuario'])){
        header('Location: registro.php');
        exit();
    }
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>BIENVENIDO</title>
    </head>
    <body>
        <h1>Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario']); ?>!</h1>
        <p>ola</p>
        <a href="registro.php?accion=logout">CERRAR SESION</a>
    </body>
</html>