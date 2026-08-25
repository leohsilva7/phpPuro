<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/connection.php';

$sql = 'SELECT id, first_name, email FROM users ORDER BY first_name limit 10';

$result = $con->query($sql);
$users = $result->fetch_all(MYSQLI_ASSOC);

$toJson = json_encode($users, JSON_PRETTY_PRINT);
echo $toJson;