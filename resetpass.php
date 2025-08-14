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
            <form action="/login" method="post">
                
                <label for="password">Enter new password:</label>
                <input type="password" id="password" name="password" required>

                <label for="confirm-password">Confirm new Password:</label>
                <input type="password" id="confirm-password" name="confirm-password" required>
                
                <button type="submit">Submit</button>
            </form>
        </div>
    </div>
</body>
</html>

