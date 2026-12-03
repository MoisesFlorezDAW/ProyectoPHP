<?php

/**
 * ACL que guarda los USUARIOS en la base de datos (tabla usuarios, a través del
 * modelo Usuarios) y define los ROLES en memoria.
 *
 *  - El nick de ACLBase es el email del usuario.
 *  - El role de un usuario se guarda como texto en la columna `rol`
 *    (los nombres deben coincidir con los de sql/datos.sql: "usuario" y "admin").
 *  - Las contraseñas se guardan con password_hash() y se comprueban con password_verify().
 */
class ACLBD extends ACLBase
{
    /**
     * Roles definidos: cod => ["cod" => , "nombre" => , "permisos" => [1..10 => bool]]
     */
    private array $_roles = [];

    private Usuarios $_modelo;

    public function __construct()
    {
        $this->_modelo = new Usuarios();

        // Permisos: 1 = consultar, 2 = crear y editar, 3 = borrar, 4 = gestionar usuarios
        $this->anadirRole("usuario", [1 => true]);
        $this->anadirRole("admin", [1 => true, 2 => true, 3 => true, 4 => true]);
    }

    // =====================================================================
    //  ROLES (en memoria)
    // =====================================================================

    public function anadirRole(string $nombre, array $permisos = array()): bool
    {
        $nombre = mb_strtolower($nombre);

        if ($this->getCodRole($nombre) !== false) {
            return false;
        }

        // Todos los permisos (1 a 10) a false, salvo los indicados
        $per = [1 => false, false, false, false, false, false, false, false, false, false];
        foreach ($per as $clave => $val) {
            if (isset($permisos[$clave])) {
                $per[$clave] = boolval($permisos[$clave]);
            }
        }

        // Siguiente código libre
        $cont = 0;
        foreach ($this->_roles as $role) {
            if ($role["cod"] > $cont) {
                $cont = $role["cod"];
            }
        }
        $cont++;

        $this->_roles[$cont] = ["cod" => $cont, "nombre" => $nombre, "permisos" => $per];
        return true;
    }

    public function getCodRole(string $nombre): int|false
    {
        $nombre = mb_strtolower($nombre);
        foreach ($this->_roles as $role) {
            if ($role["nombre"] === $nombre) {
                return $role["cod"];
            }
        }
        return false;
    }

    public function existeRole(int $codRole): bool
    {
        return array_key_exists($codRole, $this->_roles);
    }

    public function getPermisosRole(int $codRole): array|false
    {
        if (!$this->existeRole($codRole)) {
            return false;
        }
        return $this->_roles[$codRole]["permisos"];
    }

    public function getPermisoRole(int $codRole, int $numero): bool
    {
        $permisos = $this->getPermisosRole($codRole);
        if ($permisos === false) {
            return false;
        }
        return ($permisos[$numero] ?? false) === true;
    }

    public function dameRoles(): array
    {
        $roles = [];
        foreach ($this->_roles as $clave => $role) {
            $roles[$clave] = $role["nombre"];
        }
        return $roles;
    }

    // =====================================================================
    //  USUARIOS (en la base de datos)
    // =====================================================================

    /**
     * Se añade un parámetro opcional $telefono al final (la firma de ACLBase no lo
     * incluye, pero la tabla usuarios lo tiene). Es compatible con la clase base.
     */
    public function anadirUsuario(string $nombre, string $nick, string $contrasena,
                                  int $codRole, ?string $telefono = null): bool
    {
        $nick = mb_strtolower($nick);

        if ($this->existeUsuario($nick) || !$this->existeRole($codRole)) {
            return false;
        }

        try {
            return $this->_modelo->crear(
                $nombre, $nick, $contrasena, $telefono, $this->_roles[$codRole]["nombre"]
            );
        } catch (PDOException $e) {
            // Por ejemplo: formato de email o de teléfono no válido (CHECK de la tabla)
            return false;
        }
    }

    public function getCodUsuario(string $nick): int|false
    {
        $fila = $this->_modelo->buscarPorEmail(mb_strtolower($nick));
        return $fila === false ? false : (int) $fila["id_usuario"];
    }

    public function existeCodUsuario(int $codUsuario): bool
    {
        return $this->_modelo->obtenerPorId($codUsuario) !== false;
    }

    public function existeUsuario(string $nick): bool
    {
        return $this->_modelo->buscarPorEmail(mb_strtolower($nick)) !== false;
    }

    /**
     * Login: el usuario existe, NO está borrado y la contraseña coincide con el hash.
     */
    public function esValido(string $nick, string $contrasena): bool
    {
        $fila = $this->_modelo->buscarPorEmail(mb_strtolower($nick));
        if ($fila === false || (int) $fila["borrado"] === 1) {
            return false;
        }
        return password_verify($contrasena, $fila["password"]);
    }

    public function getPermiso(int $codUsuario, int $numero): bool
    {
        $permisos = $this->getPermisos($codUsuario);
        if ($permisos === false) {
            return false;
        }
        return ($permisos[$numero] ?? false) === true;
    }

    public function getPermisos(int $codUsuario): array|false
    {
        $codRole = $this->getUsuarioRole($codUsuario);
        if ($codRole === false) {
            return false;
        }
        return $this->getPermisosRole($codRole);
    }

    public function getNombre(int $codUsuario): string|false
    {
        $fila = $this->_modelo->obtenerPorId($codUsuario);
        return $fila === false ? false : $fila["nombre"];
    }

    /**
     * OJO: el comentario de ACLBase dice "true si existe y no está borrado", pero el
     * nombre del método y setBorrado() indican lo contrario. Aquí se sigue el nombre:
     * true = el usuario existe y ESTÁ borrado. Si tu profesor espera lo otro,
     * cambia el === 1 por !== 1.
     */
    public function getBorrado(int $codUsuario): bool
    {
        $fila = $this->_modelo->obtenerPorId($codUsuario);
        return $fila !== false && (int) $fila["borrado"] === 1;
    }

    public function getUsuarioRole(int $codUsuario): int|false
    {
        $fila = $this->_modelo->obtenerPorId($codUsuario);
        if ($fila === false) {
            return false;
        }
        // Si en la BD hay un rol que no está definido aquí, devuelve false
        return $this->getCodRole($fila["rol"]);
    }

    public function setNombre(int $codUsuario, string $nombre): bool
    {
        if (!$this->existeCodUsuario($codUsuario)) {
            return false;
        }
        return $this->_modelo->actualizarNombre($codUsuario, $nombre);
    }

    public function setContrasenia(int $codUsuario, string $contrasenia): bool
    {
        if (!$this->existeCodUsuario($codUsuario)) {
            return false;
        }
        return $this->_modelo->actualizarPassword($codUsuario, $contrasenia);
    }

    public function setBorrado(int $codUsuario, bool $borrado): bool
    {
        if (!$this->existeCodUsuario($codUsuario)) {
            return false;
        }
        return $this->_modelo->actualizarBorrado($codUsuario, $borrado);
    }

    public function setUsuarioRole(int $codUsuario, int $role): bool
    {
        if (!$this->existeCodUsuario($codUsuario) || !$this->existeRole($role)) {
            return false;
        }
        return $this->_modelo->actualizarRol($codUsuario, $this->_roles[$role]["nombre"]);
    }

    /**
     * Devuelve [codigo => nick] de todos los usuarios.
     */
    public function dameUsuarios(): array
    {
        $usuarios = [];
        foreach ($this->_modelo->obtenerTodos() as $fila) {
            $usuarios[(int) $fila["id_usuario"]] = $fila["email"];
        }
        return $usuarios;
    }
}