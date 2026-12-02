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
    $rutas = ["/scripts/clases/", "/aplicacion/clases/"];
    foreach ($rutas as $ruta) {
        $fichero = RUTABASE . $ruta . $clase . ".php";
        if (file_exists($fichero)) {
            require_once $fichero;
            return;
        }
    }
});

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$acl = new ACLArray();
$acceso = new Acceso();