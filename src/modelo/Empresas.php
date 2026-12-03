<?php
require_once __DIR__ . '/../config/Database.php';

class Empresas
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::conectar();
    }

    public function obtenerTodos(): array
    {
        $sql = "SELECT * FROM empresas ORDER BY nombre_empresa";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPorId(int $id): array|false
    {
        $sql = "SELECT * FROM empresas WHERE id_empresa = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(["id" => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function crear(string $nombre, string $sector, string $telefono): bool
    {
        $sql = "INSERT INTO empresas (nombre_empresa, sector, telefono)
                VALUES (:nombre, :sector, :telefono)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            "nombre"   => $nombre,
            "sector"   => $sector,
            "telefono" => $telefono,
        ]);
    }

    public function actualizar(int $id, string $nombre, string $sector, string $telefono): bool
    {
        $sql = "UPDATE empresas
                SET nombre_empresa = :nombre, sector = :sector, telefono = :telefono
                WHERE id_empresa = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            "nombre"   => $nombre,
            "sector"   => $sector,
            "telefono" => $telefono,
            "id"       => $id,
        ]);
    }

    // Borra también sus auditorías, vulnerabilidades y planes (ON DELETE CASCADE)
    public function eliminar(int $id): bool
    {
        $sql = "DELETE FROM empresas WHERE id_empresa = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(["id" => $id]);
    }

    // Para el dashboard: número total de empresas
    public function contar(): int
    {
        return (int) $this->db->query("SELECT COUNT(*) FROM empresas")->fetchColumn();
    }
}