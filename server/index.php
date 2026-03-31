<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delicious</title>
    <link rel="stylesheet" href="./public/style.css">
    <?php include('./client/header.php');?>
</head>
<body >
    
    <?php
session_start();

if(isset($_GET['add'])){

$item = $_GET['name'];
$price = $_GET['price'];
$img = $_GET['img'];

$_SESSION['cart'][] = array(
"name"=>$item,
"price"=>$price,
"img"=>$img
);

header("location:index.php?cart=true");
exit();

}

if(isset($_GET['remove'])){

$key = $_GET['remove'];

unset($_SESSION['cart'][$key]);

header("location:index.php?cart=true");
exit();

}

?>
<?php
     if (isset($_GET['menu'])){
    include('./client/menu.php');
    }
     else if (isset($_GET['contact'])){
    include('./client/contact.php');
    }
     else if (isset($_GET['search'])){
    include('./client/search.php');
    }
     else if (isset($_GET['cart'])){
    include('./client/cart.php');
    }
    else if(isset($_GET['sign'])){
    include('./client/sign.php');
    }
        else{
    include('./client/home.php');
    }

?>
    <?php include('./client/common.php');?>    
</body>

</html>