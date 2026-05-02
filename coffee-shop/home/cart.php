<?php
session_start();
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $productId = trim($_POST['product_id'] ?? '');
    $productName = trim($_POST['product_name'] ?? '');
    $productPrice = floatval($_POST['product_price'] ?? 0);
    $productImage = trim($_POST['product_image'] ?? '');
    $quantity = max(1, intval($_POST['quantity'] ?? 1));

    if ($action === 'add' && $productId !== '') {
        if (!isset($_SESSION['cart'][$productId])) {
            $_SESSION['cart'][$productId] = [
                'id' => $productId,
                'name' => $productName,
                'price' => $productPrice,
                'image' => $productImage,
                'quantity' => $quantity,
            ];
        } else {
            $_SESSION['cart'][$productId]['quantity'] += $quantity;
        }
        $_SESSION['message'] = $productName . ' has been added to your cart.';
    } elseif ($action === 'update' && isset($_SESSION['cart'][$productId])) {
        if ($quantity <= 0) {
            unset($_SESSION['cart'][$productId]);
        } else {
            $_SESSION['cart'][$productId]['quantity'] = $quantity;
        }
        $_SESSION['message'] = 'Cart has been updated.';
    } elseif ($action === 'remove' && isset($_SESSION['cart'][$productId])) {
        unset($_SESSION['cart'][$productId]);
        $_SESSION['message'] = 'Item removed from cart.';
    }
    header('Location: /coffee-shop/home/cart.php');
    exit;
}

if (isset($_GET['action']) && $_GET['action'] === 'clear') {
    $_SESSION['cart'] = [];
    $_SESSION['message'] = 'Your cart is now empty.';
    header('Location: /coffee-shop/home/cart.php');
    exit;
}

$message = $_SESSION['message'] ?? '';
unset($_SESSION['message']);
$cart = $_SESSION['cart'];
$total = 0;
foreach ($cart as $item) {
    $total += $item['price'] * $item['quantity'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/coffee-shop/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>OrderBrew - Cart</title>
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
                <a href="#">
                    <i class="fa-regular fa-user"></i>
                </a>
            </div>
            </div>
        </nav>
    </header>

    <section class="cart-page">
        <h1>Your Cart</h1>

        <?php if ($message): ?>
            <div class="order-success"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <?php if (empty($cart)): ?>
            <p style="color: #fff; margin-top: 20px;">Your cart is empty. Add some drinks from the menu.</p>
            <div class="cart-actions">
                <a href="/coffee-shop/home/main.php">Continue Shopping</a>
            </div>
        <?php else: ?>
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cart as $item): ?>
                        <tr>
                            <td><img src="<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>"></td>
                            <td><?php echo htmlspecialchars($item['name']); ?></td>
                            <td>$<?php echo number_format($item['price'], 2); ?></td>
                            <td>
                                <form method="post" action="/coffee-shop/home/cart.php">
                                    <input type="hidden" name="action" value="update">
                                    <input type="hidden" name="product_id" value="<?php echo htmlspecialchars($item['id']); ?>">
                                    <input type="number" name="quantity" value="<?php echo intval($item['quantity']); ?>" min="1" style="width: 70px; padding: 8px; border-radius: 6px; border: 1px solid rgba(255,255,255,0.2); background: rgba(255,255,255,0.1); color: #fff;">
                                    <button type="submit" style="margin-top: 6px;">Update</button>
                                </form>
                            </td>
                            <td>$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                            <td>
                                <form method="post" action="/coffee-shop/home/cart.php">
                                    <input type="hidden" name="action" value="remove">
                                    <input type="hidden" name="product_id" value="<?php echo htmlspecialchars($item['id']); ?>">
                                    <button type="submit">Remove</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="cart-summary">
                <p><strong>Total:</strong> $<?php echo number_format($total, 2); ?></p>
            </div>

            <div class="cart-actions">
                <a href="/coffee-shop/home/main.php">Continue Shopping</a>
                <?php if (isset($_SESSION['user']) || isset($_COOKIE['user'])): ?>
                    <a href="/coffee-shop/home/checkout.php">Go to Checkout</a>
                <?php else: ?>
                    <a href="/coffee-shop/home/login.php?redirect=checkout">Login to Checkout</a>
                <?php endif; ?>
                <a href="/coffee-shop/home/cart.php?action=clear">Clear Cart</a>
            </div>
        <?php endif; ?>
    </section>
</body>
</html>
