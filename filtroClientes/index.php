<?php
declare(strict_types=1);

header("Content-Type: application/json; charset=utf-8");

$status = $_GET['status'] ?? null;
$jsonContent = file_get_contents('clientes.json');
$clientesArray = json_decode($jsonContent, true);

if (empty($status)) {
    echo json_encode($clientesArray, JSON_PRETTY_PRINT);
    return;
}
$clientesFiltrados = [];

foreach ($clientesArray as $cliente) {
    if (isset($cliente['status']) && $cliente['status'] === $status) {
        $clientesFiltrados[] = $cliente;
    }
}
echo json_encode($clientesFiltrados, JSON_PRETTY_PRINT);