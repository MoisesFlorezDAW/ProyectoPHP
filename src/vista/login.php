<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | CYBEX</title>
    <link rel="stylesheet" href="../assets/css/login.css">

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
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

        <form class="login-form">

            <h2>Iniciar Sesión</h2>

            <div class="input-group">
                <label>Correo Electrónico</label>
                <input type="email" placeholder="correo@empresa.com">
            </div>

            <div class="input-group">
                <label>Contraseña</label>
                <input type="password" placeholder="********">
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