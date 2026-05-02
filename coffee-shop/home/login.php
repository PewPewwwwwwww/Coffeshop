<?php
session_start();
$redirect = $_GET['redirect'] ?? '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $redirect = trim($_POST['redirect'] ?? $redirect);

    if ($username !== '' && $password !== '') {
        $_SESSION['user'] = $username;
        $_SESSION['message'] = 'You are now logged in.';
        header('Location: ' . ($redirect === 'checkout' ? '/coffee-shop/home/checkout.php' : '/coffee-shop/home/main.php'));
        exit;
    }
    $message = 'Please enter both username and password.';
}

$loginMessage = $_SESSION['message'] ?? '';
unset($_SESSION['message']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/coffee-shop/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>OrderBrews</title>
</head>
<body>
    <section class="login-form">
    <div class="wrapper">
        <form id="loginForm" action="" method="post">
            <h1>Login</h1>
            <?php if ($loginMessage): ?>
                <div class="order-success"><?php echo htmlspecialchars($loginMessage); ?></div>
            <?php endif; ?>
            <?php if ($message): ?>
                <div class="order-success"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>
            <div id="authMessage"></div>
            <input type="hidden" name="redirect" value="<?php echo htmlspecialchars($redirect); ?>">
            <div class="input-box">
                <input type="text" id="loginUsername" name="username" placeholder="Username" required>
            </div>
            <div class="input-box">
                <input type="password" id="loginPassword" name="password" placeholder="Password" required>
            </div>
            
            <div class="remember-forgot">
                <label><input type="checkbox">Remember me</label>
                <a href="">Forgot Password</a>
            </div>

            <button type="submit" class="btn">Login</button>

            <div class="register-link">
                <p>Don't have an account? <a href="/coffee-shop/home/register.php">Register</a></p>
            </div>
        </form>
    </div>
    </section>
    <script src="/coffee-shop/assets/css/js/script.js"></script>
</body>
</html>