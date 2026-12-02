-- =====================================================================
-- Datos iniciales de prueba
-- Se ejecuta DESPUÉS de cybex.sql (orden alfabético en initdb.d).
-- Si cambias este fichero: docker-compose down -v && docker-compose up -d --build
-- =====================================================================

SET NAMES utf8mb4;

-- ---------------------------------------------------------------------
-- USUARIOS
-- Admin    -> admin@cybex.com   / Admin1234
-- Usuario  -> usuario@cybex.com / Usuario1234
-- (contraseñas guardadas con password_hash(), algoritmo bcrypt)
-- ---------------------------------------------------------------------
INSERT INTO usuarios (nombre, email, password, telefono, rol) VALUES
('Administrador', 'admin@cybex.com',   '$2y$10$ljjRmms1RbOUT3a5xjaQx.rQ5DqDKLsbzuGPBe/wNxXXC75ndlCDu', '600111222', 'admin'),
('Usuario Prueba', 'usuario@cybex.com', '$2y$10$7pdPMnftlS9O78ucFRC8h.gOm3uD1OU8JSw2tWOF4kIB/.2LETPPu', '600333444', 'usuario');

-- ---------------------------------------------------------------------
-- EMPRESAS
-- ---------------------------------------------------------------------
INSERT INTO empresas (nombre_empresa, sector, telefono) VALUES
('TechNova Solutions',   'Tecnología',  '951234567'),
('Banco Mediterráneo',   'Finanzas',    '952345678'),
('Clínica Salud Plus',   'Sanidad',     '953456789'),
('LogiExpress',          'Logística',   '954567890'),
('EduOnline Academy',    'Educación',   '955678901');

-- ---------------------------------------------------------------------
-- AUDITORIAS  (estado: 0 = pendiente, 1 = en curso, 2 = finalizada)
-- ---------------------------------------------------------------------
INSERT INTO auditorias (id_empresa, fecha, estado) VALUES
(1, '2026-09-15', 2),
(1, '2026-11-20', 1),
(2, '2026-10-05', 2),
(3, '2026-11-02', 1),
(4, '2026-12-10', 0),
(5, '2026-10-28', 2);

-- ---------------------------------------------------------------------
-- VULNERABILIDADES  (gravedad: 1 = baja, 2 = media, 3 = alta, 4 = crítica)
-- ---------------------------------------------------------------------
INSERT INTO vulnerabilidades (id_auditoria, tipo, descripcion, gravedad) VALUES
(1, 'Inyección SQL',         'Formulario de login sin consultas preparadas',          4),
(1, 'XSS',                   'Campo de comentarios sin sanitizar',                    3),
(2, 'Contraseñas débiles',   'Política de contraseñas sin requisitos mínimos',        2),
(3, 'Configuración insegura','Panel de administración expuesto a internet',           4),
(3, 'Falta de cifrado',      'Comunicaciones internas sin TLS',                       3),
(4, 'Acceso no autorizado',  'Historiales accesibles sin control de roles',           4),
(4, 'Software desactualizado','Servidor con versión de PHP sin soporte',              2),
(6, 'CSRF',                  'Formularios sin token anti-CSRF',                       2),
(6, 'Exposición de datos',   'Listado de directorios habilitado en el servidor',      1);

-- ---------------------------------------------------------------------
-- PLANES DE MITIGACIÓN (estado: 0 = pendiente, 1 = en curso, 2 = completado)
-- Requiere que exista la tabla planes_mitigacion en cybex.sql
-- ---------------------------------------------------------------------
INSERT INTO planes_mitigacion (id_vulnerabilidad, accion, estado, fecha_inicio, fecha_fin) VALUES
(1, 'Migrar todas las consultas a sentencias preparadas con PDO',   2, '2026-09-20', '2026-09-30'),
(2, 'Escapar la salida con htmlspecialchars y validar la entrada',  2, '2026-09-22', '2026-10-05'),
(3, 'Implantar política de contraseñas y autenticación en dos pasos', 1, '2026-11-25', NULL),
(4, 'Restringir el acceso al panel por VPN y lista de IP',          2, '2026-10-08', '2026-10-15'),
(5, 'Habilitar TLS en todos los servicios internos',                1, '2026-10-20', NULL),
(6, 'Implementar control de acceso basado en roles',                1, '2026-11-05', NULL),
(7, 'Actualizar el servidor a PHP 8.2',                             0, '2026-12-01', NULL),
(8, 'Añadir tokens CSRF a todos los formularios',                   2, '2026-11-01', '2026-11-12'),
(9, 'Desactivar Options Indexes en la configuración de Apache',     2, '2026-11-01', '2026-11-03');