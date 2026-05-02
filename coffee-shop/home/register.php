<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/coffee-shop/assets/css/style.css">
    <title>OrderBrews</title>
</head>
<body>
    <section class="Register-form">
    <div class="wrapper">
        <form id="registerForm" action="" method="post">
            <h1>Register</h1>
            <div id="authMessage"></div>
            <div class="input-box">
                <input type="text" id="registerUsername" name="username" placeholder="Username" required>
            </div>

            <div class="input-box">
                <input type="email" id="registerEmail" name="email" placeholder="Email" required>
            </div>
            <div class="input-box">
                <input type="password" id="registerPassword" name="password" placeholder="Password" required>
            </div>

            <div class="input-box">
                <input type="password" id="registerConfirmPassword" name="confirm_password" placeholder="Confirm Password" required>
            </div>

            <button type="submit" class="btn">Register</button>

            <div class="register-link">
                <p>Already have an account? <a href="/coffee-shop/home/login.php">Login</a></p>
            </div>
        </form>
    </div>
    </section>
    <script src="/coffee-shop/assets/css/js/script.js"></script>
</body>
</html>