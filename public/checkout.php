<?php
session_start();

// kosongkan keranjang setelah checkout
unset($_SESSION['cart']);
?>

<!DOCTYPE html>
<html>
<head>
<title>Checkout</title>

<style>

body{
    font-family: Arial, sans-serif;
    background:#f2f2f2;
}

/* kotak tengah */
.container{
    width:400px;
    margin:150px auto;
    background:white;
    padding:40px;
    text-align:center;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,0.2);
}

/* tombol */
.btn{
    display:inline-block;
    margin-top:20px;
    padding:10px 20px;
    background:green;
    color:white;
    text-decoration:none;
    border-radius:5px;
}

</style>

</head>
<body>

<div class="container">

<h2>Checkout Berhasil</h2>

<p>Terima kasih sudah berbelanja.</p>

<a href="index.php" class="btn">Kembali ke Toko</a>

</div>

</body>
</html>