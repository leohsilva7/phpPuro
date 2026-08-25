<?php
declare(strict_types=1);

$productsFromCsv = [];
if (($handle = fopen('produtos.csv', 'r')) !== false) {
    fgetcsv($handle, 1000, ',', '"', "\\");

    while (($line = fgetcsv($handle, 1000, ',', '"', "\\")) !== false) {
        if (!empty($line[0])) {
            $productsFromCsv[$line[0]] = $line;
        }
    }
    fclose($handle);
}
$stockJson = file_get_contents('estoque.json');
$stockFromJson = json_decode($stockJson, true) ?? [];

$combinedProducts = [];
$totalCentavosEstoque = 0;

foreach ($stockFromJson as $stockItem) {
    $id = $stockItem['ID'] ?? null;

    if ($id && isset($productsFromCsv[$id])) {
        $product = array_merge($productsFromCsv[$id], $stockItem);

        $productName = $product[1] ?? '';
        $slugClean = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $productName);
        $product['Slug'] = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $slugClean)));

        $priceFloat = (float)($product['Preco'] ?? 0);
        $quantity = (int)($product['Quantidade'] ?? 0);

        $priceInt = (int)round($priceFloat * 100);
        $totalIndividualCentavos = $priceInt * $quantity;

        $product['Total_Centavos'] = $totalIndividualCentavos;
        $product['Total'] = number_format($totalIndividualCentavos / 100, 2, ",", ".");

        $combinedProducts[$id] = $product;

        $totalCentavosEstoque += $totalIndividualCentavos;
    }
}
$domXml = new DOMDocument('1.0', 'UTF-8');
$domXml->formatOutput = true;

$rootEl = $domXml->createElement('relatorio');
$domXml->appendChild($rootEl);

foreach ($combinedProducts as $product) {
    $productEl = $domXml->createElement('product');
    $productEl->setAttribute('ID', (string)$product['ID']);

    $productEl->appendChild($domXml->createElement('name', (string)$product[1]));
    $productEl->appendChild($domXml->createElement('price', (string)$product['Preco']));
    $productEl->appendChild($domXml->createElement('slug', (string)$product['Slug']));
    $productEl->appendChild($domXml->createElement('quantity', (string)$product['Quantidade']));
    $productEl->appendChild($domXml->createElement('total', (string)$product['Total']));

    $rootEl->appendChild($productEl);
}
$totalGeralFormatado = "R$ " . number_format($totalCentavosEstoque / 100, 2, ",", ".");
$totalEl = $domXml->createElement('total_estoque', $totalGeralFormatado);
$rootEl->appendChild($totalEl);

$domXml->save('relatorio_estoque.xml');