<?php
declare(strict_types=1);

final readonly class Register
{
    private readonly Connection $dbConnection;

    function __construct(string $firstName, string $email, Connection $connection)
    {
        $this->dbConnection = $connection;
        $this->register($firstName, $email);
    }

    private function register(string $name, string $email): void
    {
        $sql = 'INSERT INTO users (first_name, email) VALUES (?, ?)';
        $stmt = $this->dbConnection->connection->prepare($sql);
        $stmt->bind_param('ss', $name, $email);
        if (!$stmt->execute()) {
            http_response_code(500);
            echo json_encode(['error' => 'Erro ao inserir no banco de dados'], JSON_PRETTY_PRINT);
            $stmt->close();
            return;
        }
        http_response_code(201);
        echo json_encode([
            'id' => $stmt->insert_id,
            'first_name' => $name,
            'email' => $email,
            'message' => 'Usuário criado com sucesso!'
        ], JSON_PRETTY_PRINT);
        $stmt->close();
        return;
    }
}