<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');

final readonly class Connection
{
    private string $host;
    private string $username;
    private string $password;
    private string $db;

    public(set) mysqli $connection;

    function __construct()
    {
        $this->host = 'localhost';
        $this->username = 'root';
        $this->password = 'root';
        $this->db = 'php_puro';
        $this->connect();
    }

    private function connect(): void
    {
        $conn = new mysqli($this->host, $this->username, $this->password, $this->db, 3306);
        if ($conn->connect_error) {
            echo json_encode(['error' => 'Erro na conexão com o banco de dados'], JSON_PRETTY_PRINT);
            $conn->close();
            return;
        }
        $this->connection = $conn;
    }
}
