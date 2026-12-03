<?php

/**
 * Panel de administración: aquí se generan los arrays con los datos de las tablas
 * y se los pasa a la vista.
 */
class AdminController
{
    public function __construct(private ACLBase $acl, private Acceso $acceso)
    {
    }

    // index.php?controller=admin&action=panel
    public function panel(): void
    {
        // Permisos: 1 = consultar, 4 = gestionar usuarios
        if (!$this->acceso->puedePermiso(1)) {
            http_response_code(403);
            echo "Acceso denegado";
            return;
        }

        // ---- 1. Los ARRAYS se generan aquí, llamando a los modelos ----
        // Cada modelo devuelve un array de filas (arrays asociativos).
        // La tabla de usuarios solo la ve quien tiene permiso 4.
        $puedeVerUsuarios = $this->acceso->puedePermiso(4);
        $usuarios         = $puedeVerUsuarios ? (new Usuarios())->obtenerTodos() : [];
        $empresas         = (new Empresas())->obtenerTodos();
        $auditorias       = (new Auditorias())->obtenerTodos();
        $vulnerabilidades = (new Vulnerabilidades())->obtenerTodos();
        $planes           = (new PlanesMitigacion())->obtenerTodos();

        // Textos para los campos numéricos
        $estadosAuditoria = [0 => "Pendiente", 1 => "En curso", 2 => "Finalizada"];
        $estadosPlan      = [0 => "Pendiente", 1 => "En curso", 2 => "Completado"];
        $gravedades       = [1 => "Baja", 2 => "Media", 3 => "Alta", 4 => "Crítica"];

        $nombreUsuario = $this->acceso->getNombre();

        // ---- 2. La vista se incluye DESDE este método ----
        // Por eso ve todas las variables locales de arriba ($usuarios, $empresas...).
        require __DIR__ . '/../views/admin/administrador.php';
    }
}