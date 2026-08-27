<?php
const HOST = 'localhost';
const USERNAME = 'root';
const PASSWORD = 'root';
const DB = 'php_puro';

$conn = new mysqli(HOST, USERNAME, PASSWORD, DB, 3306);

if ($conn->connect_error) {
    echo "Erro na conexão";
    exit;
}
//echo "Conexão Estabelecida com Sucesso!";