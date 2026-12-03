<?php

/**
 * Login y logout. Usa $acl (usuarios y contraseñas en la BD) y $acceso (sesión).
 */
class AuthController
{
    public function __construct(private ACLBase $acl, private Acceso $acceso)
    {
    }

    // GET index.php?controller=auth&action=login  -> muestra el formulario
    public function login(): void
    {
        // Si ya ha iniciado sesión, no tiene sentido mostrar el login
        if ($this->acceso->hayUsuario()) {
            $this->redirigir('admin', 'panel');
        }

        // Mensaje de error guardado por autenticar() (se muestra una sola vez)
        $error = $_SESSION['error_login'] ?? null;
        unset($_SESSION['error_login']);

        require __DIR__ . '/../views/auth/login.php';
    }

    // POST index.php?controller=auth&action=autenticar  -> procesa el formulario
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

        // Mensaje genérico: no se revela si falla el email o la contraseña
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

        // Nuevo id de sesión tras el login (evita la fijación de sesión)
        session_regenerate_id(true);

        $this->redirigir('admin', 'panel');
    }

    // index.php?controller=auth&action=logout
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
        header("Location: index.php?controller=$controlador&action=$accion");
        exit;
    }
}