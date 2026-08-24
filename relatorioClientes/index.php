<?php
declare(strict_types=1);
$file = fopen('clientes.csv', 'r');

fgetcsv($file, 1000, ',', '"', "\\");

$actives = [];
while (($line = fgetcsv($file, 1000, ',', '"', '\\')) !== FALSE) {
    if ($line[3] === "true") {
        $actives[] = $line;
    }
}
fclose($file);
?>
<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Resultados</title>
</head>
<body>
<h1>Todos os Clientes Ativos</h1>
<table>
    <thead>
    <tr>
        <th scope="col">Id</th>
        <th scope="col">Nome</th>
        <th scope="col">Email</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($actives as $active) {
        echo "
            <tr>
                <th scope='row'>{$active[0]}</th>
                <td><p style='text-transform: capitalize'>{$active[1]}</p></td>
                <td><p style='text-transform: lowercase'>{$active[2]}</p></td>    
            </tr>
        ";
    } ?>
    </tbody>
</table>
</body>
</html>
