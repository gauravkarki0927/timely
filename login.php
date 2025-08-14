<?php 
include 'connect.php'; 

if(isset($_POST['submit'])){
    $email =  $conn -> real_escape_string($_POST['email']);
    $loginpass= $conn -> real_escape_string($_POST['password']);

    $sql = "SELECT * FROM users WHERE email=?";
    $stmt = mysqli_stmt_init($conn);
    if(!mysqli_stmt_prepare($stmt, $sql)){
        echo "Error" . mysqli_error($conn);
    }
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if($result && mysqli_num_rows($result) > 0){
        $row = mysqli_fetch_assoc($result);
        $role =$row['role'];
        if(isset($row['password'])){
            $hashedPasswordFromDB = $row['password'];
            
            if(password_verify($loginpass, $hashedPasswordFromDB)) {
                echo "<script>alert('Login successful');</script>;";

                session_start();
                $id=$row['id'];
                $_SESSION['users'] = $id;
                $_SESSION['email'] = $email;
                
                if ($role === 'Admin') {
                    header('Location:admin.php');
                } else {
                    header('Location:index.php');
                }
            } else {
                echo "<script>alert('User Not Found!');</script>";
            }
        } else {
            echo "<script>alert('User Not Found!');</script>";
        }
    } else {
        echo "<script>alert('User Not Found!');</script>";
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
                <label for="username">Username or email</label>
                <input type="email" id="username" name="email" required>
                
                <div class="line">
                    <label for="password">Password</label>
                    <a href="forgetpass.php" class="forgot-password">Forgot Password?</a>
                </div>
                <input type="password" id="password" name="password" required>
                
                <button type="submit" name="submit">Login</button>
                <p>Not a member? <a href="signup.php" class="login">Sign Up</a></p>
            </form>
        </div>
    </div>
</body>
</html>
