-- =====================================================================
-- Script de inicialización para MariaDB
-- Se ejecuta automáticamente la primera vez que arranca el contenedor
-- (con el volumen vacío), dentro de la BD definida en MARIADB_DATABASE.
-- =====================================================================

SET NAMES utf8mb4;

-- ---------------------------------------------------------------------
-- USUARIOS (sistema de login)
-- ---------------------------------------------------------------------
CREATE TABLE usuarios (
    id_usuario  INT          NOT NULL AUTO_INCREMENT,
    nombre      VARCHAR(40)  NOT NULL,
    email       VARCHAR(320) NOT NULL,
    password    VARCHAR(255) NOT NULL,               -- hash de password_hash()
    telefono VARCHAR(15) NULL,
    rol         VARCHAR(40)  NOT NULL DEFAULT 'usuario',
    borrado TINYINT(1) NOT NULL DEFAULT 0,
    CONSTRAINT pk_usuarios PRIMARY KEY (id_usuario), 
    CONSTRAINT uq_usuarios_email UNIQUE (email),     -- no se repiten emails (se usa para el login)
    CONSTRAINT ck_usuarios_email
        CHECK (email REGEXP '^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+[.][a-zA-Z]{2,}$'),
    CONSTRAINT ck_usuarios_telefono
        CHECK (telefono REGEXP '^[0-9]{7,15}$')
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------------------
-- EMPRESAS
-- ---------------------------------------------------------------------
CREATE TABLE empresas (
    id_empresa      INT          NOT NULL AUTO_INCREMENT,
    nombre_empresa  VARCHAR(60)  NOT NULL,
    sector          VARCHAR(40)  NOT NULL,
    telefono        VARCHAR(15)  NOT NULL,
    CONSTRAINT pk_empresas PRIMARY KEY (id_empresa),
    CONSTRAINT ck_empresas_telefono
        CHECK (telefono REGEXP '^[0-9]{7,15}$')
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------------------
-- AUDITORIAS
-- Al borrar una empresa se borran también sus auditorías (CASCADE).
-- ---------------------------------------------------------------------
CREATE TABLE auditorias (
    id_auditoria  INT   NOT NULL AUTO_INCREMENT,
    id_empresa    INT   NOT NULL,
    fecha         DATE  NOT NULL,
    estado        INT   NOT NULL DEFAULT 0,
    CONSTRAINT pk_auditorias PRIMARY KEY (id_auditoria),
    CONSTRAINT fk_auditorias_empresa FOREIGN KEY (id_empresa)
        REFERENCES empresas (id_empresa)
        ON UPDATE CASCADE
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------------------
-- VULNERABILIDADES
-- Al borrar una auditoría se borran también sus vulnerabilidades (CASCADE).
-- ---------------------------------------------------------------------
CREATE TABLE vulnerabilidades (
    id_vulnerabilidad  INT          NOT NULL AUTO_INCREMENT,
    id_auditoria       INT          NOT NULL,
    tipo               VARCHAR(60)  NOT NULL,
    descripcion        VARCHAR(80)  NOT NULL,
    gravedad           INT          NOT NULL DEFAULT 0,
    CONSTRAINT pk_vulnerabilidades PRIMARY KEY (id_vulnerabilidad),
    CONSTRAINT fk_vulnerabilidades_auditoria FOREIGN KEY (id_auditoria)
        REFERENCES auditorias (id_auditoria)
        ON UPDATE CASCADE
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE planes_mitigacion (
    id_plan            INT          NOT NULL AUTO_INCREMENT,
    id_vulnerabilidad  INT          NOT NULL,
    accion             VARCHAR(255) NOT NULL,
    estado             INT          NOT NULL DEFAULT 0,
    fecha_inicio       DATE         NOT NULL,
    fecha_fin          DATE         NULL,                -- puede no estar terminado
    CONSTRAINT pk_planes_mitigacion PRIMARY KEY (id_plan),
    CONSTRAINT fk_planes_vulnerabilidad FOREIGN KEY (id_vulnerabilidad)
        REFERENCES vulnerabilidades (id_vulnerabilidad)
        ON UPDATE CASCADE
        ON DELETE CASCADE,
    CONSTRAINT ck_planes_fechas
        CHECK (fecha_fin IS NULL OR fecha_fin >= fecha_inicio)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;