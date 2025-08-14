<?php
include('connect.php');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';

if(isset($_POST["submit"])){

    $useremail =$_POST['email'];
    $checksql ="SELECT * FROM users WHERE email='$useremail'";
    $checkresult = mysqli_query($conn, $checksql);
    if(mysqli_num_rows($checkresult) == 0){
        $verificationcode = rand(100000, 999999);
        session_start();
        $_SESSION['start'] = time();
        $_SESSION['vlexpire'] = $_SESSION['start'] + (4 * 60);
        $_SESSION['emailvalidation'] = $verificationcode;
    
        $_SESSION['email'] = $conn -> real_escape_string($_POST['email']);
        $userPassword = $conn -> real_escape_string($_POST['password']);
        
        $hashedPassword = password_hash($userPassword, PASSWORD_DEFAULT);
        $_SESSION['password'] = $hashedPassword;
    
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'findroomnp@gmail.com';
        $mail->Password = 'uhty dkrt kish gwfz';
        $mail->SMTPSecure = 'ssl';
        $mail->Port = 465;
    
        $mail->setFrom('findroomnp@gmail.com');
        $mail->addAddress($_POST["email"]);
        $mail->isHTML(true);
        $mail->Subject = "[Timely.com Email Verification]";
        $mail->Body = "<p>Your verification code for account registration is <b style='font-size:24px;margin-left:20px;'><br>$verificationcode</b><br>Please do not share this message with anyone<br><br>Thank you for your time<br>Timely.com</p>";
        $mail->send();
        echo
        "
        <script>
            alert('Verification CODE has been sent to your registered Email ID');
            document.location.href = 'verifyacc.php';
        </script>
        ";
    }
    else{
        echo "<script> alert('Email already exist!');
        document.location.href = 'signup.php';
        </script>";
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
        <div class="inp">
            <form method="post" autocomplete="off">
                <label for="username">Enter email:</label>
                <input type="email" id="email" name="email" required>
                
                <label for="password">Enter password:</label>
                <input type="password" id="password" name="password" required>

                <label for="confirm-password">Confirm Password:</label>
                <input type="password" id="confirm-password" name="confirm-password" required>
                
                <button type="submit" name="submit">Sign Up</button>
                <p>Already have account? <a href="login.php" class="login">Login</a></p>
            </form>
        </div>
    </div>
</body>
</html>

