
<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];

$sql = "SELECT * FROM orders
        WHERE user_id = ?
        ORDER BY created_at DESC";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$totalOrders = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>My Orders | PurpleCart</title>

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
    box-shadow: 0 2px 10px rgba(0,0,0,0.04);
}

.logo {
    font-size: 22px;
    font-weight: bold;
    color: #171321;
}

.logo span {
    color: #7138d8;
}

.nav-links {
    display: flex;
    gap: 25px;
    align-items: center;
}

.nav-links a {
    text-decoration: none;
    color: #554d60;
    font-size: 14px;
}

.nav-links a:hover {
    color: #7138d8;
}

/* Main container */

.container {
    max-width: 1200px;
    margin: auto;
    padding: 35px 25px;
}

/* Heading */

.page-header {
    margin-bottom: 25px;
}

.page-header h1 {
    font-size: 28px;
    margin-bottom: 9px;
}

.page-header p {
    color: #827b8d;
    font-size: 14px;
}

/* Summary */

.summary {
    background: white;
    padding: 22px;
    border-radius: 13px;
    border: 1px solid #eee9f5;
    margin-bottom: 25px;
}

.summary p {
    font-size: 13px;
    color: #827b8d;
    margin-bottom: 8px;
}

.summary h2 {
    font-size: 25px;
    color: #7138d8;
}

/* Order card */

.order-card {
    background: white;
    border: 1px solid #eee9f5;
    border-radius: 14px;
    padding: 25px;
    margin-bottom: 22px;
    box-shadow: 0 3px 12px rgba(35,20,60,0.03);
}

.order-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid #eeeaf3;
    padding-bottom: 18px;
    margin-bottom: 20px;
}

.order-header h2 {
    font-size: 19px;
    color: #7138d8;
}

.order-date {
    color: #827b8d;
    font-size: 13px;
    margin-top: 7px;
}

/* Status */

.status {
    padding: 8px 14px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    text-transform: capitalize;
}

.pending {
    background: #fff3d9;
    color: #a36b00;
}

.processing {
    background: #eee7ff;
    color: #7138d8;
}

.shipped {
    background: #e5f1ff;
    color: #2165b0;
}

.delivered {
    background: #e3f8ec;
    color: #21834b;
}

.cancelled {
    background: #ffe8e8;
    color: #c43c3c;
}

.other-status {
    background: #eee7ff;
    color: #7138d8;
}

/* Order information */

.order-info {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 15px;
    margin-bottom: 22px;
}

.info-box {
    background: #faf9fc;
    padding: 15px;
    border-radius: 9px;
}

.info-box p {
    color: #827b8d;
    font-size: 12px;
    margin-bottom: 8px;
}

.info-box h3 {
    font-size: 15px;
}

/* Products */

.products-title {
    font-size: 16px;
    margin-bottom: 14px;
}

.product-list {
    background: #faf9fc;
    border-radius: 10px;
    padding: 5px 17px;
}

.product-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 14px 0;
    border-bottom: 1px solid #eeeaf3;
    font-size: 13px;
}

.product-item:last-child {
    border-bottom: none;
}

.product-name {
    font-weight: 600;
}

.quantity {
    color: #7138d8;
    background: #eee7ff;
    padding: 6px 11px;
    border-radius: 20px;
    font-size: 12px;
}

/* Empty state */

.empty {
    background: white;
    padding: 55px 20px;
    text-align: center;
    border-radius: 14px;
    border: 1px solid #eee9f5;
}

.empty h2 {
    font-size: 20px;
    margin-bottom: 12px;
}

.empty p {
    color: #827b8d;
    font-size: 14px;
    margin-bottom: 22px;
}

.shop-btn {
    display: inline-block;
    background: #7138d8;
    color: white;
    text-decoration: none;
    padding: 12px 22px;
    border-radius: 8px;
    font-size: 13px;
}

.shop-btn:hover {
    background: #5d2cb9;
}

/* Footer */

.footer {
    text-align: center;
    color: #928a9b;
    font-size: 12px;
    padding: 25px;
}

/* Responsive */

@media(max-width: 650px) {

    .navbar {
        padding: 18px;
        flex-wrap: wrap;
        gap: 15px;
    }

    .nav-links {
        gap: 15px;
        flex-wrap: wrap;
    }

    .container {
        padding: 25px 15px;
    }

    .order-info {
        grid-template-columns: 1fr;
    }

    .order-header {
        align-items: flex-start;
        gap: 12px;
        flex-direction: column;
    }

    .order-card {
        padding: 18px;
    }
}

</style>

</head>

<body>

<!-- Navigation -->

<header class="navbar">

    <div class="logo">
        PURPLE<span>CART.</span>
    </div>

    <nav class="nav-links">
        <a href="dashboard.php">Dashboard</a>
        <a href="products.php">Shop Products</a>
        <a href="cart.php">Shopping Cart</a>
        <a href="logout.php">Logout</a>
    </nav>

</header>


<main class="container">

    <!-- Page Heading -->

    <div class="page-header">
        <h1>My Orders</h1>
        <p>Track and manage your purchases at PurpleCart.</p>
    </div>


    <!-- Order Summary -->

    <div class="summary">

        <p>Total Orders Placed</p>

        <h2><?php echo $totalOrders; ?></h2>

    </div>


    <!-- Orders -->

    <?php if ($totalOrders > 0) { ?>

        <?php while ($order = mysqli_fetch_assoc($result)) { ?>

            <?php
            $order_id = (int)$order['id'];

            $status = strtolower(trim($order['status']));

            $statusClass = in_array(
                $status,
                ['pending', 'processing', 'shipped', 'delivered', 'cancelled'],
                true
            ) ? $status : 'other-status';
            ?>

            <div class="order-card">

                <!-- Order Header -->

                <div class="order-header">

                    <div>
                        <h2>Order #<?php echo $order_id; ?></h2>

                        <p class="order-date">
                            Placed on:
                            <?php echo htmlspecialchars($order['created_at']); ?>
                        </p>
                    </div>

                    <span class="status <?php echo $statusClass; ?>">
                        <?php echo htmlspecialchars($order['status']); ?>
                    </span>

                </div>


                <!-- Order Details -->

                <div class="order-info">

                    <div class="info-box">

                        <p>Total Amount</p>

                        <h3>
                            ₹<?php echo number_format((float)$order['total_amount'], 2); ?>
                        </h3>

                    </div>

                    <div class="info-box">

                        <p>Payment Method</p>

                        <h3>
                            <?php echo htmlspecialchars($order['payment_method']); ?>
                        </h3>

                    </div>

                    <div class="info-box">

                        <p>Delivery Phone</p>

                        <h3>
                            <?php echo htmlspecialchars($order['phone']); ?>
                        </h3>

                    </div>

                </div>


                <!-- Ordered Products -->

                <h3 class="products-title">Products Ordered</h3>

                <div class="product-list">

                    <?php

                    $item_sql = "SELECT * FROM order_items WHERE order_id = ?";

                    $item_stmt = mysqli_prepare($conn, $item_sql);

                    mysqli_stmt_bind_param($item_stmt, "i", $order_id);

                    mysqli_stmt_execute($item_stmt);

                    $items = mysqli_stmt_get_result($item_stmt);

                    while ($item = mysqli_fetch_assoc($items)) {

                    ?>

                        <div class="product-item">

                            <span class="product-name">
                                <?php echo htmlspecialchars($item['product_name']); ?>
                            </span>

                            <span class="quantity">
                                Qty: <?php echo (int)$item['quantity']; ?>
                            </span>

                        </div>

                    <?php
                    }

                    mysqli_stmt_close($item_stmt);
                    ?>

                </div>

            </div>

        <?php } ?>

    <?php } else { ?>

        <div class="empty">

            <h2>Your order history is empty!</h2>

            <p>You haven't placed any orders yet. Start exploring our products.</p>

            <a href="products.php" class="shop-btn">
                Start Shopping →
            </a>

        </div>

    <?php } ?>

</main>


<footer class="footer">
    © 2026 PurpleCart. All rights reserved.
</footer>


</body>
</html>

<?php
mysqli_stmt_close($stmt);
?>
