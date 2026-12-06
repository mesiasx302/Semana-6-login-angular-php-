<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

class AuthService
{
    private PDO $connection;

    public function __construct()
    {
        $database = new Database();
        $this->connection = $database->connect();
    }

    public function login(string $correo, string $password): ?array
    {
        if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            return null;
        }   

        $query = $this->connection->prepare(
            'SELECT id, nombre, correo, password
            FROM usuarios
            WHERE correo = :correo
            LIMIT 1'
        );

        $query->execute(['correo' => $correo]);

        $usuario = $query->fetch();

        if (!$usuario || !password_verify($password, $usuario['password'])) {
            return null;
        }

        unset($usuario['password']);

        return $usuario;
    }
}
