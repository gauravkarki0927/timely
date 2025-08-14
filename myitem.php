<?php
include('connect.php');
include('nav.php');
if(empty($_SESSION['users'])){
    header('Location:login.php');
}
$uid = $_SESSION['users'];
$user = $_SESSION['email'];

$payment_id = rand(100000, 999999);
$_SESSION['orderpaymentid'] = $payment_id;
$secretKey = "8gBm/:&EnhH.1/q";

if (isset($_POST['submit'])) {
    $productid = $_POST['pid'];
    $color = $_POST['setColor'];

    $query = $conn->prepare("SELECT * FROM products WHERE pid = ?");
    $query->bind_param("s", $productid);
    $query->execute();
    $result = $query->get_result();

    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $pName = $row['productName'];
            $pPrice = $row['productPrice'];
            $pBrand = $row['productBrand'];
            $image = $row['productImages'];
            $arrayImage = json_decode($image, true);

            if (is_array($arrayImage) && !empty($arrayImage)) {
                $firstImage = htmlspecialchars($arrayImage[0]);
            }
        }

        $sql = $conn->prepare("INSERT INTO mycart (uid, pid, productName, productPrice, productColor, productBrand, productImage, paymentid) VALUES (?,?, ?, ?, ?, ?, ?, ?)");
        $sql->bind_param("ssssssss", $uid, $productid, $pName, $pPrice, $color, $pBrand, $firstImage,  $payment_id);
        $result = $sql->execute();

        if ($result) {
            echo "<script>alert('Item added to the cart section');</script>";
        } else {
            echo "<script>alert('Failed to add item to the cart');</script>";
        }
    } else {
        echo "<script>alert('Product not found');</script>";
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="myitem.css">
    <script src="https://kit.fontawesome.com/524c5a650e.js" crossorigin="anonymous"></script>
    <script type="text/javascript">
    function removeCart(id){
    sts = confirm("Are you sure you want to remove this item from your cart list ?");
    if(sts){
        document.location.href=`removecart.php?cid=${id}`;
        return true;
    }
    }
    </script>
</head>

<body>
<div class="pays">
        <table class="cont" cellspacing="0" cellpadding="0" border="1">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Total Products</th>
                    <th>Total Price</th>
                    <th>Pay with</th>
                </tr>
            </thead>
            <tbody>
                <?php

                    $sql = "SELECT SUM(cartid) AS cart FROM mycart where uid='$uid' AND payment=0";
                    $result = mysqli_query($conn, $sql);
                    if($result){
                        while($row=mysqli_fetch_assoc($result)){
                            $cartid =$row['cart'];
                        }
                    }

                    $sql1 = "SELECT COUNT(*) AS total_prod FROM mycart where uid='$uid' AND payment=0";
                    $result1 = mysqli_query($conn, $sql1);
                    if($result1){
                        while($row1=mysqli_fetch_assoc($result1)){
                            $totalp =$row1['total_prod'];
                        }
                    }
                    $sql2 = "SELECT SUM(productPrice) AS total_sum FROM mycart where uid='$uid' AND payment=0";
                    $result2 = mysqli_query($conn, $sql2);
                    if($result2){
                        while($row2=mysqli_fetch_assoc($result2)){
                            $totalprice =$row2['total_sum'];
                        }
                    }
                    
                    $paymentforkhalti = $totalprice * 100;
                    $message = "total_amount=$totalprice,transaction_uuid=$payment_id,product_code=EPAYTEST";
                    $sign = hash_hmac('sha256', $message, $secretKey, true);
                    $hashedValue = base64_encode($sign);

                    echo"
                    <tr>
                        <td>".$user."</td>
                        <td>".$totalp."</td>
                        <td>$".$totalprice."</td>
                        <td class='pay'>
                            <form action='khalti.php'  method='POST'>
                                <input type='hidden' value='".$payment_id."' name='product_id'>
                                <input type='hidden' value='".$paymentforkhalti."' name='amount'>
                                <input type='hidden' value='http://localhost/timely/paymentverification.php' name='return_url'>
                                <button type='submit' id='payment-button' name='esewapay'><img src='khalti.jpg'></button>
                            </form>
                            <form action='https://rc-epay.esewa.com.np/api/epay/main/v2/form' method='POST'>
                                <input type='hidden' id='amount' name='amount' value='".$totalprice."' required>
                                <input type='hidden' id='tax_amount' name='tax_amount' value ='0' required>
                                <input type='hidden' id='total_amount' name='total_amount' value='".$totalprice."' required>
                                <input type='hidden' id='transaction_uuid' name='transaction_uuid' value='".$payment_id."' required>
                                <input type='hidden' id='product_code' name='product_code' value ='EPAYTEST' required>
                                <input type='hidden' id='product_service_charge' name='product_service_charge' value='0' required>
                                <input type='hidden' id='product_delivery_charge' name='product_delivery_charge' value='0' required>
                                <input type='hidden' id='success_url' name='success_url' value='http://localhost/timely/esewapaymentsuccess.php' required>
                                <input type='hidden' id='failure_url' name='failure_url' value='http://localhost/timely/esewapaymentfailed.php' required>
                                <input type='hidden' id='signed_field_names' name='signed_field_names' value='total_amount,transaction_uuid,product_code' required>
                                <input type='hidden' id='signature' name='signature' value='".$hashedValue."' required>
                                <button type='submit' name='submit' id='esewa'><img src='esewa_og.webp'></button>
                            </form>
                            <a href='paypalpayment.php'><img class='paypal' src='paypal.webp'></a>
                        </td>
                        </tr>";
            ?>
            </tbody>
        </table>
    </div>

    <div class="list" id="list">
        <table class="cont" cellspacing="0" cellpadding="0" border="1">
            <thead>
                <tr>
                    <th>Remove</th>
                    <th>CartId</th>
                    <th>ProductId</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Color</th>
                    <th>Brand</th>
                    <th>Image</th>
                </tr>
            </thead>
            <tbody>
                <?php
            $sql = "SELECT * FROM mycart where uid='$uid' AND payment=0 ORDER BY cartid DESC";
            $result = mysqli_query($conn, $sql);
            if($result){
                while($row=mysqli_fetch_assoc($result)){
                    $cartid =$row['cartid'];
                    $pid=$row['pid'];
                    $productName =$row['productName'];
                    $productPrice =$row['productPrice'];
                    $productColor =$row['productColor'];
                    $productBrand =$row['productBrand'];
                    $productImage =$row['productImage'];
                    
                    $productid = rand(100000, 999999);
                    echo"
                    <tr>
                        <td class='remove'><i class='fa-solid fa-trash-can' onclick='removeCart(".$cartid.")'></i></td>
                        <td>".$cartid."</td>
                        <td>".$pid."</td>
                        <td>".$productName."</td>
                        <td>$".$productPrice."</td>
                        <td>".$productColor."</td>
                        <td>".$productBrand."</td>
                        <td class='picture'><img src='".$productImage."'></td>
                        </tr>";
                    }
            }
            ?>
            </tbody>
        </table>
    </div>
</body>

</html>