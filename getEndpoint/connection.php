<?php
declare(strict_types=1);

const HOST = 'localhost';
const USERNAME = 'root';
const PASSWORD = 'root';
const DB = 'read_api';

$con = new mysqli(HOST, USERNAME, PASSWORD, DB, 3307);

if ($con->connect_error) {
    die("Erro de Conexão" . $con->connect_error);
}
//echo "Conectado";