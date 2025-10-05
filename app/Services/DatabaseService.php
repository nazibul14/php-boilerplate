<?php

namespace App\Services;

use PDO;

class DatabaseService
{
    private PDO $connection;

    public function __construct(array $config)
    {
        $host = $config['host'];
        $port = $config['port'];
        $dbname = $config['name'];
        $user = $config['user'];
        $pass = $config['pass'];
        $charset = $config['charset'];

        $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=$charset";
        $this->connection = new PDO($dsn, $user, $pass);
        $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    public function getConnection()
    {
        return $this->connection;
    }
}