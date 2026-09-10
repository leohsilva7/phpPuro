<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Analisador de Texto</title>
</head>
<body>
<form action="index.php" method="post">
    <label for="text-id">Insira um texto</label>
    <textarea name="text" id="text-id"></textarea>
    <button type="submit">Analisar</button>
</form>
<?php
$text = $_POST['text'] ?? '';
if ($text !== '') {
    $textToLower = strtolower($text);
    $totalChar = strlen($textToLower);
    
    $textExplode = explode(" ", $textToLower);
    $totalWords = count($textExplode);

    $longestWord = '';
    foreach ($textExplode as $word) {
        if (strlen($word) > strlen($longestWord)) {
            $longestWord = $word;
        }
    }
    $vowels = ['a', 'e', 'i', 'o', 'u'];
    $totalVowels = 0;
    $textToArray = str_split($textToLower);
    foreach ($textToArray as $char) {
        if (in_array($char, $vowels)) {
            $totalVowels++;
        }
    }

    echo "
        <div>
            <h2>Análise do Texto:</h2>
            <p>Total de Caracteres: {$totalChar}</p>
            <p>Total de Palavras: {$totalWords}</p>
            <p>Maior Palavra do Texto: {$longestWord}</p>
            <p>Total de Vogais no Texto: {$totalVowels}</p>
        </div>
    ";
}
?>
</body>
</html>