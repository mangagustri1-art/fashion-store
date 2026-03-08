<?php
namespace Models;

use Config\Database;
use Interfaces\CrudInterface;
use PDO;

class Product implements CrudInterface {

    protected PDO $conn;
    protected string $table = "products";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    // CREATE PRODUCT
    public function create(array $data) {
        $sql = "INSERT INTO products (name, price, stock, size, category)
                VALUES (:name, :price, :stock, :size, :category)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($data);
    }

    // READ ALL PRODUCTS
    public function read() {
        $sql = "SELECT * FROM products";
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // GET PRODUCT BY ID (dipakai detail_product.php)
    public function getById($id) {
        $sql = "SELECT * FROM products WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // UPDATE PRODUCT
    public function update(int $id, array $data) {
        $data['id'] = $id;

        $sql = "UPDATE products SET
                name = :name,
                price = :price,
                stock = :stock,
                size = :size,
                category = :category
                WHERE id = :id";

        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($data);
    }

    // DELETE PRODUCT
    public function delete(int $id) {
        $sql = "DELETE FROM products WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$id]);
    }
}