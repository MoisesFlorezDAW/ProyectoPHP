<?php

/**
 * Panel de administración y operaciones CRUD sobre las tablas del sistema.
 */
class AdminControlador
{
    /**
     * Lista blanca de tablas permitidas con su modelo y clave primaria.
     *
     * @var array<string, array{clase: class-string, pk: string, requierePermisoUsuarios: bool}>
     */
    private const TABLAS = [
        'usuarios' => [
            'clase'                   => Usuarios::class,
            'pk'                      => 'id_usuario',
            'requierePermisoUsuarios' => true,
        ],
        'empresas' => [
            'clase'                   => Empresas::class,
            'pk'                      => 'id_empresa',
            'requierePermisoUsuarios' => false,
        ],
        'auditorias' => [
            'clase'                   => Auditorias::class,
            'pk'                      => 'id_auditoria',
            'requierePermisoUsuarios' => false,
        ],
        'vulnerabilidades' => [
            'clase'                   => Vulnerabilidades::class,
            'pk'                      => 'id_vulnerabilidad',
            'requierePermisoUsuarios' => false,
        ],
        'planes' => [
            'clase'                   => PlanesMitigacion::class,
            'pk'                      => 'id_plan',
            'requierePermisoUsuarios' => false,
        ],
    ];

    private const ESTADOS_AUDITORIA = [0 => "Pendiente", 1 => "En curso", 2 => "Finalizada"];
    private const ESTADOS_PLAN      = [0 => "Pendiente", 1 => "En curso", 2 => "Completado"];
    private const GRAVEDADES        = [1 => "Baja", 2 => "Media", 3 => "Alta", 4 => "Crítica"];

    public function __construct(private ACLBase $acl, private Acceso $acceso)
    {
    }

    // index.php?controlador=admin&action=panel
    public function panel(): void
    {
        $this->exigirPermisoConsulta();

        $puedeVerUsuarios = $this->acceso->puedePermiso(4);
        $usuarios         = $puedeVerUsuarios ? (new Usuarios())->obtenerTodos() : [];
        $empresas         = (new Empresas())->obtenerTodos();
        $auditorias       = (new Auditorias())->obtenerTodos();
        $vulnerabilidades = (new Vulnerabilidades())->obtenerTodos();
        $planes           = (new PlanesMitigacion())->obtenerTodos();

        $estadosAuditoria = self::ESTADOS_AUDITORIA;
        $estadosPlan      = self::ESTADOS_PLAN;
        $gravedades       = self::GRAVEDADES;

        $nombreUsuario = $this->acceso->getNombre();
        $mensaje       = $_SESSION['mensaje'] ?? null;
        unset($_SESSION['mensaje']);

        require __DIR__ . '/../vista/admin/administrador.php';
    }

    // POST index.php?controlador=admin&action=crear&tabla=...
    public function crear(): void
    {
        $this->exigirPermisoConsulta();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirigirPanel();
        }

        $tabla  = $this->obtenerTablaValidada();
        $modelo = $this->instanciarModelo($tabla);

        $ok = match ($tabla) {
            'usuarios' => $modelo->crear(
                trim($_POST['nombre'] ?? ''),
                trim($_POST['email'] ?? ''),
                (string) ($_POST['password'] ?? ''),
                $this->textoOpcional($_POST['telefono'] ?? null),
                trim($_POST['rol'] ?? 'usuario')
            ),
            'empresas' => $modelo->crear(
                trim($_POST['nombre_empresa'] ?? ''),
                trim($_POST['sector'] ?? ''),
                trim($_POST['telefono'] ?? '')
            ),
            'auditorias' => $modelo->crear(
                (int) ($_POST['id_empresa'] ?? 0),
                trim($_POST['fecha'] ?? ''),
                (int) ($_POST['estado'] ?? 0)
            ),
            'vulnerabilidades' => $modelo->crear(
                (int) ($_POST['id_auditoria'] ?? 0),
                trim($_POST['tipo'] ?? ''),
                trim($_POST['descripcion'] ?? ''),
                (int) ($_POST['gravedad'] ?? 1)
            ),
            'planes' => $modelo->crear(
                (int) ($_POST['id_vulnerabilidad'] ?? 0),
                trim($_POST['accion'] ?? ''),
                (int) ($_POST['estado'] ?? 0),
                trim($_POST['fecha_inicio'] ?? ''),
                $this->textoOpcional($_POST['fecha_fin'] ?? null)
            ),
        };

        $mensaje = $ok
            ? "Registro creado correctamente en {$tabla}."
            : "No se ha podido crear el registro en {$tabla}.";

        $this->redirigirPanel($tabla, $mensaje);
    }

    // GET index.php?controlador=admin&action=editar&tabla=...&id=...
    public function editar(): void
    {
        $this->exigirPermisoConsulta();

        $tabla  = $this->obtenerTablaValidada();
        $id     = (int) ($_GET['id'] ?? 0);
        $modelo = $this->instanciarModelo($tabla);

        if ($id <= 0) {
            $this->redirigirPanel($tabla, "ID no válido.");
        }

        $registro = $modelo->obtenerPorId($id);
        if (!$registro) {
            $this->redirigirPanel($tabla, "El registro solicitado no existe.");
        }

        $empresas         = (new Empresas())->obtenerTodos();
        $auditorias       = (new Auditorias())->obtenerTodos();
        $vulnerabilidades = (new Vulnerabilidades())->obtenerTodos();
        $estadosAuditoria = self::ESTADOS_AUDITORIA;
        $estadosPlan      = self::ESTADOS_PLAN;
        $gravedades       = self::GRAVEDADES;
        $nombreUsuario    = $this->acceso->getNombre();
        $pk               = self::TABLAS[$tabla]['pk'];

        require __DIR__ . '/../vista/admin/editar.php';
    }

    // POST index.php?controlador=admin&action=actualizar&tabla=...
    public function actualizar(): void
    {
        $this->exigirPermisoConsulta();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirigirPanel();
        }

        $tabla  = $this->obtenerTablaValidada();
        $id     = (int) ($_POST['id'] ?? 0);
        $modelo = $this->instanciarModelo($tabla);

        if ($id <= 0) {
            $this->redirigirPanel($tabla, "ID no válido para actualizar.");
        }

        $ok = match ($tabla) {
            'usuarios' => $modelo->actualizar(
                $id,
                trim($_POST['nombre'] ?? ''),
                trim($_POST['email'] ?? ''),
                $this->textoOpcional($_POST['telefono'] ?? null),
                trim($_POST['rol'] ?? 'usuario'),
                $this->textoOpcional($_POST['password'] ?? null)
            ),
            'empresas' => $modelo->actualizar(
                $id,
                trim($_POST['nombre_empresa'] ?? ''),
                trim($_POST['sector'] ?? ''),
                trim($_POST['telefono'] ?? '')
            ),
            'auditorias' => $modelo->actualizar(
                $id,
                (int) ($_POST['id_empresa'] ?? 0),
                trim($_POST['fecha'] ?? ''),
                (int) ($_POST['estado'] ?? 0)
            ),
            'vulnerabilidades' => $modelo->actualizar(
                $id,
                (int) ($_POST['id_auditoria'] ?? 0),
                trim($_POST['tipo'] ?? ''),
                trim($_POST['descripcion'] ?? ''),
                (int) ($_POST['gravedad'] ?? 1)
            ),
            'planes' => $modelo->actualizar(
                $id,
                (int) ($_POST['id_vulnerabilidad'] ?? 0),
                trim($_POST['accion'] ?? ''),
                (int) ($_POST['estado'] ?? 0),
                trim($_POST['fecha_inicio'] ?? ''),
                $this->textoOpcional($_POST['fecha_fin'] ?? null)
            ),
        };

        $mensaje = $ok
            ? "Registro #{$id} actualizado en {$tabla}."
            : "No se ha podido actualizar el registro #{$id} en {$tabla}.";

        $this->redirigirPanel($tabla, $mensaje);
    }

    // POST index.php?controlador=admin&action=eliminar&tabla=...
    public function eliminar(): void
    {
        $this->exigirPermisoConsulta();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirigirPanel();
        }

        $tabla  = $this->obtenerTablaValidada();
        $id     = (int) ($_POST['id'] ?? 0);
        $modelo = $this->instanciarModelo($tabla);

        if ($id <= 0) {
            $this->redirigirPanel($tabla, "ID no válido para eliminar.");
        }

        $ok = $modelo->eliminar($id);

        $mensaje = $ok
            ? "Registro #{$id} eliminado de {$tabla}."
            : "No se ha podido eliminar el registro #{$id} de {$tabla}.";

        $this->redirigirPanel($tabla, $mensaje);
    }

    private function exigirPermisoConsulta(): void
    {
        if (!$this->acceso->puedePermiso(1)) {
            http_response_code(403);
            echo "Acceso denegado";
            exit;
        }
    }

    private function obtenerTablaValidada(): string
    {
        $tabla = $_GET['tabla'] ?? '';
        if (!isset(self::TABLAS[$tabla])) {
            http_response_code(400);
            echo "Tabla no válida";
            exit;
        }

        if (self::TABLAS[$tabla]['requierePermisoUsuarios'] && !$this->acceso->puedePermiso(4)) {
            http_response_code(403);
            echo "Acceso denegado";
            exit;
        }

        return $tabla;
    }

    private function instanciarModelo(string $tabla): object
    {
        $clase = self::TABLAS[$tabla]['clase'];
        return new $clase();
    }

    private function textoOpcional(mixed $valor): ?string
    {
        if ($valor === null) {
            return null;
        }
        $limpio = trim((string) $valor);
        return $limpio === '' ? null : $limpio;
    }

    private function redirigirPanel(?string $tabla = null, ?string $mensaje = null): never
    {
        if ($mensaje !== null) {
            $_SESSION['mensaje'] = $mensaje;
        }

        $ancla = ($tabla !== null && isset(self::TABLAS[$tabla])) ? "#{$tabla}" : '';
        header("Location: index.php?controlador=admin&action=panel{$ancla}");
        exit;
    }
}