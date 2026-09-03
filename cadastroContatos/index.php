<?php
declare(strict_types=1);

$content = [];
if (file_exists('contatos.json')) {
    $content = json_decode(file_get_contents('contatos.json'), true);
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['name']) || !isset($_POST['email']) || !isset($_POST['phone_number'])) {
        echo "<p style='color: red'>Erro! Preencha todos os campos</p>";
        exit;
    }
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phoneNumber = $_POST['phone_number'];
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<p style='color: red'>Erro! Email Inválido</p>";
        exit;
    }
    $newContact = [
        'name' => $name,
        'email' => $email,
        'phone_number' => $phoneNumber,
    ];
    $content[] = $newContact;
    file_put_contents('contatos.json', json_encode($content, JSON_PRETTY_PRINT));
}
?>
<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Cadastro de Contatos</title>
</head>
<body>
<h1>Cadastro de Contatos</h1>
<form action="index.php" method="post">
    <label for="nome-id">Nome: </label>
    <input type="text" name="name" id="nome-id" required>

    <label for="email-id">Email: </label>
    <input type="text" name="email" id="email-id" required>

    <label for="numero-id">Número de Telefone: </label>
    <input type="text" name="phone_number" id="numero-id" required>

    <button type="submit">Cadastrar</button>
</form>
<table>
    <thead>
    <tr>
        <th scope="col">Nome</th>
        <th scope="col">Email</th>
        <th scope="col">Telefone</th>
    </tr>
    </thead>
    <tbody>
    <?php if (!empty($content)): ?>
        <?php foreach ($content as $contact): ?>
            <tr>
                <th scope="row"><?= $contact['name'] ?></th>
                <td><?= $contact['email'] ?></td>
                <td><?= $contact['phone_number'] ?></td>
            </tr>
        <?php endforeach; ?>
    <?php endif; ?>
    </tbody>
</table>
</body>
</html>
