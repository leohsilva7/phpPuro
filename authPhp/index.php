<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$conn = new Connection();
function register(): void
{
    $method = $_SERVER['REQUEST_METHOD'];
    if ($method !== 'POST') {
        http_response_code(405);
        echo json_encode(['error' => 'Método não permitido'], JSON_PRETTY_PRINT);
    }
    $input = json_decode(file_get_contents('php://input'), true);
    if (empty($input['first_name']) || empty($input['email'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Os campos "first_name" e "email" são obrigatórios']);
        return;
    }
    $registerClass = new Register($input['first_name'], $input['email']);
}

function login()
{

}

$routes = [
    'api/auth/register' => register(),
    'api/auth/login' => login(),
];

if (isset($routes[$uri])) {
    $routes[$uri]();
} else {
    http_response_code(404);
    echo json_encode(['error' => 'Rota não encontrada'], JSON_PRETTY_PRINT);
}