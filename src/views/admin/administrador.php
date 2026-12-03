<?php
/**
 * Variables que le pasa AdminController::panel()
 *
 * @var array  $usuarios
 * @var array  $empresas
 * @var array  $auditorias
 * @var array  $vulnerabilidades
 * @var array  $planes
 * @var array  $estadosAuditoria
 * @var array  $estadosPlan
 * @var array  $gravedades
 * @var bool   $puedeVerUsuarios
 * @var string $nombreUsuario
 */
defined('RUTABASE') or exit('Acceso no permitido');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrador</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="../../assets/css/administrador.css">–
</head>
<body>
    <section class="gestion-datos">

    <h2>Administración CYBEX</h2>

    <p>
        Hola, <?= e($nombreUsuario) ?> ·
        <a href="index.php?controller=auth&amp;action=logout">Cerrar sesión</a>
    </p>

    <div class="botones-tablas">

        <?php if ($puedeVerUsuarios): ?>
        <button onclick="mostrarTabla('usuarios')">
            Usuarios
        </button>
        <?php endif; ?>

        <button onclick="mostrarTabla('empresas')">
            Empresas
        </button>

        <button onclick="mostrarTabla('auditorias')">
            Auditorías
        </button>

        <button onclick="mostrarTabla('vulnerabilidades')">
            Vulnerabilidades
        </button>

        <button onclick="mostrarTabla('planes')">
            Planes
        </button>

    </div>

   <?php if ($puedeVerUsuarios): ?>
<div id="usuarios" class="contenedor-tabla">

    <h3>Usuarios</h3>

    <div class="formulario-admin">

        <form method="post">

            <div class="campo">
                <label for="id_usuario">ID</label>
                <input
                    type="number"
                    id="id_usuario"
                    name="id_usuario"
                    readonly
                >
            </div>

            <div class="campo">
                <label for="nombre">Nombre</label>
                <input
                    type="text"
                    id="nombre"
                    name="nombre"
                >
            </div>

            <div class="campo">
                <label for="correo">Correo</label>
                <input
                    type="email"
                    id="correo"
                    name="correo"
                >
            </div>

            <div class="campo">
                <label for="rol">Rol</label>

                <select
                    id="rol"
                    name="rol"
                >
                    <option value="admin">
                        Administrador
                    </option>

                    <option value="cliente">
                        Cliente
                    </option>
                </select>

            </div>

            <div class="acciones-formulario">

                <button
                    type="button"
                    class="btn-guardar"
                >
                    Guardar
                </button>

                <button
                    type="button"
                    class="btn-editar"
                >
                    Editar
                </button>

                <button
                    type="button"
                    class="btn-eliminar"
                >
                    Eliminar
                </button>

                <button
                    type="reset"
                    class="btn-limpiar"
                >
                    Limpiar
                </button>

            </div>

        </form>

    </div>

    <table>

        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Rol</th>
            </tr>
        </thead>

        <tbody>

            <?php foreach($usuarios as $usuario): ?>

            <tr>

                <td>
                    <?= e($usuario['id_usuario']) ?>
                </td>

                <td>
                    <?= e($usuario['nombre']) ?>
                </td>

                <td>
                    <?= e($usuario['email']) ?>
                </td>

                <td>
                    <?= e($usuario['rol']) ?>
                </td>

            </tr>

            <?php endforeach; ?>

        </tbody>

    </table>

</div>
<?php endif; ?>

    <!-- EMPRESAS -->

    <div id="empresas" class="contenedor-tabla oculto">
        
        <h3>Empresas</h3>

        <table>

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Empresa</th>
                    <th>Sector</th>
                    <th>Teléfono</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach($empresas as $empresa): ?>

                <tr>
                    <td><?= e($empresa['id_empresa']) ?></td>
                    <td><?= e($empresa['nombre_empresa']) ?></td>
                    <td><?= e($empresa['sector']) ?></td>
                    <td><?= e($empresa['telefono']) ?></td>
                </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    </div>

    <!-- AUDITORIAS -->

    <div id="auditorias" class="contenedor-tabla oculto">

        <h3>Auditorías</h3>

        <table>

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Empresa</th>
                    <th>Fecha</th>
                    <th>Estado</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach($auditorias as $auditoria): ?>

                <tr>
                    <td><?= e($auditoria['id_auditoria']) ?></td>
                    <td><?= e($auditoria['nombre_empresa']) ?></td>
                    <td><?= e($auditoria['fecha']) ?></td>
                    <td><?= e($estadosAuditoria[$auditoria['estado']] ?? $auditoria['estado']) ?></td>
                </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    </div>

    <!-- VULNERABILIDADES -->

    <div id="vulnerabilidades" class="contenedor-tabla oculto">

        <h3>Vulnerabilidades</h3>

        <table>

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Auditoría</th>
                    <th>Tipo</th>
                    <th>Gravedad</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach($vulnerabilidades as $vulnerabilidad): ?>

                <tr>
                    <td><?= e($vulnerabilidad['id_vulnerabilidad']) ?></td>
                    <td><?= e($vulnerabilidad['nombre_empresa'] . ' (' . $vulnerabilidad['fecha'] . ')') ?></td>
                    <td><?= e($vulnerabilidad['tipo']) ?></td>
                    <td><?= e($gravedades[$vulnerabilidad['gravedad']] ?? $vulnerabilidad['gravedad']) ?></td>
                </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    </div>

    <!-- PLANES -->

    <div id="planes" class="contenedor-tabla oculto">

        <h3>Planes de Mitigación</h3>

        <table>

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Vulnerabilidad</th>
                    <th>Acción</th>
                    <th>Estado</th>
                    <th>Inicio</th>
                    <th>Fin</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach($planes as $plan): ?>

                <tr>
                    <td><?= e($plan['id_plan']) ?></td>
                    <td><?= e($plan['vulnerabilidad']) ?></td>
                    <td><?= e($plan['accion']) ?></td>
                    <td><?= e($estadosPlan[$plan['estado']] ?? $plan['estado']) ?></td>
                    <td><?= e($plan['fecha_inicio']) ?></td>
                    <td><?= e($plan['fecha_fin'] ?? '—') ?></td>
                </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    </div>

</section>
<script src="assets/js/administrador.js"></script>
</body>
</html>