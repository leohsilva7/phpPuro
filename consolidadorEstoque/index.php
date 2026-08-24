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
}
var_dump($combinedProducts['ID']);
?>