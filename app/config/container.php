<?php

declare(strict_types=1);

use DI\ContainerBuilder;
use Psr\Container\ContainerInterface;

$containerBuilder = new ContainerBuilder();
$containerBuilder->addDefinitions([
    PDO::class => function (ContainerInterface $container) {
        try {
            $dsn = "mysql:host=".$_ENV['HOST'].";dbname=".$_ENV['DB_NAME'];
            $pdo = new PDO($dsn, $_ENV['USERNAME'], $_ENV['PASSWORD']);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $pdo;
        } catch (PDOException $e) {
            die("Erro de conexão com o banco de dados: " . $e->getMessage());
        }
    }
]);

return $containerBuilder->build();
