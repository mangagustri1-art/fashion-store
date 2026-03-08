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
if(!isset($_GET['id'])){
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

// Ambil semua data
$data = $product->read();
$selected = null;

// Cari produk berdasarkan ID
foreach($data as $row){
    if($row['id'] == $id){
        $selected = $row;
        break;
    }
}

// Jika produk tidak ditemukan
if($selected == null){
    echo "Produk tidak ditemukan!";
    exit;
}

// Jika tombol update ditekan
if(isset($_POST['update'])){

    $product->update($id, [
        'name' => $_POST['name'],
        'price' => $_POST['price'],
        'stock' => $_POST['stock'],
        'size' => $_POST['size'],
        'category' => $_POST['category']
    ]);

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Produk</title>
</head>

<body style="background:#f2f2f2; font-family:Arial;">

<div style="
width:400px;
margin:auto;
margin-top:80px;
background:white;
padding:25px;
border-radius:10px;
box-shadow:0px 0px 10px #ccc;
">

<h2 style="text-align:center;">Edit Produk</h2>

<form method="POST">

<p>
Nama:<br>
<input type="text" name="name" value="<?= $selected['name']; ?>" style="width:100%; padding:6px;">
</p>

<p>
Harga:<br>
<input type="number" name="price" value="<?= $selected['price']; ?>" style="width:100%; padding:6px;">
</p>

<p>
Stock:<br>
<input type="number" name="stock" value="<?= $selected['stock']; ?>" style="width:100%; padding:6px;">
</p>

<p>
Size:<br>
<input type="text" name="size" value="<?= $selected['size']; ?>" style="width:100%; padding:6px;">
</p>

<p>
Kategori:<br>
<input type="text" name="category" value="<?= $selected['category']; ?>" style="width:100%; padding:6px;">
</p>

<button type="submit" name="update" style="
background-color:blue;
color:white;
padding:8px 15px;
border:none;
border-radius:5px;
">
Update
</button>

</form>

<br>
<a href="index.php">Kembali ke Daftar Produk</a>

</div>

</body>
</html>