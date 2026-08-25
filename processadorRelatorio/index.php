<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');

$vendas = [];
if (($handle = fopen('vendas.csv', 'r')) !== false) {
    fgetcsv($handle, 1000, ",", '"', "\\");
    while (($line = fgetcsv($handle, 1000, ",", '"', "\\")) !== false) {
        $vendas[] = $line;
    }
    fclose($handle);
}
$total = array_reduce($vendas, fn(int $acumulador, array $venda) => $acumulador += (int)round((float)$venda[2] * 100), 0);
$maiorVenda = null;
$vendedorDestaque = null;

foreach ($vendas as $venda) {
    $valorAtual = (int)round((float)$venda[2] * 100);
    if ($maiorVenda === null || $valorAtual > $maiorVenda) {
        $maiorVenda = $valorAtual;
        $vendedorDestaque = $venda[1];
    }
}
$response = [
    'total_vendas' => "R$" . number_format($total / 100, 2, ",", "."),
    'vendedor_destaque' => $vendedorDestaque,
];
http_response_code(200);
echo json_encode($response, JSON_PRETTY_PRINT);