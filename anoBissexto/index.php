<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Verificador de Ano Bissexto</title>
</head>
<body>
<form action="index.php" method="get">
    <label for="ano">Ano: </label>
    <input type="number" name="year" id="ano" required>
    <button type="submit">Verificar</button>
</form>
<?php
$year = (int)($_GET['year'] ?? 0);
if ($year > 0) {
    if ($year % 4 === 0 && $year % 100 !== 0 || $year % 400 === 0) {
        echo '<p>Ano Bissexto</p>';
    } else {
        echo '<p>Não é Bissexto</p>';
    }
}
?>
</body>
</html>
