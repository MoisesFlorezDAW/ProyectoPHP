<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | CYBEX</title>
    <link rel="stylesheet" href="../../assets/css/login.css">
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

    </div>

    <div class="right-panel">

        <form class="login-form" method="post"
              action="index.php?controlador=auth&amp;action=autenticar">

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
        </form>

    </div>

</div>

</body>
</html>