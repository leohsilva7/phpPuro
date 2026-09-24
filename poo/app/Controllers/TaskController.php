<?php

namespace Controllers;

use Database;
use Models\Task;

require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../Models/Task.php';

class TaskController
{
    private Task $taskModel;

    function __construct()
    {
        $connection = new Database();
        $this->taskModel = new Task($connection);
    }

    public function index(): void
    {
        $tasks = $this->taskModel->all();

        require_once __DIR__ . '/../Views/index.php';
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = trim($_POST['title'] ?? '');

            if (!empty($title)) {
                $this->taskModel->create($title);
            }
        }
        header('Location: index.php');
        exit;
    }

    public function complete(): void
    {
        $id = $_GET['id'] ?? null;

        if ($id) {
            $this->taskModel->toggleStatus((int)$id);
        }
        header('Location: index.php');
        exit;
    }

    public function destroy(): void
    {
        $id = $_GET['id'] ?? null;

        if ($id) {
            $this->taskModel->delete((int)$id);
        }
        header('Location: index.php');
        exit;
    }
}