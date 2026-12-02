<?php
require_once __DIR__ . '/../config/Database.php';

class PlanesMitigacion
{
    // estado: 0 = pendiente, 1 = en curso, 2 = completado
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::conectar();
    }

    // Incluye el tipo de vulnerabilidad para mostrarlo en los listados
    public function obtenerTodos(): array
    {
        $sql = "SELECT p.*, v.tipo AS vulnerabilidad
                FROM planes_mitigacion p
                JOIN vulnerabilidades v ON v.id_vulnerabilidad = p.id_vulnerabilidad
                ORDER BY p.fecha_inicio DESC";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPorId(int $id): array|false
    {
        $sql = "SELECT * FROM planes_mitigacion WHERE id_plan = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(["id" => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function obtenerPorVulnerabilidad(int $idVulnerabilidad): array
    {
        $sql = "SELECT * FROM planes_mitigacion
                WHERE id_vulnerabilidad = :id
                ORDER BY fecha_inicio DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(["id" => $idVulnerabilidad]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // $fechaFin es opcional: un plan sin terminar no tiene fecha de fin
    public function crear(int $idVulnerabilidad, string $accion, int $estado,
                          string $fechaInicio, ?string $fechaFin = null): bool
    {
        $sql = "INSERT INTO planes_mitigacion
                    (id_vulnerabilidad, accion, estado, fecha_inicio, fecha_fin)
                VALUES (:id_vulnerabilidad, :accion, :estado, :fecha_inicio, :fecha_fin)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            "id_vulnerabilidad" => $idVulnerabilidad,
            "accion"            => $accion,
            "estado"            => $estado,
            "fecha_inicio"      => $fechaInicio,
            "fecha_fin"         => ($fechaFin !== null && $fechaFin !== '') ? $fechaFin : null,
        ]);
    }

    public function actualizar(int $id, int $idVulnerabilidad, string $accion, int $estado,
                               string $fechaInicio, ?string $fechaFin = null): bool
    {
        $sql = "UPDATE planes_mitigacion
                SET id_vulnerabilidad = :id_vulnerabilidad, accion = :accion,
                    estado = :estado, fecha_inicio = :fecha_inicio, fecha_fin = :fecha_fin
                WHERE id_plan = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            "id_vulnerabilidad" => $idVulnerabilidad,
            "accion"            => $accion,
            "estado"            => $estado,
            "fecha_inicio"      => $fechaInicio,
            "fecha_fin"         => ($fechaFin !== null && $fechaFin !== '') ? $fechaFin : null,
            "id"                => $id,
        ]);
    }

    public function eliminar(int $id): bool
    {
        $sql = "DELETE FROM planes_mitigacion WHERE id_plan = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(["id" => $id]);
    }

    // Para el dashboard: planes que aún no están completados
    public function contarNoCompletados(): int
    {
        $sql = "SELECT COUNT(*) FROM planes_mitigacion WHERE estado <> 2";
        return (int) $this->db->query($sql)->fetchColumn();
    }

    // Para el dashboard: planes en curso
    public function enCurso(int $limite = 5): array
    {
        $sql = "SELECT p.*, v.tipo AS vulnerabilidad
                FROM planes_mitigacion p
                JOIN vulnerabilidades v ON v.id_vulnerabilidad = p.id_vulnerabilidad
                WHERE p.estado = 1
                ORDER BY p.fecha_inicio ASC
                LIMIT :limite";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(":limite", $limite, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}