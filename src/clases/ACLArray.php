<?php

class ACLArray extends ACLBase
{
    /** Roles: cod => ["cod", "nombre", "permisos"] */
    private array $_roles = [];

    /** Usuarios: cod => ["cod", "nick", "nombre", "contrasenia", "cod_role", "borrado"] */
    private array $_usuarios = [];

    /**
     * Crea los roles y usuarios iniciales de la ACL.
     */
    public function __construct()
    {
        $this->anadirRole("normales", [1 => true]);
        $this->anadirRole("administradores", [1 => true, 2 => true]);

        $this->anadirUsuario("Es usuario alumno", "alumno", "alum", $this->getCodRole("normales"));
        $this->anadirUsuario("Es usuario profesor", "profesor", "profe", $this->getCodRole("administradores"));
        $this->anadirUsuario("Moises", "moises", "moises", $this->getCodRole("administradores"));
    }

    /**
     * Añade un role.
     *
     * @param string $nombre Nombre del role
     * @param array $permisos Permisos indicados (los no indicados quedan a false)
     * @return bool true si se crea, false si el nombre está vacío o ya existe
     */
    public function anadirRole(string $nombre, array $permisos = array()): bool
    {
        $nombre = mb_strtolower(mb_trim($nombre));
        if ($nombre == "" || $this->getCodRole($nombre) !== false) {
            return false;
        }

        $per = [];
        for ($i = 1; $i <= 10; $i++) {
            $per[$i] = isset($permisos[$i]) ? boolval($permisos[$i]) : false;
        }

        $cont = 0;
        foreach ($this->_roles as $role) {
            if ($role["cod"] > $cont) {
                $cont = $role["cod"];
            }
        }
        $cont++;

        $this->_roles[$cont] = [
            "cod" => $cont,
            "nombre" => $nombre,
            "permisos" => $per
        ];
        return true;
    }

    /**
     * Busca el código de un role por su nombre.
     *
     * @param string $nombre Nombre del role
     * @return int|false El código, o false si no existe
     */
    public function getCodRole(string $nombre): int|false
    {
        $nombre = mb_strtolower(mb_trim($nombre));
        foreach ($this->_roles as $role) {
            if ($role["nombre"] == $nombre) {
                return $role["cod"];
            }
        }
        return false;
    }

    /**
     * Comprueba si existe un role.
     *
     * @param int $codRole Código del role
     * @return bool true si existe, false en otro caso
     */
    public function existeRole(int $codRole): bool
    {
        return array_key_exists($codRole, $this->_roles);
    }

    /**
     * Devuelve los permisos de un role.
     *
     * @param int $codRole Código del role
     * @return array|false Array de permisos (1 a 10), o false si no existe el role
     */
    public function getPermisosRole(int $codRole): array|false
    {
        if (!$this->existeRole($codRole)) {
            return false;
        }
        return $this->_roles[$codRole]["permisos"];
    }

    /**
     * Comprueba un permiso concreto de un role.
     *
     * @param int $codRole Código del role
     * @param int $numero Número de permiso
     * @return bool true si el role existe y tiene el permiso, false en otro caso
     */
    public function getPermisoRole(int $codRole, int $numero): bool
    {
        if (!$this->existeRole($codRole)) {
            return false;
        }
        return $this->_roles[$codRole]["permisos"][$numero] ?? false;
    }

    /**
     * Añade un usuario. La contraseña se guarda cifrada con bcrypt.
     *
     * @param string $nombre Nombre del usuario
     * @param string $nick Nick único del usuario
     * @param string $contrasena Contraseña en claro
     * @param int $codRole Código del role asignado
     * @return bool true si se crea, false si el nick está repetido o el role no existe
     */
    public function anadirUsuario(string $nombre, string $nick, string $contrasena, int $codRole): bool
    {
        $nick = mb_strtolower(mb_trim($nick));
        if ($nick == "" || $this->existeUsuario($nick)) {
            return false;
        }
        if (!$this->existeRole($codRole)) {
            return false;
        }

        $cont = 0;
        foreach ($this->_usuarios as $usu) {
            if ($usu["cod"] > $cont) {
                $cont = $usu["cod"];
            }
        }
        $cont++;

        $this->_usuarios[$cont] = [
            "cod" => $cont,
            "nick" => $nick,
            "nombre" => $nombre,
            "contrasenia" => password_hash($contrasena, PASSWORD_BCRYPT),
            "cod_role" => $codRole,
            "borrado" => false
        ];
        return true;
    }

    /**
     * Busca el código de un usuario por su nick.
     *
     * @param string $nick Nick del usuario
     * @return int|false El código, o false si no existe
     */
    public function getCodUsuario(string $nick): int|false
    {
        $nick = mb_strtolower(mb_trim($nick));
        foreach ($this->_usuarios as $clave => $usu) {
            if ($usu["nick"] == $nick) {
                return $clave;
            }
        }
        return false;
    }

    /**
     * Comprueba si existe un usuario con ese código.
     *
     * @param int $codUsuario Código del usuario
     * @return bool true si existe, false en otro caso
     */
    public function existeCodUsuario(int $codUsuario): bool
    {
        return array_key_exists($codUsuario, $this->_usuarios);
    }

    /**
     * Comprueba si existe un usuario con ese nick.
     *
     * @param string $nick Nick del usuario
     * @return bool true si existe, false en otro caso
     */
    public function existeUsuario(string $nick): bool
    {
        return $this->getCodUsuario($nick) !== false;
    }

    /**
     * Valida un nick y su contraseña. Un usuario borrado no es válido.
     *
     * @param string $nick Nick del usuario
     * @param string $contrasena Contraseña en claro
     * @return bool true si existe, no está borrado y la contraseña coincide
     */
    public function esValido(string $nick, string $contrasena): bool
    {
        $codigo = $this->getCodUsuario($nick);
        if ($codigo === false) {
            return false;
        }
        if ($this->_usuarios[$codigo]["borrado"]) {
            return false;
        }
        return password_verify($contrasena, $this->_usuarios[$codigo]["contrasenia"]);
    }

    /**
     * Comprueba un permiso de un usuario (a través de su role).
     *
     * @param int $codUsuario Código del usuario
     * @param int $numero Número de permiso
     * @return bool true si el usuario existe y tiene el permiso, false en otro caso
     */
    public function getPermiso(int $codUsuario, int $numero): bool
    {
        if (!$this->existeCodUsuario($codUsuario)) {
            return false;
        }
        return $this->getPermisoRole($this->_usuarios[$codUsuario]["cod_role"], $numero);
    }

    /**
     * Devuelve los permisos de un usuario (los de su role).
     *
     * @param int $codUsuario Código del usuario
     * @return array|false Array de permisos, o false si no existe el usuario
     */
    public function getPermisos(int $codUsuario): array|false
    {
        if (!$this->existeCodUsuario($codUsuario)) {
            return false;
        }
        return $this->getPermisosRole($this->_usuarios[$codUsuario]["cod_role"]);
    }

    /**
     * Devuelve el nombre de un usuario.
     *
     * @param int $codUsuario Código del usuario
     * @return string|false El nombre, o false si no existe
     */
    public function getNombre(int $codUsuario): string|false
    {
        if (!$this->existeCodUsuario($codUsuario)) {
            return false;
        }
        return $this->_usuarios[$codUsuario]["nombre"];
    }

    /**
     * Indica si un usuario está borrado lógicamente.
     *
     * @param int $codUsuario Código del usuario
     * @return bool true si existe y está borrado, false en otro caso
     */
    public function getBorrado(int $codUsuario): bool
    {
        if (!$this->existeCodUsuario($codUsuario)) {
            return false;
        }
        return $this->_usuarios[$codUsuario]["borrado"] === true;
    }

    /**
     * Devuelve el role de un usuario.
     *
     * @param int $codUsuario Código del usuario
     * @return int|false El código de role, o false si no existe el usuario
     */
    public function getUsuarioRole(int $codUsuario): int|false
    {
        if (!$this->existeCodUsuario($codUsuario)) {
            return false;
        }
        return $this->_usuarios[$codUsuario]["cod_role"];
    }

    /**
     * Cambia el nombre de un usuario.
     *
     * @param int $codUsuario Código del usuario
     * @param string $nombre Nuevo nombre
     * @return bool true si se cambia, false si no existe el usuario
     */
    public function setNombre(int $codUsuario, string $nombre): bool
    {
        if (!$this->existeCodUsuario($codUsuario)) {
            return false;
        }
        $this->_usuarios[$codUsuario]["nombre"] = $nombre;
        return true;
    }

    /**
     * Cambia la contraseña de un usuario (se guarda cifrada).
     *
     * @param int $codUsuario Código del usuario
     * @param string $contrasenia Nueva contraseña en claro
     * @return bool true si se cambia, false si no existe el usuario
     */
    public function setContrasenia(int $codUsuario, string $contrasenia): bool
    {
        if (!$this->existeCodUsuario($codUsuario)) {
            return false;
        }
        $this->_usuarios[$codUsuario]["contrasenia"] = password_hash($contrasenia, PASSWORD_BCRYPT);
        return true;
    }

    /**
     * Marca o desmarca un usuario como borrado.
     *
     * @param int $codUsuario Código del usuario
     * @param bool $borrado Nuevo estado de borrado
     * @return bool true si se cambia, false si no existe el usuario
     */
    public function setBorrado(int $codUsuario, bool $borrado): bool
    {
        if (!$this->existeCodUsuario($codUsuario)) {
            return false;
        }
        $this->_usuarios[$codUsuario]["borrado"] = $borrado;
        return true;
    }

    /**
     * Cambia el role de un usuario.
     *
     * @param int $codUsuario Código del usuario
     * @param int $role Código del nuevo role
     * @return bool true si se cambia, false si no existe el usuario o el role
     */
    public function setUsuarioRole(int $codUsuario, int $role): bool
    {
        if (!$this->existeCodUsuario($codUsuario) || !$this->existeRole($role)) {
            return false;
        }
        $this->_usuarios[$codUsuario]["cod_role"] = $role;
        return true;
    }

    /**
     * Lista los usuarios existentes.
     *
     * @return array Array código => nick
     */
    public function dameUsuarios(): array
    {
        $usuarios = [];
        foreach ($this->_usuarios as $clave => $usu) {
            $usuarios[$clave] = $usu["nick"];
        }
        return $usuarios;
    }

    /**
     * Lista los roles existentes.
     *
     * @return array Array código => nombre
     */
    public function dameRoles(): array
    {
        $roles = [];
        foreach ($this->_roles as $clave => $role) {
            $roles[$clave] = $role["nombre"];
        }
        return $roles;
    }
}