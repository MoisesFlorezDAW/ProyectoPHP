<?php
define("RUTABASE", dirname(__FILE__));
define("MODO_TRABAJO", "desarrollo");

if (MODO_TRABAJO == "produccion") {
    error_reporting(0);
} else {
    error_reporting(E_ALL);
}
date_default_timezone_set("Europe/Madrid"); // Para textarea de verTexto

spl_autoload_register(function (string $clase) {
    $rutas = ["/models/", "/controllers/", "/clases/", "/config/"];
    foreach ($rutas as $ruta) {
        $fichero = RUTABASE . $ruta . $clase . ".php";
        if (file_exists($fichero)) {
            require_once $fichero;
            return;
        }
    }
});

// Escapa texto antes de imprimirlo en HTML (evita XSS)
function e(mixed $valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$acl = new ACLBD();
$acceso = new Acceso();