<?php
include('connect.php');
if(!empty($_GET['paymentid']) && ($_GET['total']) && ($_GET['cid'])){
    $product_id= $_GET['paymentid'];
    $paymentforkhalti = $_GET['total'];
    $cid = $_GET['cid'];
    $sql = "UPDATE mycart SET paymentid='$product_id' where cartid='$cid'";
    $result = mysqli_query($conn, $sql);
    if(!$result){
        header('Location: myitem.php');
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<form action="khalti.php" method="POST">
    <input type="hidden" value="<?php echo $product_id; ?>" name="product_id">
    <input type="hidden" value="<?php echo $paymentforkhalti; ?>" name="amount">
    <input type="hidden" value="http://localhost/timely/paymentverification.php" name="return_url">
    <button type="submit" id="payment-button" name="esewapay"><img src="khalti.jpg" width="100px"></button>
</form>
</body>
</html>