<?php 
session_start();

// CEK LOGIN ADMIN
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

require_once "../config/Database.php";
require_once "../interfaces/CrudInterface.php";
require_once "../models/Product.php";

use Models\Product;

$product = new Product();

// Cek apakah ada ID
if(isset($_GET['id'])){

    $id = $_GET['id'];

    // Jalankan delete
    $product->delete($id);
}

// Kembali ke halaman utama
header("Location: index.php");
exit;
?>