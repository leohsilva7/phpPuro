<?php
declare(strict_types=1);
// Processando CSV
$productsCsv = fopen('produtos.csv', 'r');

fgetcsv($productsCsv, 1000, ",", '"', "\\");

$productsFromCsv = [];
while (($line = fgetcsv($productsCsv, 1000, ",", '"', "\\"))) {
    $productsFromCsv[] = $line;
};
fclose($productsCsv);
unset($productsCsv);

// Processando JSON
$stockJson = file_get_contents('estoque.json');
$stockFromJson = json_decode($stockJson, true);

unset($stockJson);
$combinedProducts = [];

// Lógica para juntar os dois arrays em 1
foreach ($stockFromJson as $stockItem) {
    $key = $stockItem['ID'];
    if (isset($productsFromCsv[$key])) {
        $combinedProducts[$key] = array_merge($productsFromCsv[$key], $stockItem);
    }
    if (is_array($combinedProducts[$key])) {
        $product = $combinedProducts[$key];

        // Propriedade de slug
        $slug = str_replace(" ", "-", trim(strtolower(iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $product[1]))));
        $product['Slug'] = $slug;
        $combinedProducts[$product['ID']] = $product;

        // Calculo de valor individual
        $priceInt = (int)round((float)$product['Preco'] * 100);
        $totalIndividual = $priceInt * (int)$product['Quantidade'];
        $product['Total'] = number_format($totalIndividual / 100, 2, ",", ".");
        $combinedProducts[$product['ID']] = $product;
    }
}
$totalEmEstoque = array_reduce($combinedProducts, fn(int $acumulador, array $product) => $acumulador += (int)$product['Total'], 0);

// Gerar XML
$domXml = new DOMDocument('1.0', 'UTF-8');
$domXml->formatOutput = true;

$rootEl = $domXml->createElement('relatorio');
$domXml->appendChild($rootEl);


var_dump($combinedProducts);
foreach ($combinedProducts as $product) {
    $productEl = $domXml->createElement('product');
    $productEl->setAttribute('ID', (string)$product['ID']);

    $name = $domXml->createElement('name', $product[1]);
    $price = $domXml->createElement('price', (string)$product['Preco']);
    $slug = $domXml->createElement('slug', $product['Slug']);
    $qtd = $domXml->createElement('quantity', (string)$product['Quantidade']);
    $total = $domXml->createElement('total', (string)$product['Total']);

    $productEl->append($name, $price, $slug, $qtd, $total);
    $rootEl->appendChild($productEl);
}
$total = $domXml->createElement('total_estoque', "R$" . number_format($totalEmEstoque, 2, ",", "."));
$rootEl->appendChild($total);
$domXml->save('relatorio_estoque.xml');