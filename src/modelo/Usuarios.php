<?php
require_once __DIR__ . '/../config/Database.php';

class Usuarios
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::conectar();  // tu clase de conexión en config/
    }

    // Para el login: busca por email y devuelve el usuario o false
    public function buscarPorEmail(string $email): array|false
    {
        $sql = "SELECT * FROM usuarios WHERE email = :email";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['email' => $email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function obtenerTodos(): array
    { /* SELECT ... */
        return $this->db->query("SELECT * FROM usuarios")->fetchAll();
    }

    public function obtenerPorId(int $id): array|false
    { /* SELECT ... WHERE id_usuario = :id */
        $sql = "SELECT * FROM usuarios WHERE id_usuario = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(["id" => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function crear(
        string $nombre,
        string $email,
        string $password,
        string $telefono,
        string $rol
    ): bool {
        $sql = "INSERT INTO usuarios (nombre, email, password, telefono, rol) VALUES
                (:nombre, :email,   :password, :telefono, :rol);";

        $stmt = $this->db->prepare($sql);
        password_hash($password, PASSWORD_DEFAULT);

        return $stmt->execute([
            "nombre" => $nombre,
            "email" => $email,
            "password" => $password,
            "telefono" => $telefono,
            "rol" => $rol,
        ]);
    }

    public function actualizar(
        int $id,
        string $nombre,
        string $email,
        string $telefono,
        string $rol,
        ?string $password = null
    ): bool {
        // Si no se envía contraseña nueva, se deja la que ya tiene
        if ($password !== null && $password !== '') {
            $sql = "UPDATE usuarios
                SET nombre = :nombre, email = :email, telefono = :telefono,
                    rol = :rol, password = :password
                WHERE id_usuario = :id";
            $params = [
                "nombre"   => $nombre,
                "email"    => $email,
                "telefono" => $telefono,
                "rol"      => $rol,
                "password" => password_hash($password, PASSWORD_DEFAULT),
                "id"       => $id,
            ];
        } else {
            $sql = "UPDATE usuarios
                SET nombre = :nombre, email = :email, telefono = :telefono,
                    rol = :rol
                WHERE id_usuario = :id";
            $params = [
                "nombre"   => $nombre,
                "email"    => $email,
                "telefono" => $telefono,
                "rol"      => $rol,
                "id"       => $id,
            ];
        }

        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    public function eliminar(int $id): bool
    {
        $sql = "DELETE FROM usuarios WHERE id_usuario = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(["id" => $id]);
    }
}
