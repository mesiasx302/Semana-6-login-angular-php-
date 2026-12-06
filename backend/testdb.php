<?php

require_once __DIR__ . '/config/database.php';

try {
    $database = new Database();
    $connection = $database->connect();

    echo 'Conexión con MySQL exitosa';
} catch (Throwable $error) {
    echo $error->getMessage();
}