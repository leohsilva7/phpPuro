<?php
declare(strict_types=1);

$host = 'localhost';
$username = 'competidor';
$password = 'senaisp';
$db = 'php_puro';

$con = new mysqli($host, $username, $password, $db, 3306);

if ($con->connect_error) {
    die("Erro de Conexão" . $con->connect_error);
}
//echo "Conectado";