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
            <p class="msg">Provide the verification code we send to <br> verify your email</p>
        </div>
        <div class="inp">
            <form action="/login" method="post">
                <label for="otp">One Time Password:</label>
                <input type="text" id="otp" name="otp" required>
                <button type="submit">Next</button>
            </form>
        </div>
    </div>
</body>
</html>
