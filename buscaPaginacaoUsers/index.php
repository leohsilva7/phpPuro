<?php
declare(strict_types=1);

header("Content-Type: application/json; charset=utf-8");

$query = $_GET['busca'] ?? '';
$limite = max(1, (int)($_GET['limite'] ?? 10));
$pagina = max(1, (int)($_GET['pagina'] ?? 1));
$offset = ($pagina - 1) * $limite;

$jsonContent = file_get_contents('users.json');
$usersArray = json_decode($jsonContent, true);

$filteredUsers = [];

foreach ($usersArray as $user) {
    if (str_contains($user['first_name'], $query) || str_contains($user['last_name'], $query) || str_contains($user['email'], $query)) {
        $filteredUsers[] = $user;
    }
}
if (empty($filteredUsers)) {
    http_response_code(404);
    echo "Not Found";
    return;
}
$totalUsers = count($filteredUsers);
$totalPages = max(1, $totalUsers / $limite);

$response = [
    'data' => array_slice($filteredUsers, $offset, $limite),
    'pagination' => [
        'total_records' => $totalUsers,
        'total_pages' => $totalPages,
        'page' => $pagina
    ],
];
echo json_encode($response, JSON_PRETTY_PRINT);
return;
