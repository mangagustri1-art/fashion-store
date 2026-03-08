<?php
namespace Models;

use Config\Database;
use PDO;

class BaseModel {

    protected PDO $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }
}