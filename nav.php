<?php
include('connect.php');
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Navigation</title>
    <link rel="stylesheet" href="nav.css">
    <script src="https://kit.fontawesome.com/524c5a650e.js" crossorigin="anonymous"></script>
</head>
<body>
<nav>
        <div class="logo">
            <img src="mylogo.jpg">
            <p>Timely</p>
        </div>
        <ul>
            <?php
            if(!empty($_SESSION['users'])){
                echo '
                    <li><a class="navlink" href="index.php">Home</a></li>
                    <li><a class="navlink" href="about.php">About</a></li>
                    <li><a class="navlink" href="product.php">Products</a></li>
                    <li><a class="navlink" href="myitem.php">Cart<i class="fa-solid fa-cart-plus"></i></a></li>
                    <li><a class="navlink" href="logout.php">Log<i class="fa-solid fa-power-off"></i></a></li>
                ';
            }
            else{
                echo '
                    <li><a class="navlink" href="index.php">Home</a></li>
                    <li><a class="navlink" href="about.php">About</a></li>
                    <li><a class="navlink" href="product.php">Products</a></li>
                    <li><a class="navlink" href="login.php">Log In</a></li>
                ';
            }
            ?> 
        </ul>
    </nav>
</body>
</html>