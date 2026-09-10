<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    file_put_contents('logs.txt', json_encode([]));
    $contentToArray = [];
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($_POST['action'])) {
    $nivel = $_POST['nivel'];
    $message = $_POST['message'];
    if (trim($message) === '') {
        echo "<p>O campo de mensagem é obrigatório</p>";
        exit;
    }
    $filePath = 'logs.txt';
    if (!file_exists($filePath)) {
        file_put_contents($filePath, json_encode([]));
    }

    $txtContent = file_get_contents($filePath);

    $txtContentToArray = json_decode($txtContent);
    if (!is_array($txtContentToArray)) {
        $txtContentToArray = [];
    }

    $newLog = [
        'nivel' => $nivel,
        'message' => $message,
        'date' => date_create()->format('d/m/y H:i')
    ];
    $txtContentToArray[] = $newLog;
    file_put_contents($filePath, json_encode($txtContentToArray, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}
?>
<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Sistema de Log</title>
</head>
<body>
<form action="index.php" method="post">
    <label for="nivel-id">Nível do Log</label>
    <select name="nivel" id="nivel-id">
        <option value="warning">Warning</option>
        <option value="info">Info</option>
        <option value="error">Error</option>
    </select>
    <label for="message-id">Mensagem do Log</label>
    <input type="text" name="message" id="message-id" required>
    <button type="submit">Gravar Log</button>
</form>
<form action="index.php" method="post">
    <input type="hidden" name="action" value="delete">
    <button type="submit">Apagar Logs</button>
</form>
<?php
$filePath = 'logs.txt';
if (!file_exists($filePath)) {
    file_put_contents($filePath, json_encode([]));
}
$content = file_get_contents($filePath);
$contentToArray = json_decode($content, true);
?>
<table>
    <thead>
    <tr>
        <th scope="col">Nível</th>
        <th scope="col">Mensagem</th>
        <th scope="col">Data</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($contentToArray as $log): ?>
        <tr>
            <th scope="row"><?= $log['nivel'] ?></th>
            <td><?= $log['message'] ?></td>
            <td><?= $log['date'] ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</body>
</html>