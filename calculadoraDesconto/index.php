<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Calculadora de Desconto</title>
</head>
<body>
<form action="index.php" method="get">
    <label for="price-id">Preço: </label>
    <input type="number" name="price" id="price-id" required step="0.01">

    <label for="discount-id">Desconto em %</label>
    <input type="number" name="discount" id="discount-id" required>

    <button type="submit">Calcular</button>
</form>
<?php
$price = (float)($_GET['price'] ?? 0.0);
$discount = (float)($_GET['discount'] ?? 0.0);

$priceToInt = $price * 100;
$discount = $discount / 100;

if ($priceToInt > 0 && $discount > 0) {
    $final = $priceToInt - ($priceToInt * $discount);
    $discountValue = $priceToInt * $discount;
    $finalFormatted = number_format($final / 100, 2, ',', '.');
    $discountValueFormatted = number_format($discountValue / 100, 2, ',', '.');
    echo "
        <div>
            <p>O valor final é: R\${$finalFormatted}</p>
            <p>O total em descontos é de: R\${$discountValueFormatted}</p>
        </div>
    ";
}
?>
</body>
</html>
