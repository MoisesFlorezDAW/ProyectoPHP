<?php
// Punto de entrada único. Todas las peticiones llegan aquí:
//   index.php?controlador=auth&action=login
require_once __DIR__ . '/cabecera.php';

// Controladores y acciones permitidas (lista blanca)
$rutas = [
    'auth'  => ['login', 'autenticar', 'logout'],
    'admin' => ['panel', 'crear', 'editar', 'actualizar', 'eliminar'],
];

// Acciones que se pueden usar sin haber iniciado sesión
$publicas = [
    'auth' => ['login', 'autenticar'],
];

$controlador = $_GET['controlador'] ?? 'auth';
$accion      = $_GET['action'] ?? 'login';

if (!isset($rutas[$controlador]) || !in_array($accion, $rutas[$controlador], true)) {
    http_response_code(404);
    echo "Página no encontrada";
    exit;
}

// Protección de las páginas privadas: un único sitio para todas
$esPublica = in_array($accion, $publicas[$controlador] ?? [], true);
if (!$esPublica && !$acceso->hayUsuario()) {
    header('Location: index.php?controlador=auth&action=login');
    exit;
}

$clase = ucfirst($controlador) . 'Controlador';
$obj   = new $clase($acl, $acceso);
$obj->$accion();