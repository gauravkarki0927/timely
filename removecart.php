<?php
include('connect.php');
session_start();
if(empty($_SESSION['users'])){
    header('Location:login.php');
}
if(isset($_GET['cid'])){
    $id=$_GET['cid'];
    $sql= "DELETE FROM mycart where cartid='$id'";
    $result = mysqli_query($conn, $sql);
    var_dump($result);
    if($result){
        header("Location:myitem.php");
    }
}
?>