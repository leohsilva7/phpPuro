<?php

namespace Models;

use Database;

require_once(__DIR__ . '/../../config/Database.php');

readonly class Task
{
    function __construct(
        private Database $database
    )
    {

    }

    public function all(): array
    {
        $connection = $this->database->con;

        $result = $connection->query('SELECT * FROM tasks LIMIT 1000');

        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function create(string $title): void
    {
        $connection = $this->database->con;

        $query = $connection->prepare('INSERT INTO tasks (title, status) VALUES (?, ?)');
        $status = 'pending';
        $query->bind_param('ss', $title, $status);
        $query->execute();
    }

    public function toggleStatus(int $id): void
    {
        $connection = $this->database->con;
        
        $query = $connection->prepare("UPDATE tasks SET status = 'completed' WHERE id = ?");
        $query->bind_param('i', $id);
        $query->execute();
    }

    public function delete(int $id): void
    {
        $connection = $this->database->con;

        $query = $connection->prepare("DELETE FROM tasks WHERE id = ?");
        $query->bind_param('i', $id);
        $query->execute();
    }
}

