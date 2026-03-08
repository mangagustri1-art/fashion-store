<?php
namespace Config;

use PDO;

class Database {

    private string $host = "127.0.0.1";
    private string $dbname = "fashionstore";
    private string $username = "root";
    private string $password = "";

    public function connect(): PDO {
        return new PDO(
            "mysql:host=127.0.0.1;port=3307;dbname={$this->dbname}",
            $this->username,
            $this->password
        );
    }
}