
<?php
session_start();
include 'config.php';

$cart = $_SESSION['cart'] ?? [];
$total = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Shopping Cart | PurpleCart</title>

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
    color: #211c2b;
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

/* Main Container */

.container {
    max-width: 1200px;
    margin: auto;
    padding: 35px 25px;
}

.page-heading {
    margin-bottom: 25px;
}

.page-heading h1 {
    font-size: 28px;
    margin-bottom: 8px;
}

.page-heading p {
    color: #827b8d;
    font-size: 14px;
}

/* Cart Layout */

.cart-layout {
    display: grid;
    grid-template-columns: 1fr 330px;
    gap: 25px;
    align-items: start;
}

.cart-box,
.summary-box {
    background: white;
    padding: 22px;
    border-radius: 14px;
    border: 1px solid #eee9f5;
}

.cart-box h2,
.summary-box h2 {
    font-size: 19px;
    margin-bottom: 20px;
}

/* Product Item */

.cart-item {
    display: flex;
    align-items: center;
    gap: 18px;
    padding: 18px 0;
    border-bottom: 1px solid #eeeaf3;
}

.product-image {
    width: 105px;
    height: 105px;
    object-fit: contain;
    background: #f8f6fc;
    border-radius: 10px;
    flex-shrink: 0;
}

.product-details {
    flex: 1;
    min-width: 0;
}

.product-details h3 {
    font-size: 16px;
    margin-bottom: 9px;
}

.price {
    color: #7138d8;
    font-weight: bold;
    margin-bottom: 8px;
}

.subtotal {
    font-size: 13px;
    color: #777080;
    margin-bottom: 12px;
}

/* Quantity and Buttons */

.cart-actions {
    display: flex;
    align-items: center;
    gap: 9px;
    flex-wrap: wrap;
}

.cart-actions input {
    width: 65px;
    padding: 9px;
    border: 1px solid #ddd5e9;
    border-radius: 7px;
}

.update-btn {
    background: #7138d8;
    color: white;
    border: none;
    padding: 9px 14px;
    border-radius: 7px;
    cursor: pointer;
}

.remove-btn {
    background: #fff0f1;
    color: #dc3545;
    border: none;
    padding: 9px 14px;
    border-radius: 7px;
    cursor: pointer;
}

.update-btn:hover {
    background: #5725b5;
}

.remove-btn:hover {
    background: #ffe0e3;
}

/* Summary */

.summary-box {
    position: sticky;
    top: 20px;
}

.summary-row {
    display: flex;
    justify-content: space-between;
    margin-bottom: 17px;
    font-size: 14px;
    color: #777080;
}

.summary-row.total {
    border-top: 1px solid #eeeaf3;
    padding-top: 18px;
    color: #211c2b;
    font-size: 18px;
    font-weight: bold;
}

.checkout-btn {
    display: block;
    text-align: center;
    background: #7138d8;
    color: white;
    text-decoration: none;
    padding: 14px;
    border-radius: 8px;
    margin-top: 20px;
    font-weight: bold;
}

.checkout-btn:hover {
    background: #5725b5;
}

.continue-link {
    display: inline-block;
    margin-top: 22px;
    color: #7138d8;
    text-decoration: none;
    font-size: 14px;
}

/* Empty Cart */

.empty-cart {
    background: white;
    padding: 65px 20px;
    text-align: center;
    border-radius: 14px;
}

.empty-cart h2 {
    margin-bottom: 12px;
}

.empty-cart p {
    color: #827b8d;
    margin-bottom: 22px;
}

.shop-btn {
    display: inline-block;
    background: #7138d8;
    color: white;
    text-decoration: none;
    padding: 12px 22px;
    border-radius: 8px;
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

@media(max-width: 800px) {
    .cart-layout {
        grid-template-columns: 1fr;
    }

    .summary-box {
        position: static;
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

    .cart-item {
        align-items: flex-start;
    }

    .product-image {
        width: 75px;
        height: 75px;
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

    <div class="page-heading">
        <h1>My Shopping Cart</h1>
        <p>Review your items before proceeding to checkout.</p>
    </div>

    <?php if (empty($cart)) { ?>

        <div class="empty-cart">

            <h2>Your cart is empty!</h2>

            <p>Looks like you haven't added anything to your cart yet.</p>

            <a href="products.php" class="shop-btn">
                Start Shopping
            </a>

        </div>

    <?php } else { ?>

        <div class="cart-layout">

            <div class="cart-box">

                <h2>Cart Items</h2>

                <?php foreach ($cart as $id => $quantity) {

                    $sql = "SELECT * FROM products WHERE id = ?";
                    $stmt = mysqli_prepare($conn, $sql);

                    mysqli_stmt_bind_param($stmt, "i", $id);
                    mysqli_stmt_execute($stmt);

                    $result = mysqli_stmt_get_result($stmt);
                    $product = mysqli_fetch_assoc($result);

                    if ($product) {

                        $subtotal = $product['price'] * $quantity;
                        $total += $subtotal;
                ?>

                    <div class="cart-item">

                        <img
                            src="images/<?php echo htmlspecialchars($product['image']); ?>"
                            class="product-image"
                            alt="<?php echo htmlspecialchars($product['name']); ?>"
                        >

                        <div class="product-details">

                            <h3>
                                <?php echo htmlspecialchars($product['name']); ?>
                            </h3>

                            <p class="price">
                                ₹<?php echo number_format($product['price'], 2); ?>
                            </p>

                            <p class="subtotal">
                                Subtotal: ₹<?php echo number_format($subtotal, 2); ?>
                            </p>

                            <form action="cart_action.php"
                                  method="POST"
                                  class="cart-actions">

                                <input type="hidden"
                                       name="product_id"
                                       value="<?php echo (int)$id; ?>">

                                <input type="number"
                                       name="quantity"
                                       value="<?php echo (int)$quantity; ?>"
                                       min="1"
                                       max="<?php echo (int)$product['stock']; ?>"
                                       required>

                                <button type="submit"
                                        name="action"
                                        value="update"
                                        class="update-btn">
                                    Update
                                </button>

                                <button type="submit"
                                        name="action"
                                        value="remove"
                                        class="remove-btn">
                                    Remove
                                </button>

                            </form>

                        </div>

                    </div>

                <?php
                    }

                    mysqli_stmt_close($stmt);
                } ?>

                <a href="products.php" class="continue-link">
                    ← Continue Shopping
                </a>

            </div>

            <!-- Order Summary -->

            <div class="summary-box">

                <h2>Order Summary</h2>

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

                <a href="checkout.php" class="checkout-btn">
                    Proceed to Checkout →
                </a>

            </div>

        </div>

    <?php } ?>

</div>

<footer class="footer">
    © 2026 PurpleCart. All rights reserved.
</footer>

</body>
</html>
