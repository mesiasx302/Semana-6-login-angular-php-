
<?php

class Database
{
    private string $host = 'localhost';
    private string $dbname = 'login_db';
    private string $username = 'root';
    private string $password = 'root';

    public function connect(): PDO
    {
        try {
            $connection = new PDO(
                "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4",
                $this->username,
                $this->password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false
                ]
            );

            return $connection;

        } catch (PDOException $error) {
            throw new RuntimeException(
                'Error al conectar con la base de datos.',
                0,
                $error
            );
        }
    }
}
