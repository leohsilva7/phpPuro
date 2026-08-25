<?php
declare(strict_types=1);

$file = file_get_contents('vendas.json');
$fileArray = json_decode($file, true);

unset($file);
$total = array_reduce($fileArray, function ($acumulador, $venda) {
    $valorInt = (int)round((float)$venda['valor'] * 100);
    return $acumulador + $valorInt;
}, 0);

$porCategoria = array_reduce($fileArray, function ($acumulador, $venda) {
    $categoria = $venda['categoria'];
    $valorInt = (int)round((float)$venda['valor'] * 100);

    $acumulador[$categoria] = ($acumulador[$categoria] ?? 0) + $valorInt;

    return $acumulador;
}, []);

$maiorValorCentavos = max($porCategoria);
$categoriaMaisLucrativa = array_search($maiorValorCentavos, $porCategoria);

echo 'O valor total das vendas é de: R$' . number_format($total / 100, 2, ",", ".");
echo "\nA categoria mais lucrativa é $categoriaMaisLucrativa com valor total de: R\$" . number_format($maiorValorCentavos / 100, 2, ",", ".");

$resultadosFile = './resumo_vendas.json';

$content = [
    'total_vendas' => number_format($total / 1000, 2, ",", "."),
    'categoria_mais_lucrativa' => number_format($maiorValorCentavos / 100, 2, ",", ".")
];
file_put_contents($resultadosFile, json_encode($content, JSON_PRETTY_PRINT));

