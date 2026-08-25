<?php

$inicio = readline('Digite a Data de Início: ') ?? '';
$fim = readline('Digite a Data de Fim: ') ?? '';
$format = readline('Digite o Formato de Sáida (json/csv): ') ?? 'json';

$formatLowerCase = strtolower($format);
if ($formatLowerCase !== 'json' && $formatLowerCase !== 'csv') {
    http_response_code(400);
    echo json_encode([
        'error' => 'Formato Invalido'
    ], JSON_PRETTY_PRINT);
    return;
}
$jsonContent = file_get_contents('vendas.json');
$vendasArray = json_decode($jsonContent, true);

$filteredVendas = [];
$inicioTimestamp = strtotime($inicio);
$fimTimestamp = strtotime($fim);

foreach ($vendasArray as $venda) {
    $vendaTimestamp = strtotime($venda['data']);
    if ($vendaTimestamp >= $inicioTimestamp && $vendaTimestamp <= $fimTimestamp) {
        $filteredVendas[] = $venda;
    }
}
if ($formatLowerCase === 'json') {
    header('Content-Type: application/json; charset=utf-8');
    http_response_code(200);
    echo json_encode($filteredVendas, JSON_PRETTY_PRINT);
    return;
}
if ($formatLowerCase === 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="relatorio_vendas.csv"');
    $output = fopen('php://output', 'w');
    fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

    // Cabeçalho
    fputcsv($output, ['id_venda', 'data', 'cliente', 'produto', 'quantidade', 'valor_unitario', 'categoria'], ";", '"', "\\");

    foreach ($filteredVendas as $line) {
        fputcsv($output, $line, ";", '"', "\\");
    }
    fclose($output);
    exit;
}