<?php
require_once __DIR__ . '/../config/database.php';

class Usuario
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

    public function obtenerTodos(): array { /* SELECT ... */ }

    public function obtenerPorId(int $id): array|false { /* SELECT ... WHERE id_usuario = :id */ }

    public function crear(string $nombre, string $email, string $password,
                          string $telefono, string $rol): bool
    {
        // Aquí se hashea: password_hash($password, PASSWORD_DEFAULT)
        /* INSERT ... */
    }

    public function actualizar(int $id, /* ... */): bool { /* UPDATE ... */ }

    public function eliminar(int $id): bool { /* DELETE ... */ }
}