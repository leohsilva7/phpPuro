<?php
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
// Lógica para juntar os dois arrays em 1
foreach ($stockFromJson as $item) {
    $correspondingKey = array_search($item, $productsFromCsv);
    var_dump($correspondingKey);
}