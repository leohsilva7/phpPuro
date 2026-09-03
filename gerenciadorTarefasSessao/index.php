<?php
declare(strict_types=1);

session_start();

$tasks = [];
if (isset($_SESSION['tasks'])) {
    $tasks = $_SESSION['tasks'];
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'clear') {
    unset($_SESSION['tasks']);
    $tasks = [];
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $taskTitle = $_POST['title'] ?? '';
    $tasks[] = $taskTitle;
    $_SESSION['tasks'] = $tasks;
}
?>
<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Gerenciador de Tarefas</title>
</head>
<body>
<h1>Gerenciador de Tarefas</h1>
<form action="index.php" method="post">
    <input type="text" name="title" required>
    <button type="submit">Adicionar</button>
</form>
<?php if (!empty($tasks)): ?>
    <form action="index.php" method="post">
        <input type="hidden" name="action" value="clear">
        <button type="submit">Limpar Tarefas</button>
    </form>
<?php endif; ?>
<ul>
    <?php
    foreach ($tasks as $task) {
        echo "
                <li>Título: $task</li>
            ";
    }
    ?>
</ul>
</body>
</html>
