<?php
require_once "../config/Database.php";
require_once "../interfaces/CrudInterface.php";
require_once "../models/Product.php";

use Models\Product;

$product = new Product();

$product->create([
    'name' => 'Kaos Polos',
    'price' => 50000,
    'stock' => 20,
    'size' => 'L',
    'category' => 'Pria'
]);

echo "Data berhasil ditambahkan!";
