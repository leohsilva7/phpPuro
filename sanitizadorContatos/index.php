<?php
declare(strict_types=1);
$file = fopen('contatos.csv', 'r');

fgetcsv($file, 1000, ",", '"', "\\");

$contatos = [];

function maskPhoneNumber(string $phoneNumber): ?string
{
    $cleanPhoneNumber = preg_replace('/\D/', '', $phoneNumber);
    if ($cleanPhoneNumber === '') {
        return null;
    }
    if (str_starts_with($cleanPhoneNumber, '55') && strlen($cleanPhoneNumber) > 12) {
        $cleanPhoneNumber = substr($cleanPhoneNumber, 2);
    }
    if (strlen($cleanPhoneNumber) === 12 && str_starts_with($cleanPhoneNumber, '0')) {
        $cleanPhoneNumber = substr($cleanPhoneNumber, 1);
    }
    if (strlen($cleanPhoneNumber) === 11) {
        return sprintf(
            '(%s) %s-%s',
            substr($cleanPhoneNumber, 0, 2),
            substr($cleanPhoneNumber, 2, 5),
            substr($cleanPhoneNumber, 7, 4)
        );
    }
    return null;
}

while (($line = fgetcsv($file, 1000, ",", '"', "\\"))) {
    $line[3] = maskPhoneNumber($line[3] ?? '');
    $toArray = [
        'id' => (int)$line[0],
        'name' => $line[1],
        'email' => $line[2],
        'phone_number' => $line[3]
    ];
    $contatos[] = $toArray;
}
$contatosFormatadosFile = './contatos_formatados.json';
file_put_contents($contatosFormatadosFile, json_encode($contatos, JSON_PRETTY_PRINT));