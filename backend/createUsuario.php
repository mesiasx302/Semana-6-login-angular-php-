<?php

declare(strict_types=1);

require_once __DIR__ . '/config/database.php';

$database = new Database();
$connection = $database->connect();

$nombre = 'Administrador';
$correo = 'admin@demo.com';
$password = 'Admin123*';

$passwordHash = password_hash($password, PASSWORD_DEFAULT);

$query = $connection->prepare(
    'INSERT INTO usuarios (nombre, correo, password)
     VALUES (:nombre, :correo, :password)'
);

$query->execute([
    'nombre' => $nombre,
    'correo' => $correo,
    'password' => $passwordHash
]);

echo 'Usuario creado correctamente';
