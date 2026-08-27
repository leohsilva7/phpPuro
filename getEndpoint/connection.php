<?php
declare(strict_types=1);

const HOST = 'localhost';
const USERNAME = 'competidor';
const PASSWORD = 'senaisp';
const DB = 'php_puro';

$con = new mysqli(HOST, USERNAME, PASSWORD, DB, 3306);

if ($con->connect_error) {
    die("Erro de Conexão" . $con->connect_error);
}
//echo "Conectado";