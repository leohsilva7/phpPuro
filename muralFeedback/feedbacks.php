<?php
declare(strict_types=1);
if (empty($_POST['comment']) || empty($_POST['name']) || empty($_POST['grade'])) {
    echo "Todos os campos devem ser preenchidos";
    return;
}

$name = $_POST['name'];
$grade = $_POST['grade'];
$comment = $_POST['comment'];

$toArray = [
    'name' => $name,
    'grade' => $grade,
    'comment' => $comment,
];
unset($name, $grade, $comment);

$currentData = [];
if (file_exists('feedbacks.txt')) {
    $fileContent = file_get_contents('feedbacks.txt');
    if (!empty($fileContent)) {
        $currentData = json_decode($fileContent, true) ?? [];
    }
}

$currentData[] = $toArray;
unset($toArray);

file_put_contents('feedbacks.txt', json_encode($currentData, JSON_PRETTY_PRINT));

$numGrades = count($currentData);
$totalGrades = 0;

foreach ($currentData as $data) {
    $totalGrades += (int)$data['grade'];
}
unset($currentData);

$avg = $totalGrades / $numGrades;
?>
<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Resultado</title>
</head>
<body>
<p>A média é: <?= number_format($avg, 2, ",", '.') ?></p>
</body>
</html>

