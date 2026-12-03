<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | CYBEX</title>
    <link rel="stylesheet" href="../../assets/css/login.css">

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

        <form class="login-form" method="post"
              action="index.php?controller=auth&amp;action=autenticar">

            <h2>Iniciar Sesión</h2>

            <?php if (!empty($error)): ?>
                <p class="mensaje-error" role="alert"><?= e($error) ?></p>
            <?php endif; ?>

            <div class="input-group">
                <label for="email">Correo Electrónico</label>
                <input type="email" id="email" name="email"
                       placeholder="correo@empresa.com"
                       autocomplete="username" required autofocus>
            </div>

            <div class="input-group">
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password"
                       placeholder="********"
                       autocomplete="current-password" required>
            </div>

            <button type="submit" class="btn-login">
                Acceder
            </button>

            <!-- Registro: aún no existe esta página, descomenta cuando la tengas
            <p class="register-link">
                ¿No tienes cuenta?
                <a href="index.php?controller=auth&amp;action=registro">Registrarse</a>
            </p>
            -->

        </form>

    </div>

</div>

</body>
</html>