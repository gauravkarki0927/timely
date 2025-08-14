<?php
include('connect.php');
session_start();
if(empty($_SESSION['users'])){
    header('Location:login.php');
}
session_destroy(); 
header('Location: index.php');
?>