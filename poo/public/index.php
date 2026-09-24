<?php

use Controllers\TaskController;

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../app/Controllers/TaskController.php';

$taskController = new TaskController();

$action = $_GET['action'] ?? 'index';

if (method_exists($taskController, $action)) {
    $taskController->$action();
} else {
    http_response_code(404);
    echo "Página não encontrada";
}