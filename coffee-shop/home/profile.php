<?php
session_start();
if (!isset($_SESSION['user']) && !empty($_COOKIE['user'])) {
    $_SESSION['user'] = $_COOKIE['user'];
}
if (!isset($_SESSION['user'])) {
    $_SESSION['message'] = 'Please log in to view your profile.';
    header('Location: /coffee-shop/home/login.php');
    exit;
}
$username = htmlspecialchars($_SESSION['user']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Rye&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="/coffee-shop/assets/css/style.css">
    <title>OrderBrew - Profile</title>
</head>
<body>
    <header>
        <nav>
            <div class="brand-name">
                <h1>OrderBrew</h1>
            </div>
            <div class="nav-links">
                <a href="/coffee-shop/home/main.php">Home</a>
                <a href="/coffee-shop/home/deals.php">deals</a>
                <a href="/coffee-shop/home/more.php">Drinks</a>
                <a href="#About">About Us</a>
            <div class="info">
                <a href="/coffee-shop/home/cart.php">
                    <i class="fa-solid fa-cart-shopping"></i>
                </a>
                <a href="/coffee-shop/home/logout.php">
                    <i class="fa-solid fa-right-from-bracket"></i>
                </a>
            </div>
            </div>
        </nav>
    </header>
    <section class="login-page">
        <div class="login-card">
            <h1>Profile</h1>
            <p style="color: #fff; text-align:center;">Logged in as <strong><?php echo $username; ?></strong></p>
            <div style="text-align:center; margin-top:20px;">
                <a class="text-1" href="/coffee-shop/home/logout.php">Logout</a>
                <a class="text-2" href="/coffee-shop/home/main.php">Back to Menu</a>
            </div>
        </div>
    </section>
</body>
</html>
