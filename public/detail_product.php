<?php 
session_start();

require_once "../config/Database.php";
require_once "../interfaces/CrudInterface.php";
require_once "../models/Product.php";

use Models\Product;

$product = new Product();

// cek id produk
if(!isset($_GET['id'])){
    echo "Produk tidak ditemukan.";
    exit;
}

$id = $_GET['id'];
$row = $product->getById($id);

// jika produk tidak ada
if(!$row){
    echo "Produk tidak ditemukan.";
    exit;
}

// proses tambah ke keranjang
if(isset($_POST['add_to_cart'])){

    $size = $_POST['size'];

    $_SESSION['cart'][] = [
        "id" => $row['id'],
        "name" => $row['name'],
        "price" => $row['price'],
        "size" => $size
    ];

    header("Location: cart.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Detail Produk</title>

<style>

body{
    font-family: Arial, sans-serif;
    background:#f2f2f2;
}

/* kotak detail produk */
.container{
    width:400px;
    margin:120px auto;
    background:white;
    padding:30px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,0.2);
}

/* judul tengah */
h2{
    text-align:center;
}

/* tombol */
button{
    padding:10px 15px;
    cursor:pointer;
}

</style>

</head>
<body>

<div class="container">

<h2>Detail Produk</h2>

<p><b>Nama Produk:</b> <?= $row['name']; ?></p>
<p><b>Harga:</b> Rp <?= number_format($row['price']); ?></p>
<p><b>Stok:</b> <?= $row['stock']; ?></p>

<form method="POST">

<label>Pilih Ukuran:</label><br><br>

<select name="size" required>
    <option value="">-- Pilih Ukuran --</option>
    <option value="S">S</option>
    <option value="M">M</option>
    <option value="L">L</option>
    <option value="XL">XL</option>
</select>

<br><br>

<button type="submit" name="add_to_cart">Tambah ke Keranjang</button>

</form>

<br>

<a href="index.php">Kembali ke Toko</a>

</div>

</body>
</html>