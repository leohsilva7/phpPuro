<?php
declare(strict_types=1);

header("Content-Type: application/json; charset=utf-8");
$frutas = [
    'maçã' => 'fruta de pomar',
    'banana' => 'fruta tropical',
    'laranja' => 'cítrica',
    'limão' => 'cítrica',
    'morango' => 'fruta vermelha',
    'uva' => 'fruta de videira',
    'abacaxi' => 'fruta tropical',
    'manga' => 'fruta tropical',
    'melancia' => 'fruta tropical',
    'kiwi' => 'fruta exótica',
    'pêssego' => 'fruta de caroço',
    'ameixa' => 'fruta de caroço',
    'cereja' => 'fruta de caroço',
    'pera' => 'fruta de pomar',
];
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $categoria = $_GET['categoria'] ?? null;
    if (!$categoria) {
        echo json_encode($frutas, JSON_PRETTY_PRINT);
        return;
    }
    $frutasFiltradas = [];
    foreach ($frutas as $fruta => $frutaCategoria) {
        if ($frutaCategoria === $categoria) {
            $frutasFiltradas[] = $fruta;
        }
    }
    echo json_encode($frutasFiltradas, JSON_PRETTY_PRINT);
    return;
}