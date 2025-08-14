<?php

include('connect.php');
session_start();
$post = $_SESSION['orderpaymentid'];

date_default_timezone_set('Asia/Kathmandu');
$pday = date('Y-m-d H:i:s');

if (isset($_REQUEST['data'])) {
    $base64_encoded_hash = filter_var($_REQUEST['data']);

    $decoded_hash = base64_decode($base64_encoded_hash);
    $data_array = json_decode($decoded_hash, true);

    if(!empty($data_array['status'])){
        $check = $data_array['status'];
        if($check === "COMPLETE"){
            $sql= "UPDATE mycart SET payment=1, paymentDate='$pday' where paymentid='$post'";
            $result = mysqli_query($conn, $sql);
            if(!$result){
                echo "<script type='text/javascript'>
                alert('Something went wrong!');
                document.location.href = 'myitem.php';
                </script>";
            }
            else{
                echo'
                <div class="display">
                    <div class="inner">
                        <h1>Transaction Alert!</h1>
                        <p class="hello">Your payment has been confirmed and the amount of placed order for postboost has been added to your current account.</p>
                        <i class="fa-solid fa-circle-check"></i>
                        <h4>Thank you for your time.</h4>
                    </div>
                </div>';
            }
        }
    }  
}
?>

<html>
<head>
    <title>Payment</title>
    <script src="https://kit.fontawesome.com/524c5a650e.js" crossorigin="anonymous"></script>
</head>
<body>
    <style>
         html{
            user-select:none;
        }
        .display{
            display:flex;
            justify-content:center;
            align-items:center;
            width:100%;
            height:95vh;
        }
        .display .inner{
            max-width:400px;
            box-sizing:border-box;
            border:1px solid rgba(53, 52, 52, 0.557);
            border-radius:8px;
            padding:38px 24px;
            text-align:center;
        }
        .inner h1{
            margin:0px;
            color:red;
        }
        .inner .hello{
            margin:6px;
            padding:2px;
            font-size:16px;
        }
        .inner i{
            font-size:42px;
            color:rgb(18, 225, 7);
        }
        .inner h4{
            margin:0px;
            padding:4px;
        }
</style>
</body>
</html>