<?php

class Acceso
{
    private bool $_validado = false;
    private string $_nick = "";
    private string $_nombre = "";
    private array $_permisos = [];

    /**
     * Recoge de la sesión los datos del usuario validado, si los hay.
     */
    public function __construct()
    {
        $this->recogerDeSesion();
    }

    /**
     * Bloquea la creación de propiedades dinámicas.
     *
     * @param string $nombre Nombre de la propiedad
     * @param mixed $valor Valor que se intentaba asignar
     */
    public function __set(string $nombre, mixed $valor): void
    {
        throw new Error("No se permite crear la propiedad dinamica '" . $nombre . "' en " . static::class);
    }

    /**
     * Guarda en la sesión el estado de acceso actual.
     *
     * @return bool true si la sesión está activa y se ha guardado, false en otro caso
     */
    private function escribirASesion(): bool
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            return false;
        }

        if ($this->_validado) {
            $_SESSION["acceso"] = [
                "validado" => true,
                "nick" => $this->_nick,
                "nombre" => $this->_nombre,
                "permisos" => $this->_permisos
            ];
        } else {
            $_SESSION["acceso"] = ["validado" => false];
        }
        return true;
    }

    /**
     * Carga desde la sesión los datos del usuario validado.
     *
     * @return bool true si había un usuario validado en sesión, false en otro caso
     */
    private function recogerDeSesion(): bool
    {
        if (session_status() !== PHP_SESSION_ACTIVE
            || !isset($_SESSION["acceso"]["validado"])
            || $_SESSION["acceso"]["validado"] !== true) {
            $this->_validado = false;
            return false;
        }

        $this->_validado = true;
        $this->_nick = $_SESSION["acceso"]["nick"];
        $this->_nombre = $_SESSION["acceso"]["nombre"];
        $this->_permisos = $_SESSION["acceso"]["permisos"];
        return true;
    }

    /**
     * Registra un usuario validado y lo guarda en sesión.
     *
     * @param string $nick Nick del usuario
     * @param string $nombre Nombre del usuario
     * @param array $permisos Permisos del usuario (índices 1 a 10 con true/false)
     * @return bool true si se ha registrado, false si el nick está vacío o falla la sesión
     */
    public function registrarUsuario(string $nick, string $nombre, array $permisos): bool
    {
        if (mb_trim($nick) == "") {
            return false;
        }

        $this->_validado = true;
        $this->_nick = $nick;
        $this->_nombre = $nombre;
        $this->_permisos = $permisos;

        return $this->escribirASesion();
    }

    /**
     * Quita el registro del usuario actual y actualiza la sesión.
     *
     * @return bool true si se ha podido actualizar la sesión, false en otro caso
     */
    public function quitarRegistroUsuario(): bool
    {
        $this->_validado = false;
        $this->_nick = "";
        $this->_nombre = "";
        $this->_permisos = [];

        return $this->escribirASesion();
    }

    /**
     * Indica si hay un usuario validado.
     *
     * @return bool true si hay usuario validado, false en otro caso
     */
    public function hayUsuario(): bool
    {
        return $this->_validado;
    }

    /**
     * Comprueba si el usuario validado tiene un permiso.
     *
     * @param int $numero Número de permiso (1 a 10)
     * @return bool true si hay usuario y tiene el permiso, false en otro caso
     */
    public function puedePermiso(int $numero): bool
    {
        return $this->_validado && ($this->_permisos[$numero] ?? false) === true;
    }

    /**
     * Devuelve el nick del usuario validado.
     *
     * @return string|false El nick, o false si no hay usuario
     */
    public function getNick(): string|false
    {
        if (!$this->_validado) {
            return false;
        }
        return $this->_nick;
    }

    /**
     * Devuelve el nombre del usuario validado.
     *
     * @return string|false El nombre, o false si no hay usuario
     */
    public function getNombre(): string|false
    {
        if (!$this->_validado) {
            return false;
        }
        return $this->_nombre;
    }
}