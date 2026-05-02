<?php
session_start();
if (!isset($_SESSION['user']) && empty($_COOKIE['user'])) {
    $_SESSION['message'] = 'You need to log in before placing an order.';
    header('Location: /coffee-shop/home/login.php?redirect=checkout');
    exit;
}

if (!isset($_SESSION['user']) && isset($_COOKIE['user'])) {
    $_SESSION['user'] = $_COOKIE['user'];
}

$cart = $_SESSION['cart'] ?? [];
$total = 0;
foreach ($cart as $item) {
    $total += $item['price'] * $item['quantity'];
}
$orderPlaced = false;
$message = ''; 
$customerName = '';
$customerEmail = '';
$customerAddress = '';
$paymentMethod = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'place_order') {
    $customerName = trim($_POST['customer_name'] ?? '');
    $customerEmail = trim($_POST['customer_email'] ?? '');
    $customerAddress = trim($_POST['customer_address'] ?? '');
    $paymentMethod = trim($_POST['payment_method'] ?? '');

    if (empty($cart)) {
        $message = 'Your cart is empty, please add items before checking out.';
    } elseif (empty($customerName) || empty($customerEmail) || empty($customerAddress) || empty($paymentMethod)) {
        $message = 'Please fill in all required fields to complete your order.';
    } else {
        $orderPlaced = true;
        $_SESSION['cart'] = [];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/coffee-shop/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>OrderBrew - Checkout</title>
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

    <section class="checkout-page">
        <h1>Checkout</h1>

        <?php if ($message): ?>
            <div class="order-success"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <?php if ($orderPlaced): ?>
            <div class="order-success">
                <h2>Thank you, <?php echo htmlspecialchars($customerName); ?>!</h2>
                <p>Your order has been placed successfully.</p>
                <p>We will email your receipt to <strong><?php echo htmlspecialchars($customerEmail); ?></strong>.</p>
                <p><strong>Delivery Address:</strong> <?php echo nl2br(htmlspecialchars($customerAddress)); ?></p>
                <p><strong>Payment Method:</strong> <?php echo htmlspecialchars($paymentMethod); ?></p>
                <div class="cart-actions">
                    <a href="/coffee-shop/home/main.php">Back to Menu</a>
                </div>
            </div>
        <?php else: ?>
            <?php if (empty($cart)): ?>
                <p style="color: #fff; margin-top: 20px;">Your cart is empty. Add some drinks to continue.</p>
                <div class="cart-actions">
                    <a href="/coffee-shop/home/main.php">Continue Shopping</a>
                </div>
            <?php else: ?>
                <div class="checkout-summary">
                    <h2>Order Summary</h2>
                    <table>
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Name</th>
                                <th>Qty</th>
                                <th>Price</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cart as $item): ?>
                                <tr>
                                    <td><img src="<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>"></td>
                                    <td><?php echo htmlspecialchars($item['name']); ?></td>
                                    <td><?php echo intval($item['quantity']); ?></td>
                                    <td>$<?php echo number_format($item['price'], 2); ?></td>
                                    <td>$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <div class="cart-summary">
                        <p><strong>Order Total:</strong> $<?php echo number_format($total, 2); ?></p>
                    </div>
                </div>

                <div class="checkout-form">
                    <h2>Customer Details</h2>
                    <form method="post" action="/coffee-shop/home/checkout.php">
                        <input type="hidden" name="action" value="place_order">
                        <label for="customer_name">Full Name</label>
                        <input type="text" id="customer_name" name="customer_name" value="<?php echo htmlspecialchars($customerName); ?>" required>

                        <label for="customer_email">Email Address</label>
                        <input type="email" id="customer_email" name="customer_email" value="<?php echo htmlspecialchars($customerEmail); ?>" required>

                        <label for="customer_address">Delivery Address</label>
                        <textarea id="customer_address" name="customer_address" rows="4" required><?php echo htmlspecialchars($customerAddress); ?></textarea>

                        <label for="payment_method">Payment Method</label>
                        <select id="payment_method" name="payment_method" required>
                            <option class="cash" value=""<?php echo $paymentMethod === '' ? ' selected' : ''; ?>>Choose payment</option>
                            <option class="cash" value="Cash"<?php echo $paymentMethod === 'Cash' ? ' selected' : ''; ?>>Cash</option>
                            <option class="card" value="Card"<?php echo $paymentMethod === 'Card' ? ' selected' : ''; ?>>Card</option>
                            <option class="mobile-pay" value="Mobile Pay"<?php echo $paymentMethod === 'Mobile Pay' ? ' selected' : ''; ?>>Mobile Pay</option>
                        </select>

                        <button type="submit">Place Order</button>
                    </form>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </section>
</body>
</html>
