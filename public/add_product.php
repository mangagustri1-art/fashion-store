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

$message = "";

if(isset($_POST['submit'])){

    if($_POST['name'] == "" || $_POST['price'] == ""){
        $message = "Data tidak boleh kosong!";
    } else {

        $product->create([
            'name' => $_POST['name'],
            'price' => $_POST['price'],
            'stock' => $_POST['stock'],
            'size' => $_POST['size'],
            'category' => $_POST['category']
        ]);

        $message = "Produk berhasil ditambahkan!";
    }
}
?>

<body style="background-color:#f2f2f2; font-family:Arial;">

<div style="
width:400px;
margin:auto;
margin-top:80px;
background:white;
padding:20px;
border-radius:10px;
box-shadow:0px 0px 10px #ccc;
">

<h2 style="text-align:center;">Tambah Produk</h2>

<form method="POST" action="store_product.php"></form>
    

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Produk</title>
</head>
<body>

<h2>Tambah Produk</h2>

<?php if($message != ""): ?>
    <p><b><?= $message; ?></b></p>
<?php endif; ?>

<form method="POST">
    Nama: <input type="text" name="name"><br><br>
    Harga: <input type="number" name="price"><br><br>
    Stock: <input type="number" name="stock"><br><br>
    Size: <input type="text" name="size"><br><br>
    Kategori: <input type="text" name="category"><br><br>
    <button type="submit" name="submit">Simpan</button>
</form>

<br>
<a href="index.php">Kembali ke Daftar Produk</a>


</body>
</html>