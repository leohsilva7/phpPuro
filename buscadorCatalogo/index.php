<?php
declare(strict_types=1);

$input = trim($_GET['name_title'] ?? '');
$xmlObject = simplexml_load_file('catalogo.xml');
$arrayData = json_decode(json_encode($xmlObject), true);

$resultados = [];

if ($input !== '' && isset($arrayData['record'])) {
    $termoBusca = mb_strtolower($input);

    $resultados = array_filter($arrayData['record'], function (array $livro) use ($termoBusca) {
        $titulo = mb_strtolower($livro['titulo'] ?? '');
        $autor = mb_strtolower($livro['nome_autor'] ?? '');

        return str_contains($titulo, $termoBusca) || str_contains($autor, $termoBusca);
    });
}
?>
<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Formulário de Busca</title>
</head>
<body>
<form action="index.php" method="get">
    <label for="title-name-id">Título/Nome do Autor</label>
    <input type="text" name="name_title" id="title-name-id" required>
    <button type="submit">Buscar</button>
</form>

<?php if ($input !== ''): ?>
    <div class="resultado">
        <h3>Resultados para: "<?= htmlspecialchars($input) ?>"</h3>

        <?php if (!empty($resultados)): ?>
            <p>Foram Encontrados <strong> <?= count($resultados) ?> </strong>iten(s)</p>
            <?php foreach ($resultados as $livro) {
                $desc = strlen($livro['descricao']) > 100 ? substr($livro['descricao'], 0, 100) : $livro['descricao'];
                echo "
                        <div class='livro-item'>
                            <p><strong>Título:</strong> {$livro['titulo']}</p>
                            <p><strong>Autor:</strong> {$livro['nome_autor']}</p>
                            <p><strong>Descrição:</strong> {$desc}</p>
                        </div>
                    ";
            } ?>
        <?php else: ?>
            <p>Nenhum Livro ou Autor Encontrado</p>
        <?php endif; ?>
    </div>
<?php endif; ?>
</body>
</html>