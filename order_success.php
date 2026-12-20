
<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$order_id = (int)($_GET['id'] ?? 0);

$sql = "SELECT * FROM orders WHERE id = ? AND user_id = ?";
$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt, "ii", $order_id, $_SESSION['user_id']
);

mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$order = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$order) {
    die("Order not found.");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Order Successful | PurpleCart</title>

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
    max-width: 750px;
    margin: 65px auto;
    padding: 0 20px;
}

/* Success Card */

.success-card {
    background: white;
    border-radius: 16px;
    padding: 45px 35px;
    text-align: center;
    border: 1px solid #eee9f5;
    box-shadow: 0 5px 25px rgba(50, 30, 80, 0.04);
}

.success-icon {
    width: 85px;
    height: 85px;
    background: #eee7ff;
    color: #7138d8;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 43px;
    margin: 0 auto 25px;
}

.success-card h1 {
    font-size: 27px;
    margin-bottom: 12px;
}

.success-card .message {
    color: #827b8d;
    font-size: 14px;
    line-height: 1.6;
    margin-bottom: 30px;
}

/* Order Details */

.order-details {
    background: #f8f6fc;
    padding: 24px;
    border-radius: 12px;
    text-align: left;
    margin-bottom: 28px;
}

.order-details h2 {
    font-size: 17px;
    margin-bottom: 20px;
}

.detail-row {
    display: flex;
    justify-content: space-between;
    gap: 15px;
    padding: 13px 0;
    border-bottom: 1px solid #e9e2f2;
    font-size: 14px;
}

.detail-row:last-child {
    border-bottom: none;
}

.detail-row span:first-child {
    color: #827b8d;
}

.detail-row strong {
    text-align: right;
}

.total {
    color: #7138d8;
    font-size: 19px;
}

.status {
    background: #eee7ff;
    color: #7138d8;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
}

/* Buttons */

.buttons {
    display: flex;
    justify-content: center;
    gap: 13px;
    flex-wrap: wrap;
}

.primary-btn,
.secondary-btn {
    display: inline-block;
    padding: 13px 22px;
    border-radius: 8px;
    text-decoration: none;
    font-size: 14px;
    font-weight: 600;
}

.primary-btn {
    background: #7138d8;
    color: white;
}

.primary-btn:hover {
    background: #5725b5;
}

.secondary-btn {
    background: #eee7ff;
    color: #7138d8;
}

.secondary-btn:hover {
    background: #e2d5ff;
}

/* Footer */

.footer {
    text-align: center;
    color: #928a9b;
    font-size: 12px;
    padding: 25px;
    margin-top: 30px;
}

/* Responsive */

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
        margin: 30px auto;
    }

    .success-card {
        padding: 30px 18px;
    }

    .success-card h1 {
        font-size: 23px;
    }

    .detail-row {
        font-size: 13px;
    }

    .buttons {
        flex-direction: column;
    }

    .buttons a {
        text-align: center;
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

<!-- Success Content -->

<div class="container">

    <div class="success-card">

        <div class="success-icon">
            ✓
        </div>

        <h1>Order Placed Successfully!</h1>

        <p class="message">
            Thank you for shopping with PurpleCart! 💜
            Your order has been received successfully.
        </p>

        <div class="order-details">

            <h2>Order Details</h2>

            <div class="detail-row">
                <span>Order ID</span>
                <strong>
                    #<?php echo (int)$order['id']; ?>
                </strong>
            </div>

            <div class="detail-row">
                <span>Payment Method</span>
                <strong>
                    <?php echo htmlspecialchars($order['payment_method']); ?>
                </strong>
            </div>

            <div class="detail-row">
                <span>Phone Number</span>
                <strong>
                    <?php echo htmlspecialchars($order['phone']); ?>
                </strong>
            </div>

            <div class="detail-row">
                <span>Order Status</span>
                <strong>
                    <span class="status">
                        <?php echo htmlspecialchars($order['status']); ?>
                    </span>
                </strong>
            </div>

            <div class="detail-row total">
                <span>Total Amount</span>
                <strong>
                    ₹<?php echo number_format((float)$order['total_amount'], 2); ?>
                </strong>
            </div>

        </div>

        <div class="buttons">

            <a href="products.php" class="primary-btn">
                Continue Shopping
            </a>

            <a href="my_orders.php" class="secondary-btn">
                View My Orders
            </a>

        </div>

    </div>

</div>

<footer class="footer">
    © 2026 PurpleCart. All rights reserved.
</footer>

</body>
</html>
