<?php

namespace App\Database;

use \PDO;
use \PDOException;

class Connection
{
    private static $instance;

    public static function getConnection()
    {
        if (!isset(self::$instance)) {
            try {
                $dsn = "mysql:host=".$_ENV['HOST'].";dbname=".$_ENV['DB_NAME'];
                self::$instance = new PDO($dsn, $_ENV['USERNAME'], $_ENV['PASSWORD']);
                self::$instance->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $e) {
                // Em um ambiente de produção, você poderia logar o erro em vez de exibi-lo.
                die("Erro de conexão com o banco de dados: " . $e->getMessage());
            }
        }
        return self::$instance;
    }
}
