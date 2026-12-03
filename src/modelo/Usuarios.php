<?php
require_once __DIR__ . '/../config/Database.php';

class Usuarios
{
    private PDO $db;

    // Columnas que se pueden mostrar: nunca el hash de la contraseña
    private const COLUMNAS = "id_usuario, nombre, email, telefono, rol, borrado";

    public function __construct()
    {
        $this->db = Database::conectar();
    }

    // Para el login: devuelve la fila COMPLETA (incluye el hash) o false
    public function buscarPorEmail(string $email): array|false
    {
        $sql = "SELECT * FROM usuarios WHERE email = :email";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(["email" => $email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function obtenerTodos(): array
    {
        $sql = "SELECT " . self::COLUMNAS . " FROM usuarios ORDER BY nombre";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPorId(int $id): array|false
    {
        $sql = "SELECT " . self::COLUMNAS . " FROM usuarios WHERE id_usuario = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(["id" => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // La contraseña llega en claro y se guarda cifrada
    public function crear(string $nombre, string $email, string $password,
                          ?string $telefono, string $rol): bool
    {
        $sql = "INSERT INTO usuarios (nombre, email, password, telefono, rol)
                VALUES (:nombre, :email, :password, :telefono, :rol)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            "nombre"   => $nombre,
            "email"    => $email,
            "password" => password_hash($password, PASSWORD_DEFAULT),
            "telefono" => ($telefono !== null && $telefono !== '') ? $telefono : null,
            "rol"      => $rol,
        ]);
    }

    // Si no se envía contraseña nueva, se deja la que ya tiene
    public function actualizar(int $id, string $nombre, string $email, ?string $telefono,
                               string $rol, ?string $password = null): bool
    {
        $sql = "UPDATE usuarios
                SET nombre = :nombre, email = :email, telefono = :telefono, rol = :rol";
        $params = [
            "nombre"   => $nombre,
            "email"    => $email,
            "telefono" => ($telefono !== null && $telefono !== '') ? $telefono : null,
            "rol"      => $rol,
            "id"       => $id,
        ];

        if ($password !== null && $password !== '') {
            $sql .= ", password = :password";
            $params["password"] = password_hash($password, PASSWORD_DEFAULT);
        }

        $sql .= " WHERE id_usuario = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    public function eliminar(int $id): bool
    {
        $sql = "DELETE FROM usuarios WHERE id_usuario = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(["id" => $id]);
    }

    // ---- Cambios de una sola columna (los usa ACLBD) ----

    public function actualizarNombre(int $id, string $nombre): bool
    {
        return $this->actualizarColumna($id, "nombre", $nombre);
    }

    // La contraseña llega en claro y se guarda cifrada
    public function actualizarPassword(int $id, string $password): bool
    {
        return $this->actualizarColumna($id, "password", password_hash($password, PASSWORD_DEFAULT));
    }

    public function actualizarBorrado(int $id, bool $borrado): bool
    {
        return $this->actualizarColumna($id, "borrado", $borrado ? 1 : 0);
    }

    public function actualizarRol(int $id, string $rol): bool
    {
        return $this->actualizarColumna($id, "rol", $rol);
    }

    // El nombre de la columna es siempre fijo (lo pone el código, nunca el usuario)
    private function actualizarColumna(int $id, string $columna, string|int $valor): bool
    {
        $sql = "UPDATE usuarios SET $columna = :valor WHERE id_usuario = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(["valor" => $valor, "id" => $id]);
    }
}