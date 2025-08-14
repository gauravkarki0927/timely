<?php
include('connect.php');

session_start();
if(empty($_SESSION['email'])){
    header('Location:signup.php');
}

$now = time();
date_default_timezone_set('Asia/Kathmandu');
if($now > $_SESSION['vlexpire']){
    session_destroy();
    echo "
    <script>alert('The CODE has been expired!');
    document.location.href = 'signup.php';
    </script>";
}
if(!isset($_SESSION['expiresat'])) {
    $expire = time() + 240;
    $_SESSION['expiresat'] = date("H:i:s", $expire);
}

$verify= $_SESSION['emailvalidation'];

$email = $_SESSION['email'];
$pass =$_SESSION['password'];

if($_SERVER['REQUEST_METHOD']=='POST'){
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    $code =$_POST['code'];
    if(!isset($_SESSION['usersteps'])) {
        $_SESSION['usersteps'] = 5;
    }
    if($_SESSION['usersteps'] > 1){
        $_SESSION['usersteps'] = $_SESSION['usersteps'] - 1;
        if($code==$verify){
            $sql = "INSERT INTO users ( email, password) VALUES ('$email','$pass')";
            if ($conn->query($sql) === TRUE) {
                echo
                    "
                    <script>
                        alert('Your account has been created successfully');
                        document.location.href = 'login.php';
                    </script>
                    ";
            }
            else{
                $conn->close();
            }
        }
        else{
            echo "<script> alert('Verification CODE not matched ".$_SESSION['usersteps']." attempts remaining!');</script>";
        }
    }
    else{
        echo "<script> alert('No any attempts left, try again later.');
        document.location.href = 'signup.php';
        </script>";
        session_destroy();
    }
    
}
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" type="text/css" href="login.css">
</head>
<body>
    <div class="login-container">
        <div class="logo">
            <img src="mylogo.jpg">
        </div>
        <div class="serve">
            <h4>Email Verification</h4>
            <p class="msg">Verify your email or OTP will expire at [<?php echo $_SESSION['expiresat']; ?>] </p>
        </div>
        <div class="inp">
            <form method="post" autocomplete="off">
                <label for="otp">One Time Password:</label>
                <input type="text" id="otp" name="code" required>
                <button type="submit" name="submit">Sign Up</button>
            </form>
        </div>
    </div>
</body>
</html>
