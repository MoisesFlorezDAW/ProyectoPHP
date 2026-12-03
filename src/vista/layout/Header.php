<?php
defined('RUTABASE') or exit('Acceso no permitido');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($tituloPagina ?? 'CYBEX - Gestión de Auditorías') ?></title>

    <link rel="stylesheet" href="../../assets/css/style.css">
    <?php foreach ($cssExtra ?? [] as $hojaCss): ?>
        <link rel="stylesheet" href="<?= e($hojaCss) ?>">
    <?php endforeach; ?>
    <link rel="icon" href="../../assets/img/logo.png">
</head>
<body>
    <header class="cabecera-principal">
        <div class="cabecera-contenido">
            <a href="index.php?controlador=admin&amp;action=panel" class="marca">
                <img src="../../assets/img/logo.png" alt="Logo CYBEX" height="32">
                <span>CYBEX</span>
            </a>

            <?php if (!empty($nombreUsuario)): ?>
                <nav class="nav-usuario">
                    <span>Hola, <strong><?= e($nombreUsuario) ?></strong></span>
                    <a href="index.php?controlador=admin&amp;action=panel">Panel</a>
                    <a href="index.php?controlador=auth&amp;action=logout">Cerrar sesión</a>
                </nav>
            <?php endif; ?>
        </div>
    </header>

    <main class="contenido-principal">