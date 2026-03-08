<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
<title>Keranjang Belanja</title>

<style>
body{
    font-family: Arial;
    background:#f2f2f2;
}

.container{
    width:600px;
    margin:80px auto;
    background:white;
    padding:30px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,0.2);
}

table{
    width:100%;
    border-collapse:collapse;
}

table, th, td{
    border:1px solid #ccc;
    padding:10px;
}

th{
    background:#eee;
}

.btn{
    padding:10px 15px;
    text-decoration:none;
    border-radius:5px;
}

.checkout{
    background:green;
    color:white;
}

.back{
    background:gray;
    color:white;
}
</style>

</head>
<body>

<div class="container">

<h2>Keranjang Belanja</h2>

<?php if(!empty($_SESSION['cart'])){ ?>

<table>
<tr>
    <th>Produk</th>
    <th>Harga</th>
    <th>Ukuran</th>
</tr>

<?php 
$total = 0;
foreach($_SESSION['cart'] as $item){ 
$total += $item['price'];
?>

<tr>
<td><?= $item['name']; ?></td>
<td>Rp <?= number_format($item['price']); ?></td>
<td><?= $item['size']; ?></td>
</tr>

<?php } ?>

<tr>
<td colspan="2"><b>Total</b></td>
<td><b>Rp <?= number_format($total); ?></b></td>
</tr>

</table>

<br>

<!-- tombol checkout -->
<a href="checkout.php" class="btn checkout">Checkout</a>

<?php } else { ?>

<p>Keranjang masih kosong.</p>

<?php } ?>

<br><br>

<a href="index.php" class="btn back">Kembali Belanja</a>

</div>

</body>
</html>