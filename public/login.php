<?php
session_start();

require_once "../config/Database.php";

use Config\Database;

$conn = (new Database())->connect();

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = "SELECT * FROM users 
              WHERE username = :username 
              AND password = :password 
              AND role = 'admin'";

    $stmt = $conn->prepare($query);
    $stmt->bindParam(":username", $username);
    $stmt->bindParam(":password", $password);
    $stmt->execute();

    if($stmt->rowCount() > 0){

        $_SESSION['admin'] = true;
        header("Location: index.php");
        exit;

    } else {
        echo "Login gagal!";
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

<h2 style="text-align:center;">Login Admin</h2>

<form method="POST" action="store_product.php"></form>

<form method="POST">
Username: <input type="text" name="username"><br><br>
Password: <input type="password" name="password"><br><br>
<button name="login">Login</button>
</form>