<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>TODO List</title>
</head>
<body>
<h1>Tarefas</h1>
<div>
    <form action="index.php?action=store" method="post">
        <label for="title-id">Título da Tarefa:</label>
        <input type="text" name="title" id="title-id" required>

        <button type="submit">Criar</button>
    </form>
</div>
<main class="container">
    <ul>
        <?php if (!empty($tasks)): ?>
            <?php foreach ($tasks as $task): ?>
                <li>
                        <span style="<?= $task['status'] === 'completed' ? 'text-decoration:line-through' : 'none' ?>">
                            <?= $task['title'] ?>
                        </span>
                    <?php if ($task['status'] !== 'completed'): ?>
                        <a href="index.php?action=complete&id=<?= $task['id'] ?>">Completar</a>
                    <?php endif; ?>
                    <a href="index.php?action=destroy&id=<?= $task['id'] ?>">Excluir</a>
                </li>
            <?php endforeach; ?>
        <?php endif; ?>
    </ul>
</main>
</body>
</html>
