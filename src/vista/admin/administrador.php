<?php
/**
 * Variables que le pasa AdminController::panel()
 *
 * @var array       $usuarios
 * @var array       $empresas
 * @var array       $auditorias
 * @var array       $vulnerabilidades
 * @var array       $planes
 * @var array       $estadosAuditoria
 * @var array       $estadosPlan
 * @var array       $gravedades
 * @var bool        $puedeVerUsuarios
 * @var string      $nombreUsuario
 * @var string|null $mensaje          (aviso tras crear, editar o eliminar)
 */

defined('RUTABASE') or exit('Acceso no permitido');

$tituloPagina = 'Panel de Administración - CYBEX';
$jsExtra      = ['assets/js/administrador.js'];

require __DIR__ . '/../layout/Header.php';

/**
 * Celda con los botones Editar y Eliminar de una fila.
 *
 * @param string     $tabla  Tabla a la que pertenece la fila (usuarios, empresas...)
 * @param int|string $id     Clave primaria de la fila
 * @param string     $esto   Texto fijo para la confirmación ("esta empresa")
 */
$botonesFila = function (string $tabla, int|string $id, string $esto): void { ?>
                    <td class="acciones-tabla">
                        <a class="btn-editar"
                           href="index.php?controlador=admin&amp;action=editar&amp;tabla=<?= e($tabla) ?>&amp;id=<?= e(urlencode((string) $id)) ?>">Editar</a>

                        <form class="form-eliminar" method="post"
                              action="index.php?controlador=admin&amp;action=eliminar&amp;tabla=<?= e($tabla) ?>"
                              onsubmit="return confirm('¿Seguro que quieres eliminar <?= e($esto) ?>?');">
                            <input type="hidden" name="id" value="<?= e($id) ?>">
                            <button type="submit" class="btn-eliminar">Eliminar</button>
                        </form>
                    </td>
<?php };
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrador</title>

    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/administrador.css">
    <link rel="icon" href="assets/img/logo.png">
</head>
<body>
    <section class="gestion-datos">

    <?php if (!empty($mensaje)): ?>
    <p class="mensaje" role="status"><?= e($mensaje) ?></p>
    <?php endif; ?>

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
    <!-- USUARIOS -->

    <div id="usuarios" class="contenedor-tabla">

        <h3>Usuarios</h3>

        <table>

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Rol</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach($usuarios as $usuario): ?>

                <tr>
                    <td><?= e($usuario['id_usuario']) ?></td>
                    <td><?= e($usuario['nombre']) ?></td>
                    <td><?= e($usuario['email']) ?></td>
                    <td><?= e($usuario['rol']) ?></td>
                    <?php $botonesFila('usuarios', $usuario['id_usuario'], 'este usuario'); ?>
                </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

        <div class="formulario-admin">

            <h4>Nuevo usuario</h4>

            <form method="post" action="index.php?controlador=admin&amp;action=crear&amp;tabla=usuarios">

                <div class="campo">
                    <label for="usuarios_nombre">Nombre</label>
                    <input type="text" id="usuarios_nombre" name="nombre" maxlength="40" required>
                </div>

                <div class="campo">
                    <label for="usuarios_email">Correo</label>
                    <input type="email" id="usuarios_email" name="email" maxlength="320" required>
                </div>

                <div class="campo">
                    <label for="usuarios_password">Contraseña</label>
                    <input type="password" id="usuarios_password" name="password"
                           autocomplete="new-password" required>
                </div>

                <div class="campo">
                    <label for="usuarios_telefono">Teléfono (opcional)</label>
                    <input type="tel" id="usuarios_telefono" name="telefono"
                           pattern="[0-9]{7,15}" title="Entre 7 y 15 dígitos">
                </div>

                <div class="campo">
                    <label for="usuarios_rol">Rol</label>
                    <!-- Los valores deben coincidir con los roles de ACLBD: usuario y admin -->
                    <select id="usuarios_rol" name="rol" required>
                        <option value="usuario">Usuario</option>
                        <option value="admin">Administrador</option>
                    </select>
                </div>

                <div class="acciones-formulario">
                    <button type="submit" class="btn-guardar">Guardar</button>
                    <button type="reset" class="btn-limpiar">Limpiar</button>
                </div>

            </form>

        </div>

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
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach($empresas as $empresa): ?>

                <tr>
                    <td><?= e($empresa['id_empresa']) ?></td>
                    <td><?= e($empresa['nombre_empresa']) ?></td>
                    <td><?= e($empresa['sector']) ?></td>
                    <td><?= e($empresa['telefono']) ?></td>
                    <?php $botonesFila('empresas', $empresa['id_empresa'], 'esta empresa'); ?>
                </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

        <div class="formulario-admin">

            <h4>Nueva empresa</h4>

            <form method="post" action="index.php?controlador=admin&amp;action=crear&amp;tabla=empresas">

                <div class="campo">
                    <label for="empresas_nombre">Empresa</label>
                    <input type="text" id="empresas_nombre" name="nombre_empresa" maxlength="60" required>
                </div>

                <div class="campo">
                    <label for="empresas_sector">Sector</label>
                    <input type="text" id="empresas_sector" name="sector" maxlength="40" required>
                </div>

                <div class="campo">
                    <label for="empresas_telefono">Teléfono</label>
                    <input type="tel" id="empresas_telefono" name="telefono"
                           pattern="[0-9]{7,15}" title="Entre 7 y 15 dígitos" required>
                </div>

                <div class="acciones-formulario">
                    <button type="submit" class="btn-guardar">Guardar</button>
                    <button type="reset" class="btn-limpiar">Limpiar</button>
                </div>

            </form>

        </div>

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
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach($auditorias as $auditoria): ?>

                <tr>
                    <td><?= e($auditoria['id_auditoria']) ?></td>
                    <td><?= e($auditoria['nombre_empresa']) ?></td>
                    <td><?= e($auditoria['fecha']) ?></td>
                    <td><?= e($estadosAuditoria[$auditoria['estado']] ?? $auditoria['estado']) ?></td>
                    <?php $botonesFila('auditorias', $auditoria['id_auditoria'], 'esta auditoría'); ?>
                </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

        <div class="formulario-admin">

            <h4>Nueva auditoría</h4>

            <form method="post" action="index.php?controlador=admin&amp;action=crear&amp;tabla=auditorias">

                <div class="campo">
                    <label for="auditorias_empresa">Empresa</label>
                    <select id="auditorias_empresa" name="id_empresa" required>
                        <option value="">Selecciona una empresa</option>
                        <?php foreach($empresas as $empresa): ?>
                        <option value="<?= e($empresa['id_empresa']) ?>"><?= e($empresa['nombre_empresa']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="campo">
                    <label for="auditorias_fecha">Fecha</label>
                    <input type="date" id="auditorias_fecha" name="fecha" required>
                </div>

                <div class="campo">
                    <label for="auditorias_estado">Estado</label>
                    <select id="auditorias_estado" name="estado" required>
                        <?php foreach($estadosAuditoria as $valor => $texto): ?>
                        <option value="<?= e($valor) ?>"><?= e($texto) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="acciones-formulario">
                    <button type="submit" class="btn-guardar">Guardar</button>
                    <button type="reset" class="btn-limpiar">Limpiar</button>
                </div>

            </form>

        </div>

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
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach($vulnerabilidades as $vulnerabilidad): ?>

                <tr>
                    <td><?= e($vulnerabilidad['id_vulnerabilidad']) ?></td>
                    <td><?= e($vulnerabilidad['nombre_empresa'] . ' (' . $vulnerabilidad['fecha'] . ')') ?></td>
                    <td><?= e($vulnerabilidad['tipo']) ?></td>
                    <td><?= e($gravedades[$vulnerabilidad['gravedad']] ?? $vulnerabilidad['gravedad']) ?></td>
                    <?php $botonesFila('vulnerabilidades', $vulnerabilidad['id_vulnerabilidad'], 'esta vulnerabilidad'); ?>
                </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

        <div class="formulario-admin">

            <h4>Nueva vulnerabilidad</h4>

            <form method="post" action="index.php?controlador=admin&amp;action=crear&amp;tabla=vulnerabilidades">

                <div class="campo">
                    <label for="vulnerabilidades_auditoria">Auditoría</label>
                    <select id="vulnerabilidades_auditoria" name="id_auditoria" required>
                        <option value="">Selecciona una auditoría</option>
                        <?php foreach($auditorias as $auditoria): ?>
                        <option value="<?= e($auditoria['id_auditoria']) ?>"><?= e($auditoria['nombre_empresa'] . ' (' . $auditoria['fecha'] . ')') ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="campo">
                    <label for="vulnerabilidades_tipo">Tipo</label>
                    <input type="text" id="vulnerabilidades_tipo" name="tipo" maxlength="60" required>
                </div>

                <div class="campo">
                    <label for="vulnerabilidades_descripcion">Descripción</label>
                    <input type="text" id="vulnerabilidades_descripcion" name="descripcion" maxlength="80" required>
                </div>

                <div class="campo">
                    <label for="vulnerabilidades_gravedad">Gravedad</label>
                    <select id="vulnerabilidades_gravedad" name="gravedad" required>
                        <?php foreach($gravedades as $valor => $texto): ?>
                        <option value="<?= e($valor) ?>"><?= e($texto) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="acciones-formulario">
                    <button type="submit" class="btn-guardar">Guardar</button>
                    <button type="reset" class="btn-limpiar">Limpiar</button>
                </div>

            </form>

        </div>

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
                    <th>Acciones</th>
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
                    <?php $botonesFila('planes', $plan['id_plan'], 'este plan'); ?>
                </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

        <div class="formulario-admin">

            <h4>Nuevo plan de mitigación</h4>

            <form method="post" action="index.php?controlador=admin&amp;action=crear&amp;tabla=planes">

                <div class="campo">
                    <label for="planes_vulnerabilidad">Vulnerabilidad</label>
                    <select id="planes_vulnerabilidad" name="id_vulnerabilidad" required>
                        <option value="">Selecciona una vulnerabilidad</option>
                        <?php foreach($vulnerabilidades as $vulnerabilidad): ?>
                        <option value="<?= e($vulnerabilidad['id_vulnerabilidad']) ?>"><?= e($vulnerabilidad['tipo'] . ' - ' . $vulnerabilidad['nombre_empresa']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="campo">
                    <label for="planes_accion">Acción</label>
                    <input type="text" id="planes_accion" name="accion" maxlength="255" required>
                </div>

                <div class="campo">
                    <label for="planes_estado">Estado</label>
                    <select id="planes_estado" name="estado" required>
                        <?php foreach($estadosPlan as $valor => $texto): ?>
                        <option value="<?= e($valor) ?>"><?= e($texto) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="campo">
                    <label for="planes_inicio">Fecha de inicio</label>
                    <input type="date" id="planes_inicio" name="fecha_inicio" required>
                </div>

                <div class="campo">
                    <label for="planes_fin">Fecha de fin (opcional)</label>
                    <input type="date" id="planes_fin" name="fecha_fin">
                </div>

                <div class="acciones-formulario">
                    <button type="submit" class="btn-guardar">Guardar</button>
                    <button type="reset" class="btn-limpiar">Limpiar</button>
                </div>

            </form>

        </div>

    </div>

</section>
<?php
require __DIR__ . '/../layout/Footer.php';
?>
<script src="../../assets/js/administrador.js"></script>
</body>
</html>