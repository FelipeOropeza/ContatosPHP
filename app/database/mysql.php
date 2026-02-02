<?php

namespace App\Database;

use \PDO;

abstract class MySQL
{
    protected $conexao;

    public function __construct()
    {
        $dsn = "mysql:host=".$_ENV['HOST'].";dbname=".$_ENV['DB_NAME'];

        $this->conexao = new PDO($dsn, $_ENV['USERNAME'], $_ENV['PASSWORD']);
    }

}