<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $vogais = ['a', 'e', 'i', 'o', 'u'];
    $inputText = $_POST['text'] ?? '';
    $toArray = str_split($inputText);
    $vogaisCount = 0;
    foreach ($toArray as $char) {
        if (in_array($char, $vogais)) {
            $vogaisCount++;
        }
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
    <title>Contador de Vogais</title>
</head>
<body>
<h1>Contador de Vogais</h1>
<form action="index.php" method="post">
    <input type="text" name="text" required>
    <button type="submit">Enviar</button>
</form>
<?php
echo "<p>O Total de Vogais é: $vogaisCount</p>";
?>
</body>
</html>
