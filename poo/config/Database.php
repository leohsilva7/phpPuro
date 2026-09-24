<?php

class Database
{
    private const string HOST = 'skill17-mysql';
    private const string USERNAME = 'root';
    private const string PASSWORD = 'root';
    private const string DB = 'todo_db';
    public mysqli $con;

    function __construct()
    {
        $this->connect();
    }

    private function connect(): void
    {
        $this->con = new mysqli(self::HOST, self::USERNAME, self::PASSWORD, self::DB, 3306);
        if ($this->con->connect_error) {
            echo "Erro de Conexão" . $this->con->error;
        }
    }
}
