<?php
declare(strict_types=1);
$file = fopen('contatos.csv', 'r');

fgetcsv($file, 1000, ",", '"', "\\");

$contatos = [];

while (($line = fgetcsv($file, 1000, ",", '"', "\\"))) {
    $trimmedPhone = trim($line[3]);
    if ($trimmedPhone !== "") {
        var_dump($trimmedPhone);
    }
}