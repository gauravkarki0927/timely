<?php
include('connect.php');
session_start();
// esewa payment integration V2 
if(!empty(($_GET['paymentid']) && ($_GET['total'])&& ($_GET['cid']))){
    $product_id = $_GET['paymentid'];
    $_SESSION['orderpaymentid'] = $product_id;
    $totalamt = $_GET['total'];
    $cid = $_GET['cid'];

    $sql = "UPDATE mycart SET paymentid='$product_id' where cartid='$cid'";
    $result = mysqli_query($conn, $sql);
    if(!$result){
        header('Location: myitem.php');
    }

    $secretKey = "8gBm/:&EnhH.1/q";

    $message = "total_amount=$totalamt,transaction_uuid=$product_id,product_code=EPAYTEST";
    $sign = hash_hmac('sha256', $message, $secretKey, true);
    $hashedValue = base64_encode($sign);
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
<form action="https://rc-epay.esewa.com.np/api/epay/main/v2/form" method="POST">
    <input type="hidden" id="amount" name="amount" value="<?php echo $totalamt; ?>" required>
    <input type="hidden" id="tax_amount" name="tax_amount" value ="0" required>
    <input type="hidden" id="total_amount" name="total_amount" value="<?php echo $totalamt; ?>" required>
    <input type="hidden" id="transaction_uuid" name="transaction_uuid" value="<?php echo $product_id; ?>" required>
    <input type="hidden" id="product_code" name="product_code" value ="EPAYTEST" required>
    <input type="hidden" id="product_service_charge" name="product_service_charge" value="0" required>
    <input type="hidden" id="product_delivery_charge" name="product_delivery_charge" value="0" required>
    <input type="hidden" id="success_url" name="success_url" value="http://localhost/timely/esewapaymentsuccess.php" required>
    <input type="hidden" id="failure_url" name="failure_url" value="http://localhost/timely/esewapaymentfailed.php" required>
    <input type="hidden" id="signed_field_names" name="signed_field_names" value="total_amount,transaction_uuid,product_code" required>
    <input type="hidden" id="signature" name="signature" value="<?php echo $hashedValue; ?>" required>
    <button type="submit" name="submit" id="esewa"><img src='esewa_og.webp' width="100px"></button>
</form>
</body>
</html>