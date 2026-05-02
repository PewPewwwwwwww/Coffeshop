<?php
session_start();
if (!isset($_SESSION['user']) && !empty($_COOKIE['user'])) {
    $_SESSION['user'] = $_COOKIE['user'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Rye&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="/coffee-shop/assets/css/style.css">
    <title>OrderBrew</title>
</head>
<body>
    <header>
        <nav>
            <div class="brand-name">
                <h1>OrderBrew</h1>
            </div>

            <div class="nav-links">
                <a href="#home">Home</a>
                <a href="/coffee-shop/home/deals.php">deals</a>
                <a href="/coffee-shop/home/more.php">Drinks</a>
                <a href="#About">About Us</a>

            <div class="info">
                <a href="/coffee-shop/home/cart.php">
                    <i class="fa-solid fa-cart-shopping"></i>
                </a>
                <?php if (isset($_SESSION['user'])): ?>
                    <a href="/coffee-shop/home/profile.php" title="Profile">
                        <i class="fa-regular fa-user"></i>
                    </a>
                    <a href="/coffee-shop/home/logout.php" class="logout-link">Logout</a>
                <?php else: ?>
                    <a href="/coffee-shop/home/login.php" title="Login">
                        <i class="fa-regular fa-user"></i>
                    </a>
                <?php endif; ?>
            </div>
            </div>
        </nav>
    </header>

    <div class="search-bar">
        <input type="text" placeholder="Search for your favorite drink...">
        <button><i class="fa-solid fa-magnifying-glass"></i>search</button>
    </div>

    <section id="drinks" class="section-drinks">
        <h1>Explore Drinks</h1>
        <div class="carousel-container">
            <div class="carousel">
                <img src="/coffee-shop/img/1 (1).png" alt="Drink 1">
                <img src="/coffee-shop/img/1 (2).png" alt="Drink 2">
                <img src="/coffee-shop/img/1 (3).png" alt="Drink 3">
                <img src="/coffee-shop/img/1 (4).png" alt="Drink 4">
                <img src="/coffee-shop/img/1 (5).png" alt="Drink 5">
                <!-- Duplicate for infinite effect -->
                <img src="/coffee-shop/img/1 (1).png" alt="Drink 1">
                <img src="/coffee-shop/img/1 (2).png" alt="Drink 2">
                <img src="/coffee-shop/img/1 (3).png" alt="Drink 3">
                <img src="/coffee-shop/img/1 (4).png" alt="Drink 4">
                <img src="/coffee-shop/img/1 (5).png" alt="Drink 5">
            </div>
        </div>
    </section>

    <section id="list-drinks" class="section-list-drinks">
        <h1>OrderBrew</h1>
        <div class="drink-list">
            <div class="left-column">
                <div class="drink-item">
                    <img src="/coffee-shop/img/1 (1).png" alt="Drink 1">
                    <div class="drink-info">
                        <h2>Espresso</h2>
                        <p>Rich and bold espresso shot.</p>
                        <button class="drink-list-btn">Add to Cart</button>
                    </div>
                </div>
                <div class="drink-item">
                    <img src="/coffee-shop/img/1 (2).png" alt="Drink 2">
                    <div class="drink-info">
                        <h2>Latte</h2>
                        <p>Creamy latte with steamed milk.</p>
                        <button class="drink-list-btn">Add to Cart</button>
                    </div>
                </div>
                <div class="drink-item">
                    <img src="/coffee-shop/img/1 (3).png" alt="Drink 3">
                    <div class="drink-info">
                        <h2>Cappuccino</h2>
                        <p>Frothy cappuccino topped with foam.</p>
                        <button class="drink-list-btn">Add to Cart</button>
                    </div>
                </div>
                <div class="drink-item">
                    <img src="/coffee-shop/img/1 (4).png" alt="Drink 4">
                    <div class="drink-info">
                        <h2>Mocha</h2>
                        <p>Chocolatey mocha delight.</p>
                        <button class="drink-list-btn">Add to Cart</button>
                    </div>
                </div>
                <div class="drink-item">
                    <img src="/coffee-shop/img/1 (5).png" alt="Drink 5">
                    <div class="drink-info">
                        <h2>Americano</h2>
                        <p>Diluted espresso with hot water.</p>
                        <button class="drink-list-btn">Add to Cart</button>
                    </div>
                </div>
            </div>
            <div class="right-column">
                <div class="drink-item">
                    <img src="/coffee-shop/img/1 (1).png" alt="Drink 6">
                    <div class="drink-info">
                        <h2>Macchiato</h2>
                        <p>Espresso with a dollop of foam.</p>
                        <button class="drink-list-btn">Add to Cart</button>
                    </div>
                </div>
                <div class="drink-item">
                    <img src="/coffee-shop/img/1 (2).png" alt="Drink 7">
                    <div class="drink-info">
                        <h2>Frappuccino</h2>
                        <p>Blended iced coffee treat.</p>
                        <button class="drink-list-btn">Add to Cart</button>
                    </div>
                </div>
                <div class="drink-item">
                    <img src="/coffee-shop/img/1 (3).png" alt="Drink 8">
                    <div class="drink-info">
                        <h2>Flat White</h2>
                        <p>Smooth espresso with microfoam.</p>
                        <button class="drink-list-btn">Add to Cart</button>
                    </div>
                </div>
                <div class="drink-item">
                    <img src="/coffee-shop/img/1 (4).png" alt="Drink 9">
                    <div class="drink-info">
                        <h2>Cortado</h2>
                        <p>Equal parts espresso and milk.</p>
                        <button class="drink-list-btn">Add to Cart</button>
                    </div>
                </div>
                <div class="drink-item">
                    <img src="/coffee-shop/img/1 (5).png" alt="Drink 10">
                    <div class="drink-info">
                        <h2>Affogato</h2>
                        <p>Espresso poured over ice cream.</p>
                        <button class="drink-list-btn">Add to Cart</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="see-more">
            <a href="/coffee-shop/home/more.php">See More</a>
        </div>
    </section>

    <script src="/coffee-shop/assets/css/js/script.js"></script>
</body>
</html>