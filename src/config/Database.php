<?php

class Database
{
    private static ?PDO $conexion = null;

    public static function conectar(): PDO
    {
        // Reutiliza la conexión si ya existe
        if (self::$conexion === null) {
            $host = getenv('DB_HOST');
            $db   = getenv('DB_NAME');
            $user = getenv('DB_USER');
            $pass = getenv('DB_PASSWORD');

            $dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";

            try {
                self::$conexion = new PDO($dsn, $user, $pass, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // errores como excepciones
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // resultados como arrays
                ]);
            } catch (PDOException $e) {
                die("Error de conexión a la base de datos: " . $e->getMessage());
            }
        }

        return self::$conexion;
    }
}