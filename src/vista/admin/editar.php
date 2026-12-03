<?php
/**
 * @var string $tabla
 * @var string $pk
 * @var array  $registro
 * @var array  $empresas
 * @var array  $auditorias
 * @var array  $vulnerabilidades
 * @var array  $estadosAuditoria
 * @var array  $estadosPlan
 * @var array  $gravedades
 * @var string $nombreUsuario
 */
defined('RUTABASE') or exit('Acceso no permitido');

$idRegistro = $registro[$pk] ?? '';
$tituloPagina = 'Editar ' . $tabla . ' - CYBEX';
$cssExtra     = ['assets/css/administrador.css'];

require __DIR__ . '/../layout/Header.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar <?= e($tabla) ?></title>

    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/administrador.css">
    <link rel="icon" href="assets/img/logo.png">
</head>
<body>
    <section class="gestion-datos">

        <h2>Editar <?= e($tabla) ?> #<?= e($idRegistro) ?></h2>
        <p>
            Hola, <?= e($nombreUsuario) ?> ·
            <a href="index.php?controlador=admin&amp;action=panel#<?= e($tabla) ?>">Volver al panel</a> ·
            <a href="index.php?controlador=auth&amp;action=logout">Cerrar sesión</a>
        </p>

        <div class="formulario-admin">
            <form method="post" action="index.php?controlador=admin&amp;action=actualizar&amp;tabla=<?= e($tabla) ?>">
                <input type="hidden" name="id" value="<?= e($idRegistro) ?>">

                <?php if ($tabla === 'usuarios'): ?>
                    <div class="campo">
                        <label for="editar_nombre">Nombre</label>
                        <input type="text" id="editar_nombre" name="nombre" maxlength="40"
                               value="<?= e($registro['nombre'] ?? '') ?>" required>
                    </div>

                    <div class="campo">
                        <label for="editar_email">Correo</label>
                        <input type="email" id="editar_email" name="email" maxlength="320"
                               value="<?= e($registro['email'] ?? '') ?>" required>
                    </div>

                    <div class="campo">
                        <label for="editar_password">Nueva contraseña (opcional)</label>
                        <input type="password" id="editar_password" name="password"
                               autocomplete="new-password" placeholder="Déjalo en blanco para mantener la actual">
                    </div>

                    <div class="campo">
                        <label for="editar_telefono">Teléfono (opcional)</label>
                        <input type="tel" id="editar_telefono" name="telefono"
                               pattern="[0-9]{7,15}" title="Entre 7 y 15 dígitos"
                               value="<?= e($registro['telefono'] ?? '') ?>">
                    </div>

                    <div class="campo">
                        <label for="editar_rol">Rol</label>
                        <select id="editar_rol" name="rol" required>
                            <option value="usuario" <?= ($registro['rol'] ?? '') === 'usuario' ? 'selected' : '' ?>>Usuario</option>
                            <option value="admin" <?= ($registro['rol'] ?? '') === 'admin' ? 'selected' : '' ?>>Administrador</option>
                        </select>
                    </div>

                <?php elseif ($tabla === 'empresas'): ?>
                    <div class="campo">
                        <label for="editar_nombre_empresa">Empresa</label>
                        <input type="text" id="editar_nombre_empresa" name="nombre_empresa" maxlength="60"
                               value="<?= e($registro['nombre_empresa'] ?? '') ?>" required>
                    </div>

                    <div class="campo">
                        <label for="editar_sector">Sector</label>
                        <input type="text" id="editar_sector" name="sector" maxlength="40"
                               value="<?= e($registro['sector'] ?? '') ?>" required>
                    </div>

                    <div class="campo">
                        <label for="editar_telefono">Teléfono</label>
                        <input type="tel" id="editar_telefono" name="telefono"
                               pattern="[0-9]{7,15}" title="Entre 7 y 15 dígitos"
                               value="<?= e($registro['telefono'] ?? '') ?>" required>
                    </div>

                <?php elseif ($tabla === 'auditorias'): ?>
                    <div class="campo">
                        <label for="editar_id_empresa">Empresa</label>
                        <select id="editar_id_empresa" name="id_empresa" required>
                            <?php foreach ($empresas as $empresa): ?>
                                <option value="<?= e($empresa['id_empresa']) ?>"
                                    <?= (int) ($registro['id_empresa'] ?? 0) === (int) $empresa['id_empresa'] ? 'selected' : '' ?>>
                                    <?= e($empresa['nombre_empresa']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="campo">
                        <label for="editar_fecha">Fecha</label>
                        <input type="date" id="editar_fecha" name="fecha"
                               value="<?= e($registro['fecha'] ?? '') ?>" required>
                    </div>

                    <div class="campo">
                        <label for="editar_estado">Estado</label>
                        <select id="editar_estado" name="estado" required>
                            <?php foreach ($estadosAuditoria as $valor => $texto): ?>
                                <option value="<?= e($valor) ?>"
                                    <?= (int) ($registro['estado'] ?? 0) === (int) $valor ? 'selected' : '' ?>>
                                    <?= e($texto) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                <?php elseif ($tabla === 'vulnerabilidades'): ?>
                    <div class="campo">
                        <label for="editar_id_auditoria">Auditoría</label>
                        <select id="editar_id_auditoria" name="id_auditoria" required>
                            <?php foreach ($auditorias as $auditoria): ?>
                                <option value="<?= e($auditoria['id_auditoria']) ?>"
                                    <?= (int) ($registro['id_auditoria'] ?? 0) === (int) $auditoria['id_auditoria'] ? 'selected' : '' ?>>
                                    <?= e($auditoria['nombre_empresa'] . ' (' . $auditoria['fecha'] . ')') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="campo">
                        <label for="editar_tipo">Tipo</label>
                        <input type="text" id="editar_tipo" name="tipo" maxlength="60"
                               value="<?= e($registro['tipo'] ?? '') ?>" required>
                    </div>

                    <div class="campo">
                        <label for="editar_descripcion">Descripción</label>
                        <input type="text" id="editar_descripcion" name="descripcion" maxlength="80"
                               value="<?= e($registro['descripcion'] ?? '') ?>" required>
                    </div>

                    <div class="campo">
                        <label for="editar_gravedad">Gravedad</label>
                        <select id="editar_gravedad" name="gravedad" required>
                            <?php foreach ($gravedades as $valor => $texto): ?>
                                <option value="<?= e($valor) ?>"
                                    <?= (int) ($registro['gravedad'] ?? 1) === (int) $valor ? 'selected' : '' ?>>
                                    <?= e($texto) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                <?php elseif ($tabla === 'planes'): ?>
                    <div class="campo">
                        <label for="editar_id_vulnerabilidad">Vulnerabilidad</label>
                        <select id="editar_id_vulnerabilidad" name="id_vulnerabilidad" required>
                            <?php foreach ($vulnerabilidades as $vulnerabilidad): ?>
                                <option value="<?= e($vulnerabilidad['id_vulnerabilidad']) ?>"
                                    <?= (int) ($registro['id_vulnerabilidad'] ?? 0) === (int) $vulnerabilidad['id_vulnerabilidad'] ? 'selected' : '' ?>>
                                    <?= e($vulnerabilidad['tipo'] . ' - ' . $vulnerabilidad['nombre_empresa']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="campo">
                        <label for="editar_accion">Acción</label>
                        <input type="text" id="editar_accion" name="accion" maxlength="255"
                               value="<?= e($registro['accion'] ?? '') ?>" required>
                    </div>

                    <div class="campo">
                        <label for="editar_estado">Estado</label>
                        <select id="editar_estado" name="estado" required>
                            <?php foreach ($estadosPlan as $valor => $texto): ?>
                                <option value="<?= e($valor) ?>"
                                    <?= (int) ($registro['estado'] ?? 0) === (int) $valor ? 'selected' : '' ?>>
                                    <?= e($texto) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="campo">
                        <label for="editar_fecha_inicio">Fecha de inicio</label>
                        <input type="date" id="editar_fecha_inicio" name="fecha_inicio"
                               value="<?= e($registro['fecha_inicio'] ?? '') ?>" required>
                    </div>

                    <div class="campo">
                        <label for="editar_fecha_fin">Fecha de fin (opcional)</label>
                        <input type="date" id="editar_fecha_fin" name="fecha_fin"
                               value="<?= e($registro['fecha_fin'] ?? '') ?>">
                    </div>
                <?php endif; ?>

                <div class="acciones-formulario">
                    <button type="submit" class="btn-guardar">Guardar cambios</button>
                    <a class="btn-limpiar" href="index.php?controlador=admin&amp;action=panel#<?= e($tabla) ?>">Cancelar</a>
                </div>
            </form>
        </div>

    </section>
<?php
require __DIR__ . '/../layout/Footer.php';
?>
</body>
</html>