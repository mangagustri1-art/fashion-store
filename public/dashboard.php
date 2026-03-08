<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}
?>

<h2>Dashboard Admin</h2>
<a href="add_product.php">Tambah Produk</a><br>
<a href="index.php">Lihat Produk</a><br>
<a href="logout.php">Logout</a>