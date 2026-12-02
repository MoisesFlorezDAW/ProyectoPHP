<?php

include_once(dirname(__FILE__) . "/../../cabecera.php");

$error = "";
if (isset($_POST["login"])) {
    $nick = isset($_POST["usuario"]) && is_string($_POST["usuario"]) ? mb_trim($_POST["usuario"]) : "";
    $contrasenia = isset($_POST["contrasenia"]) && is_string($_POST["contrasenia"]) ? $_POST["contrasenia"] : "";
    if ($acl->esValido($nick, $contrasenia)) {
        $cod = $acl->getCodUsuario($nick);
        $acceso->registrarUsuario($nick, $acl->getNombre($cod), $acl->getPermisos($cod));
        header("Location: /index.php");
        exit;
    }
    $error = "Usuario o contraseña incorrectos";
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | CYBEX</title>
    <link rel="stylesheet" href="../assets/css/login.css">
</head>
<body>

<div class="login-container">

    <div class="left-panel">
        <h1>CYBEX</h1>

        <p>
            Protegemos tu empresa mediante auditorías,
            análisis de vulnerabilidades y planes
            personalizados de ciberseguridad.
        </p>

        <i class="fa-solid fa-shield-halved"></i>
    </div>

    <div class="right-panel">
          <form class="login-form" method="post">

            <h2>Iniciar Sesión</h2>

            <div class="input-group">
                <label>Correo Electrónico</label>
                <input type="email" placeholder="correo@empresa.com" id="usuario">
            </div>

            <div class="input-group">
                <label>Contraseña</label>
                <input type="password" placeholder="********" id="contrasenia">
            </div>

            <button type="submit" class="btn-login">
                Acceder
            </button>

            <p class="register-link">
                ¿No tienes cuenta?
                <a href="registro.php">Registrarse</a>
            </p>
        </form>
    </div>
</div>

</body>
</html>
