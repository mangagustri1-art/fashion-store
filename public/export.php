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
$data = $product->read();

$content = "LAPORAN KERANJANG BELANJA\n\n";

if(isset($_SESSION['cart']) && count($_SESSION['cart']) > 0){

    $total = 0;

    foreach($_SESSION['cart'] as $cart_id){

        foreach($data as $row){

            if($row['id'] == $cart_id){

                $content .= $row['name']." - ".$row['price']."\n";
                $total += $row['price'];

            }
        }
    }

    $content .= "\nTotal: ".$total;

} else {

    $content .= "Keranjang kosong.";
}

// HEADER DOWNLOAD OTOMATIS
header("Content-Type: text/plain");
header("Content-Disposition: attachment; filename=laporan.txt");

echo $content;
exit;
?>