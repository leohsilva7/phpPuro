<?php
declare(strict_types=1);

if (($handle = fopen('config.csv', 'r')) !== false) {
    fgetcsv($handle, 100, ',', '"', "\\");

    $configs = [];
    while (($line = fgetcsv($handle, 100, ',', '"', "\\")) !== false) {
        $configs[] = $line;
    }
    fclose($handle);
}
?>
<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Lista de Configurações</title>
</head>
<body>
<ul class="configs-list">
    <?php foreach ($configs as $config) {
        echo "
            <li class='config-item'>
                <p>Chave: {$config[0]}</p>
                <p>Valor: {$config[1]}</p>
            </li>
        ";
    } ?>
</ul>
</body>
</html>
