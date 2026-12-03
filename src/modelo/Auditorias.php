<?php
require_once __DIR__ . '/../config/Database.php';

class Auditorias
{
    // estado: 0 = pendiente, 1 = en curso, 2 = finalizada
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::conectar();
    }

    // Incluye el nombre de la empresa para mostrarlo en los listados
    public function obtenerTodos(): array
    {
        $sql = "SELECT a.*, e.nombre_empresa
                FROM auditorias a
                JOIN empresas e ON e.id_empresa = a.id_empresa
                ORDER BY a.fecha DESC";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPorId(int $id): array|false
    {
        $sql = "SELECT a.*, e.nombre_empresa
                FROM auditorias a
                JOIN empresas e ON e.id_empresa = a.id_empresa
                WHERE a.id_auditoria = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(["id" => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function obtenerPorEmpresa(int $idEmpresa): array
    {
        $sql = "SELECT * FROM auditorias WHERE id_empresa = :id ORDER BY fecha DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(["id" => $idEmpresa]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function crear(int $idEmpresa, string $fecha, int $estado = 0): bool
    {
        $sql = "INSERT INTO auditorias (id_empresa, fecha, estado)
                VALUES (:id_empresa, :fecha, :estado)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            "id_empresa" => $idEmpresa,
            "fecha"      => $fecha,
            "estado"     => $estado,
        ]);
    }

    public function actualizar(int $id, int $idEmpresa, string $fecha, int $estado): bool
    {
        $sql = "UPDATE auditorias
                SET id_empresa = :id_empresa, fecha = :fecha, estado = :estado
                WHERE id_auditoria = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            "id_empresa" => $idEmpresa,
            "fecha"      => $fecha,
            "estado"     => $estado,
            "id"         => $id,
        ]);
    }

    // Borra también sus vulnerabilidades y planes (ON DELETE CASCADE)
    public function eliminar(int $id): bool
    {
        $sql = "DELETE FROM auditorias WHERE id_auditoria = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(["id" => $id]);
    }

    // Para el dashboard: devuelve [estado => total], por ejemplo [0 => 1, 1 => 2, 2 => 3]
    public function contarPorEstado(): array
    {
        $sql = "SELECT estado, COUNT(*) AS total FROM auditorias GROUP BY estado";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_KEY_PAIR);
    }

    // Para el dashboard: próximas auditorías no finalizadas
    public function proximas(int $limite = 5): array
    {
        $sql = "SELECT a.*, e.nombre_empresa
                FROM auditorias a
                JOIN empresas e ON e.id_empresa = a.id_empresa
                WHERE a.fecha >= CURDATE() AND a.estado <> 2
                ORDER BY a.fecha ASC
                LIMIT :limite";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(":limite", $limite, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}