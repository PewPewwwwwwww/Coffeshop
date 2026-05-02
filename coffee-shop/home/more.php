<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/coffee-shop/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>OrderBrew</title>
</head>
<body>
    <header>
        <nav>
            <div class="brand-name">
                <h1>OrderBrew</h1>
            </div>

            <div class="nav-links">
                <a href="/coffee-shop/home/main.php">Home</a>
                <a href="#deals">deals</a>
                <a href="#Drinks">Drinks</a>
                <a href="#About">About Us</a>

            <div class="info">
                <a href="/coffee-shop/home/cart.php">
                    <i class="fa-solid fa-cart-shopping"></i>
                </a>
                <a href="/coffee-shop/home/login.php">
                    <i class="fa-regular fa-user"></i>
                </a>
            </div>
            </div>
        </nav>
    </header>

    <section id="Categories" class="section-Categories">
        <div class="Categories-1">
            <h1>Categories</h1>
            <div class="Categories-list">
                <a href="#" onclick="showCategory('All')">All</a>
                <a href="#" onclick="showCategory('Hot-Drinks')">Hot Drinks</a>
                <a href="#" onclick="showCategory('Cold-Drinks')">Cold Drinks</a>
                <a href="#">Pastries</a>
                <a href="">Hot Classic</a>
                <a href="">Hot Specialt</a>
            </div>
        </div>

        <div class="drinks-container">
            <div class="All" id="All">
                <h1>All</h1>
                <div class="list">
                    <div class="item">
                        <img src="/coffee-shop/img/1 (1).png" alt="Drink 1">
                        <h2>Espresso</h2>
                        <p>Rich and bold espresso shot.</p>
                        <button class="drink-list-btn">Add to Cart</button>
                    </div>
                    <div class="item">
                        <img src="/coffee-shop/img/1 (2).png" alt="Drink 2">
                        <h2>Cappuccino</h2>
                        <p>Espresso with steamed milk and foam.</p>
                        <button class="drink-list-btn">Add to Cart</button>
                    </div>
                    <div class="item">
                        <img src="/coffee-shop/img/1 (3).png" alt="Drink 3">
                        <h2>Latte</h2>
                        <p>Smooth blend of espresso and steamed milk.</p>
                        <button class="drink-list-btn">Add to Cart</button>
                    </div>
                    <div class="item">
                        <img src="/coffee-shop/img/1 (4).png" alt="Drink 4">
                        <h2>Mocha</h2>
                        <p>Chocolate-infused espresso with steamed milk.</p>
                        <button class="drink-list-btn">Add to Cart</button>
                    </div>
                    <div class="item">
                        <img src="/coffee-shop/img/1 (5).png" alt="Drink 5">
                        <h2>Americano</h2>
                        <p>Espresso diluted with hot water for a lighter taste.</p>
                        <button class="drink-list-btn">Add to Cart</button>
                    </div>
                </div>
            </div>

            <div class="Hot-Drinks" id="Hot-Drinks" style="display: none;">
                <h1>Hot Drinks</h1>
                <div class="list">
                    <div class="item">
                        <img src="/coffee-shop/img/1 (1).png" alt="Drink 1">
                        <h2>Espresso</h2>
                        <p>Rich and bold espresso shot.</p>
                    </div>
                    <div class="item">
                        <img src="/coffee-shop/img/1 (2).png" alt="Drink 2">
                        <h2>Cappuccino</h2>
                        <p>Espresso with steamed milk and foam.</p>
                    </div>
                    <div class="item">
                        <img src="/coffee-shop/img/1 (3).png" alt="Drink 3">
                        <h2>Latte</h2>
                        <p>Smooth blend of espresso and steamed milk.</p>
                    </div>
                    <div class="item">
                        <img src="/coffee-shop/img/1 (4).png" alt="Drink 4">
                        <h2>Mocha</h2>
                        <p>Chocolate-infused espresso with steamed milk.</p>
                    </div>
                    <div class="item">
                        <img src="/coffee-shop/img/1 (5).png" alt="Drink 5">
                        <h2>Americano</h2>
                        <p>Espresso diluted with hot water for a lighter taste.</p>
                    </div>
                </div>
            </div>

            <div class="Cold-Drinks" id="Cold-Drinks" style="display: none;">
                <h1>Cold Drinks</h1>
                <div class="list">
                    <div class="item">
                        <img src="/coffee-shop/img/1 (6).png" alt="Drink 6">
                        <h2>Iced Coffee</h2>
                        <p>Chilled coffee served over ice.</p>
                    </div>
                    <div class="item">
                        <img src="/coffee-shop/img/1 (7).png" alt="Drink 7">
                        <h2>Iced Latte</h2>
                        <p>Espresso with cold milk and ice.</p>
                    </div>
                    <div class="item">
                        <img src="/coffee-shop/img/1 (8).png" alt="Drink 8">
                        <h2>Frappuccino</h2>
                        <p>Blended coffee drink with ice and toppings.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="/coffee-shop/assets/css/js/script.js"></script>

</body>
</html>