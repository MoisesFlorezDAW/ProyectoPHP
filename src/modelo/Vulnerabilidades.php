<?php
require_once __DIR__ . '/../config/Database.php';

class Vulnerabilidades
{
    // gravedad: 1 = baja, 2 = media, 3 = alta, 4 = crítica
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::conectar();
    }

    // Incluye la empresa y la fecha de la auditoría para mostrarlas en los listados
    public function obtenerTodos(): array
    {
        $sql = "SELECT v.*, a.fecha, e.nombre_empresa
                FROM vulnerabilidades v
                JOIN auditorias a ON a.id_auditoria = v.id_auditoria
                JOIN empresas e   ON e.id_empresa   = a.id_empresa
                ORDER BY v.gravedad DESC, v.id_vulnerabilidad DESC";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPorId(int $id): array|false
    {
        $sql = "SELECT * FROM vulnerabilidades WHERE id_vulnerabilidad = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(["id" => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function obtenerPorAuditoria(int $idAuditoria): array
    {
        $sql = "SELECT * FROM vulnerabilidades
                WHERE id_auditoria = :id
                ORDER BY gravedad DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(["id" => $idAuditoria]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function crear(int $idAuditoria, string $tipo, string $descripcion, int $gravedad): bool
    {
        $sql = "INSERT INTO vulnerabilidades (id_auditoria, tipo, descripcion, gravedad)
                VALUES (:id_auditoria, :tipo, :descripcion, :gravedad)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            "id_auditoria" => $idAuditoria,
            "tipo"         => $tipo,
            "descripcion"  => $descripcion,
            "gravedad"     => $gravedad,
        ]);
    }

    public function actualizar(int $id, int $idAuditoria, string $tipo,
                               string $descripcion, int $gravedad): bool
    {
        $sql = "UPDATE vulnerabilidades
                SET id_auditoria = :id_auditoria, tipo = :tipo,
                    descripcion = :descripcion, gravedad = :gravedad
                WHERE id_vulnerabilidad = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            "id_auditoria" => $idAuditoria,
            "tipo"         => $tipo,
            "descripcion"  => $descripcion,
            "gravedad"     => $gravedad,
            "id"           => $id,
        ]);
    }

    // Borra también sus planes de mitigación (ON DELETE CASCADE)
    public function eliminar(int $id): bool
    {
        $sql = "DELETE FROM vulnerabilidades WHERE id_vulnerabilidad = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(["id" => $id]);
    }

    // Para el dashboard: devuelve [gravedad => total]
    public function contarPorGravedad(): array
    {
        $sql = "SELECT gravedad, COUNT(*) AS total FROM vulnerabilidades GROUP BY gravedad";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_KEY_PAIR);
    }

    // Para el dashboard: últimas vulnerabilidades críticas
    public function ultimasCriticas(int $limite = 5): array
    {
        $sql = "SELECT v.*, e.nombre_empresa
                FROM vulnerabilidades v
                JOIN auditorias a ON a.id_auditoria = v.id_auditoria
                JOIN empresas e   ON e.id_empresa   = a.id_empresa
                WHERE v.gravedad = 4
                ORDER BY v.id_vulnerabilidad DESC
                LIMIT :limite";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(":limite", $limite, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}