<?php

/**
 * Login y logout. Usa $acl (usuarios y contraseñas en la BD) y $acceso (sesión).
 */
class AuthControlador
{
    public function __construct(private ACLBase $acl, private Acceso $acceso)
    {
    }

    // GET index.php?controlador=auth&action=login
    public function login(): void
    {
        if ($this->acceso->hayUsuario()) {
            $this->redirigir('admin', 'panel');
        }

        $error = $_SESSION['error_login'] ?? null;
        unset($_SESSION['error_login']);

        require __DIR__ . '/../vista/auth/login.php';
    }

    // POST index.php?controlador=auth&action=autenticar
    public function autenticar(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirigir('auth', 'login');
        }

        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($email === '' || $password === '') {
            $this->falloLogin('Introduce el email y la contraseña.');
        }

        if (!$this->acl->esValido($email, $password)) {
            $this->falloLogin('Email o contraseña incorrectos.');
        }

        $cod      = $this->acl->getCodUsuario($email);
        $nombre   = $this->acl->getNombre($cod);
        $permisos = $this->acl->getPermisos($cod);

        if ($cod === false || $nombre === false || $permisos === false
            || !$this->acceso->registrarUsuario($email, $nombre, $permisos)) {
            $this->falloLogin('No se ha podido iniciar la sesión.');
        }

        session_regenerate_id(true);

        $this->redirigir('admin', 'panel');
    }

    // index.php?controlador=auth&action=logout
    public function logout(): void
    {
        $this->acceso->quitarRegistroUsuario();
        session_destroy();

        $this->redirigir('auth', 'login');
    }

    private function falloLogin(string $mensaje): never
    {
        $_SESSION['error_login'] = $mensaje;
        $this->redirigir('auth', 'login');
    }

    private function redirigir(string $controlador, string $accion): never
    {
        header("Location: index.php?controlador=$controlador&action=$accion");
        exit;
    }
}