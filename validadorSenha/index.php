<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Validador de Senha Forte</title>
</head>
<body>
<form action="index.php" method="post">
    <label for="password-id">Digite a senha para Verificar</label>
    <input type="password" name="password" id="password-id" required>

    <button type="submit">Verificar</button>
</form>
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';
    $fails = [];
    $served = [];
    $classification = '';

    if (strlen($password) < 8) {
        $fails[] = 'Menos de 8 Caracteres';
    } else {
        $served[] = 'Pelo Menos 8 Caracteres';
    }

    if (!preg_match("/[A-Z]/u", $password)) {
        $fails[] = 'Nenhum Caracter Maiúsculo';
    } else {
        $served[] = 'Pelo Menos um Caracter Maiúsculo';
    }

    if (!preg_match('/[!@#$%¨&*\(){}\[\]]/u', $password)) {
        $fails[] = 'Nenhum Caracter Especial';
    } else {
        $served[] = 'Pelo Menos um Caracter Especial';
    }

    $totalFails = count($fails);
    if ($totalFails === 0) {
        $classification = 'Senha Forte';
    } elseif ($totalFails === 1) {
        $classification = 'Senha Mediana';
    } else {
        $classification = 'Senha Fraca';
    }
}
?>
<?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
    <div>
        <p>Classificação da Senha: <?= $classification ?></p>
        <p>Total de Critérios que Falhou: <?= $totalFails ?></p>
        <h2>Critérios que Falhou:</h2>
        <?php foreach ($fails as $fail): ?>
            <p><?= $fail ?></p>
        <?php endforeach; ?>
        <h2>Critérios que foram Atendidos</h2>
        <?php foreach ($served as $item): ?>
            <p><?= $item ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
</body>
</html>