<?php
declare(strict_types=1);

$number = '';

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $number = (int)$_POST['number'];
    if ($number < 1 || $number > 3999) {
        echo "<p style='color: red'>Número Inválido</p>";
        return;
    }
    $romano = '';
    $romanosTabela = [
        'M' => 1000,
        'CM' => 900,
        'D' => 500,
        'CD' => 400,
        'C' => 100,
        'XC' => 90,
        'L' => 50,
        'XL' => 40,
        'X' => 10,
        'IX' => 9,
        'V' => 5,
        'IV' => 4,
        'I' => 1,
    ];
    foreach ($romanosTabela as $simbolo => $valor) {
        $reps = intdiv($number, $valor);
        $romano .= str_repeat($simbolo, $reps);
        $number %= $valor;
    }
}
?>
<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Conversor de Inteiros para Algarismos Romanos</title>
</head>
<body>
<form action="index.php" method="post" style="display: flex; flex-direction: column; gap: 15px">
    <label for="number-id">Conversor para Números Romanos</label>
    <div class="">
        <input type="number" name="number" id="number-id" required placeholder="Digite um Número: ">
        <button type="submit">Converter</button>
    </div>
</form>
<?php if ($number !== ''): ?>
    <?php if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        echo "<p>O Número: {$number} em Algarismos Romanos é: {$romano}</p>";
    } ?>
<?php endif; ?>
</body>
</html>
