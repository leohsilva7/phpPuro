<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/connection.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Método não permitido. Métodos Permitidos: POST'], JSON_PRETTY_PRINT);
    exit;
}
$input = json_decode(file_get_contents('php://input'), true);

$fistName = $input['first_name'] ?? null;
$email = $input['email'] ?? null;

if (empty($fistName) || empty($email)) {
    http_response_code(400);
    echo json_encode(['error' => 'Os campos "first_name" e "email" são obrigatórios'], JSON_PRETTY_PRINT);
    exit;
}
$sql = 'INSERT INTO users (first_name, email) VALUES (?, ?)';
$stmt = $conn->prepare($sql);
$stmt->bind_param('ss', $fistName, $email);

if (!$stmt->execute()) {
    http_response_code(500);
    echo json_encode(['error' => 'Erro ao inserir no banco de dados'], JSON_PRETTY_PRINT);
    $stmt->close();
    $conn->close();
    exit;
}
http_response_code(201);
echo json_encode([
    'id' => $stmt->insert_id,
    'first_name' => $fistName,
    'email' => $email,
    'message' => 'Usuário criado com sucesso!'
], JSON_PRETTY_PRINT);
$stmt->close();
$conn->close();
exit;