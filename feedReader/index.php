<?php
declare(strict_types=1);

$category = $_GET['categoria'] ?? '';

$xmlObject = simplexml_load_file('noticias.xml');
$arrayData = json_decode(json_encode($xmlObject), true);

$filteredNews = [];
foreach ($arrayData['noticia'] as $noticia) {
    if (str_contains($noticia['categoria'], $category)) {
        $filteredNews[] = $noticia;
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
    <title>Feed de Notícias</title>
</head>
<body>
<main class="container">
    <?php
    foreach ($filteredNews as $news) {
        echo "
                <div class='news'>
                    <h2 class='news-title'>Título: {$news['titulo']}</h2>
                    <p>Data: {$news['data']}</p>
                    <p>Resumo: {$news['descricao']}</p>
                </div>
            ";
    }
    ?>
</main>
</body>
</html>
