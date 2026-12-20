
<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$cart = $_SESSION['cart'] ?? [];

if (empty($cart)) {
    header("Location: cart.php");
    exit();
}

$error = "";
$total = 0;
$items = [];

// Calculate cart total and retrieve product details
foreach ($cart as $id => $quantity) {

    $id = (int)$id;
    $quantity = (int)$quantity;

    $sql = "SELECT * FROM products WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $product = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);

    if ($product) {
        $subtotal = $product['price'] * $quantity;
        $total += $subtotal;

        $items[] = [
            'name' => $product['name'],
            'image' => $product['image'],
            'price' => $product['price'],
            'quantity' => $quantity,
            'subtotal' => $subtotal
        ];
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $address = trim($_POST['address'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $payment = $_POST['payment_method'] ?? '';

    if ($address === '' || $phone === '') {
        $error = "Please enter your delivery details.";
    } elseif (!preg_match('/^[0-9+\-\s]{10,20}$/', $phone)) {
        $error = "Please enter a valid phone number.";
    } elseif ($payment !== 'COD') {
        $error = "Invalid payment method.";
    } else {

        mysqli_begin_transaction($conn);

        try {
            $total = 0;
            $orderItems = [];

            foreach ($cart as $id => $quantity) {

                $id = (int)$id;
                $quantity = (int)$quantity;

                $sql = "SELECT * FROM products
                        WHERE id = ? FOR UPDATE";

                $stmt = mysqli_prepare($conn, $sql);
                mysqli_stmt_bind_param($stmt, "i", $id);
                mysqli_stmt_execute($stmt);

                $result = mysqli_stmt_get_result($stmt);
                $product = mysqli_fetch_assoc($result);
                mysqli_stmt_close($stmt);

                if (!$product || $quantity < 1 ||
                    $quantity > $product['stock']) {
                    throw new Exception(
                        "A product is unavailable or has insufficient stock."
                    );
                }

                $total += $product['price'] * $quantity;

                $orderItems[] = [
                    'id' => $id,
                    'name' => $product['name'],
                    'price' => $product['price'],
                    'quantity' => $quantity
                ];
            }

            $user_id = (int)$_SESSION['user_id'];

            $sql = "INSERT INTO orders
                    (user_id, total_amount, address, phone, payment_method)
                    VALUES (?, ?, ?, ?, ?)";

            $stmt = mysqli_prepare($conn, $sql);

            mysqli_stmt_bind_param(
                $stmt, "idsss",
                $user_id, $total, $address, $phone, $payment
            );

            mysqli_stmt_execute($stmt);
            $order_id = mysqli_insert_id($conn);
            mysqli_stmt_close($stmt);

            foreach ($orderItems as $item) {

                $sql = "INSERT INTO order_items
                        (order_id, product_id, product_name, price, quantity)
                        VALUES (?, ?, ?, ?, ?)";

                $stmt = mysqli_prepare($conn, $sql);

                mysqli_stmt_bind_param(
                    $stmt, "iisdi",
                    $order_id,
                    $item['id'],
                    $item['name'],
                    $item['price'],
                    $item['quantity']
                );

                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);

                $sql = "UPDATE products
                        SET stock = stock - ?
                        WHERE id = ?";

                $stmt = mysqli_prepare($conn, $sql);

                mysqli_stmt_bind_param(
                    $stmt, "ii",
                    $item['quantity'],
                    $item['id']
                );

                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
            }

            mysqli_commit($conn);

            unset($_SESSION['cart']);

            header("Location: order_success.php?id=" . $order_id);
            exit();

        } catch (Exception $e) {

            mysqli_rollback($conn);
            $error = $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Checkout | PurpleCart</title>

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #f5f3fa;
    color: #211c2b;
}

/* Navigation */

.navbar {
    background: white;
    padding: 20px 35px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid #eee9f5;
}

.logo {
    font-size: 23px;
    font-weight: bold;
}

.logo span {
    color: #7138d8;
}

.nav-links {
    display: flex;
    gap: 25px;
}

.nav-links a {
    text-decoration: none;
    color: #51495e;
    font-size: 14px;
}

.nav-links a:hover {
    color: #7138d8;
}

/* Main */

.container {
    max-width: 1150px;
    margin: auto;
    padding: 35px 25px;
}

.heading {
    margin-bottom: 25px;
}

.heading h1 {
    font-size: 28px;
    margin-bottom: 8px;
}

.heading p {
    color: #827b8d;
    font-size: 14px;
}

/* Checkout layout */

.checkout-layout {
    display: grid;
    grid-template-columns: 1fr 350px;
    gap: 25px;
    align-items: start;
}

.checkout-box,
.summary-box {
    background: white;
    padding: 25px;
    border-radius: 14px;
    border: 1px solid #eee9f5;
}

.checkout-box h2,
.summary-box h2 {
    font-size: 19px;
    margin-bottom: 22px;
}

/* Form */

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 9px;
}

.form-group input,
.form-group textarea {
    width: 100%;
    padding: 13px;
    border: 1px solid #ddd5e9;
    border-radius: 8px;
    font-family: Arial, sans-serif;
    font-size: 14px;
    outline: none;
}

.form-group textarea {
    min-height: 110px;
    resize: vertical;
}

.form-group input:focus,
.form-group textarea:focus {
    border-color: #7138d8;
    box-shadow: 0 0 0 3px #eee7ff;
}

/* Payment */

.payment-option {
    display: flex;
    align-items: center;
    gap: 12px;
    background: #f8f6fc;
    border: 1px solid #e7def5;
    padding: 17px;
    border-radius: 9px;
    margin-bottom: 20px;
}

.payment-option input {
    accent-color: #7138d8;
    width: 17px;
    height: 17px;
}

.payment-option label {
    font-size: 14px;
    font-weight: 600;
}

/* Button */

.place-order-btn {
    width: 100%;
    background: #7138d8;
    color: white;
    border: none;
    padding: 15px;
    border-radius: 8px;
    font-size: 15px;
    font-weight: bold;
    cursor: pointer;
}

.place-order-btn:hover {
    background: #5725b5;
}

/* Error */

.error {
    background: #fff0f1;
    color: #dc3545;
    padding: 13px;
    border-radius: 8px;
    margin-bottom: 20px;
    font-size: 14px;
}

/* Order summary */

.summary-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 14px 0;
    border-bottom: 1px solid #eeeaf3;
}

.summary-item img {
    width: 65px;
    height: 65px;
    object-fit: contain;
    background: #f8f6fc;
    border-radius: 8px;
}

.item-info {
    flex: 1;
    min-width: 0;
}

.item-info h3 {
    font-size: 13px;
    margin-bottom: 6px;
}

.item-info p {
    font-size: 12px;
    color: #827b8d;
}

.item-price {
    font-size: 13px;
    font-weight: 600;
    white-space: nowrap;
}

.summary-row {
    display: flex;
    justify-content: space-between;
    margin-top: 18px;
    font-size: 14px;
    color: #777080;
    gap: 10px;
}

.summary-row.total {
    border-top: 1px solid #eeeaf3;
    padding-top: 18px;
    color: #211c2b;
    font-size: 19px;
    font-weight: bold;
}

.back-link {
    display: inline-block;
    color: #7138d8;
    text-decoration: none;
    font-size: 14px;
    margin-top: 20px;
}

.footer {
    text-align: center;
    color: #928a9b;
    font-size: 12px;
    padding: 25px;
    margin-top: 25px;
}

/* Responsive */

@media(max-width: 800px) {
    .checkout-layout {
        grid-template-columns: 1fr;
    }
}

@media(max-width: 550px) {
    .navbar {
        padding: 18px;
        flex-wrap: wrap;
        gap: 15px;
    }

    .nav-links {
        gap: 13px;
    }

    .container {
        padding: 22px 15px;
    }

    .checkout-box,
    .summary-box {
        padding: 18px;
    }
}

</style>

</head>

<body>

<!-- Navigation -->

<nav class="navbar">

    <div class="logo">
        PURPLE<span>CART.</span>
    </div>

    <div class="nav-links">
        <a href="dashboard.php">Dashboard</a>
        <a href="products.php">Products</a>
        <a href="cart.php">My Cart</a>
        <a href="my_orders.php">My Orders</a>
    </div>

</nav>

<div class="container">

    <div class="heading">
        <h1>Checkout</h1>
        <p>Complete your delivery details and confirm your order.</p>
    </div>

    <div class="checkout-layout">

        <!-- Delivery Form -->

        <div class="checkout-box">

            <h2>Delivery Details</h2>

            <?php if ($error !== '') { ?>

                <div class="error">
                    <?php echo htmlspecialchars($error); ?>
                </div>

            <?php } ?>

            <form method="POST">

                <div class="form-group">

                    <label>Delivery Address</label>

                    <textarea
                        name="address"
                        placeholder="Enter your complete delivery address"
                        required><?php echo htmlspecialchars($_POST['address'] ?? ''); ?></textarea>

                </div>

                <div class="form-group">

                    <label>Phone Number</label>

                    <input
                        type="tel"
                        name="phone"
                        placeholder="Enter your phone number"
                        value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>"
                        pattern="[0-9+\-\s]{10,20}"
                        required>

                </div>

                <h2>Payment Method</h2>

                <div class="payment-option">

                    <input
                        type="radio"
                        name="payment_method"
                        value="COD"
                        id="cod"
                        checked>

                    <label for="cod">
                        Cash on Delivery
                    </label>

                </div>

                <button type="submit" class="place-order-btn">
                    Place Order →
                </button>

            </form>

            <a href="cart.php" class="back-link">
                ← Back to Cart
            </a>

        </div>

        <!-- Order Summary -->

        <div class="summary-box">

            <h2>Your Order</h2>

            <?php foreach ($items as $item) { ?>

                <div class="summary-item">

                    <img
                        src="images/<?php echo htmlspecialchars($item['image']); ?>"
                        alt="<?php echo htmlspecialchars($item['name']); ?>">

                    <div class="item-info">

                        <h3>
                            <?php echo htmlspecialchars($item['name']); ?>
                        </h3>

                        <p>
                            Quantity: <?php echo (int)$item['quantity']; ?>
                        </p>

                    </div>

                    <div class="item-price">
                        ₹<?php echo number_format($item['subtotal'], 2); ?>
                    </div>

                </div>

            <?php } ?>

            <div class="summary-row">
                <span>Subtotal</span>
                <span>₹<?php echo number_format($total, 2); ?></span>
            </div>

            <div class="summary-row">
                <span>Delivery</span>
                <span>To be calculated</span>
            </div>

            <div class="summary-row total">
                <span>Total</span>
                <span>₹<?php echo number_format($total, 2); ?></span>
            </div>

        </div>

    </div>

</div>

<footer class="footer">
    © 2026 PurpleCart. All rights reserved.
</footer>

</body>
</html>
