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
            <h4>Forget Password</h4>
            <p class="msg">Provide your registered email for OTP to <br>reset your password</p>
        </div>
        <div class="inp">
            <form action="/login" method="post">
                <label for="otp">Your Email:</label>
                <input type="text" id="otp" name="otp" required>
                <button type="submit">Get OTP</button>
            </form>
        </div>
    </div>
</body>
</html>
