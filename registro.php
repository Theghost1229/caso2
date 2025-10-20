<?php 
    define('USUARIO_VALIDO', 'usuario');
    define('CONTRASENA_VALIDA', '1234567');
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    function actualizarSesion($usuario) {
        $_SESSION['usuario'] = $usuario;
    }

    function destruirSesionYCookie() {
        session_unset();
        session_destroy();
        if (isset($_COOKIE['recuerdame'])) {
            setcookie('recuerdame', '', time() - 3600, '/');
        }
    }
    function cookieValida() {
        return isset($_COOKIE['recuerdame']);
    }
    if (isset($_GET['accion']) && $_GET['accion'] === 'logout') {
        destruirSesionYCookie();
        header('Location: registro.php');
        exit();
    }
    if (isset($_SESSION['usuario'])) {
        header('Location: bienvenido.php');
        exit();
    }
    if (cookieValida()) {
        $usuario = $_COOKIE['recuerdame'];
        actualizarSesion($usuario);
        header('Location: bienvenido.php');
        exit();
    }
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $usuario = $_POST['usuario'] ?? '';
        $contrasena = $_POST['contrasena'] ?? '';
        if ($usuario === USUARIO_VALIDO && $contrasena === CONTRASENA_VALIDA) {
            actualizarSesion($usuario);
            if (isset($_POST['recuerdame'])) {
                setcookie('recuerdame', $usuario, time() + (86400 * 30), "/");
            }
            header('Location: bienvenido.php');
            exit();
        } else {
            header('Location: error.php');
            exit();
        }
    }
?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <title> Iniciar sesión </title>
    </head>
    <body>
        <h2>Acceso</h2>
        <form action="registro.php" method="POST">
            <p>
                <label for="usuario">Usuario:</label>
                <input type="text" name="usuario" id="usuario" required>
            </p>
            <p>
                <label for="password">Contraseña:</label>
                <input type="password" name="contrasena" id="contrasena" required>
            </p>
            <p>
                <input type="checkbox" name="recuerdame" id="recuerdame" value="1">
                <label for="recuerdame">Recuerdame</label>
            </p>
            <p>
                <input type="submit" value="ingresar">
            </p>
        </form>
    </body>
</html>