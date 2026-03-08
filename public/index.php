<?php  
session_start();

require_once "../config/Database.php";
require_once "../interfaces/CrudInterface.php";
require_once "../models/Product.php";

use Models\Product;

$product = new Product();
$data = $product->read();
?>

<!DOCTYPE html>
<html>
<head>
<title>Fashion Store</title>
</head>

<body style="background-color:#f2f2f2; font-family:Arial;">

<center>

<!-- HEADER TOKO -->
<div style="
background-color:#4CAF50;
color:white;
padding:15px;
width:750px;
border-radius:10px;
font-size:28px;
font-weight:bold;
">
Fashion Store Online
</div>

<br>

<!-- LOGIN MENU -->
<p>

<?php if(isset($_SESSION['admin'])): ?>

Login sebagai: <b>Admin</b> |
<a href="logout.php">Logout</a>

<?php else: ?>

<a href="login.php">Login Admin</a>

<?php endif; ?>

</p>


<!-- MENU ADMIN -->
<?php if(isset($_SESSION['admin'])): ?>

<a href="add_product.php">Tambah Produk</a> |
<a href="export.php">Export Laporan</a>

<?php endif; ?>


<!-- MENU PEMBELI -->
<?php if(!isset($_SESSION['admin'])): ?>

 | <a href="cart.php">Lihat Keranjang</a>

<?php endif; ?>

<br><br>

<!-- CONTAINER PRODUK -->
<div style="
background-color:#2196F3;
padding:15px;
width:750px;
border-radius:10px;
color:white;
">

<h2 style="margin-top:0;">Daftar Produk</h2>

<table border="1" cellpadding="10" cellspacing="0" width="100%"
style="
background-color:white;
color:black;
border-collapse:collapse;
">

<tr style="background-color:#eeeeee; font-weight:bold;">
<th>Nama Produk</th>
<th>Harga</th>
<th>Stock</th>
<th>Aksi</th>
</tr>

<?php if(!empty($data)): ?>

<?php foreach($data as $row): ?>

<tr>

<td><?= htmlspecialchars($row['name']); ?></td>

<td>
Rp <?= number_format($row['price'],0,',','.'); ?>
</td>

<td>
<?= $row['stock']; ?>
</td>

<td align="center">

<?php if(isset($_SESSION['admin'])): ?>

<a href="edit.php?id=<?= $row['id']; ?>" 
style="
background-color:blue;
color:white;
padding:6px 12px;
text-decoration:none;
border-radius:4px;
margin-right:5px;
">
Edit
</a>

<a href="delete.php?id=<?= $row['id']; ?>"
onclick="return confirm('Yakin hapus produk?')"
style="
background-color:red;
color:white;
padding:6px 12px;
text-decoration:none;
border-radius:4px;
">
Hapus
</a>

<?php else: ?>

<a href="detail_product.php?id=<?= $row['id']; ?>"
style="
background-color:green;
color:white;
padding:6px 12px;
text-decoration:none;
border-radius:4px;
">
Lihat Detail
</a>

<?php endif; ?>

</td>

</tr>

<?php endforeach; ?>

<?php else: ?>

<tr>
<td colspan="4" align="center">Belum ada produk</td>
</tr>

<?php endif; ?>

</table>

</div>



</center>

</body>
</html>