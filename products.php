
<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$sql = "SELECT * FROM products ORDER BY id ASC";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Database error: " . htmlspecialchars(mysqli_error($conn)));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Shop Products | PurpleCart</title>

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

/* HEADER */

.header {
    background: white;
    padding: 20px 35px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid #eee9f5;
}

.logo {
    font-size: 24px;
    font-weight: bold;
    color: #211c2b;
}

.logo span {
    color: #7138d8;
}

.nav {
    display: flex;
    gap: 25px;
    align-items: center;
}

.nav a {
    text-decoration: none;
    color: #625b6e;
    font-size: 14px;
}

.nav a:hover,
.nav a.active {
    color: #7138d8;
    font-weight: bold;
}

/* MAIN */

.container {
    padding: 35px;
}

.heading {
    margin-bottom: 30px;
}

.heading h1 {
    font-size: 28px;
    margin-bottom: 10px;
}

.heading p {
    color: #827b8d;
    font-size: 14px;
}

/* PRODUCT GRID */

.products {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 22px;
}

.product-card {
    background: white;
    border: 1px solid #eee9f5;
    border-radius: 14px;
    padding: 20px;
    transition: 0.2s ease;
}

.product-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 25px rgba(60, 35, 100, 0.08);
}

.image-box {
    height: 200px;
    background: #faf9fc;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 18px;
}

.product-img {
    width: 100%;
    height: 180px;
    object-fit: contain;
}

.category {
    display: inline-block;
    background: #eee7ff;
    color: #7138d8;
    padding: 6px 11px;
    border-radius: 20px;
    font-size: 11px;
    margin-bottom: 12px;
}

.product-card h2 {
    font-size: 18px;
    margin-bottom: 10px;
}

.description {
    color: #827b8d;
    font-size: 13px;
    line-height: 1.6;
    min-height: 42px;
}

.price {
    font-size: 20px;
    font-weight: bold;
    color: #7138d8;
    margin: 17px 0 10px;
}

.stock {
    font-size: 12px;
    color: #16a36a;
    margin-bottom: 17px;
}

/* BUTTON */

.add-btn {
    width: 100%;
    padding: 12px;
    background: #7138d8;
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 14px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.2s;
}

.add-btn:hover {
    background: #5725b5;
}

.add-btn:disabled {
    background: #aaa;
    cursor: not-allowed;
}

/* EMPTY */

.empty {
    background: white;
    padding: 40px;
    border-radius: 14px;
    text-align: center;
    color: #827b8d;
    grid-column: 1 / -1;
}

/* FOOTER */

.footer {
    padding: 25px 35px;
    color: #928a9b;
    font-size: 12px;
}

/* RESPONSIVE */

@media(max-width: 900px) {
    .products {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media(max-width: 600px) {
    .header {
        padding: 18px;
        flex-wrap: wrap;
        gap: 15px;
    }

    .nav {
        gap: 13px;
        flex-wrap: wrap;
    }

    .container {
        padding: 18px;
    }

    .products {
        grid-template-columns: 1fr;
    }
}

</style>

</head>

<body>

<header class="header">

    <div class="logo">
        PURPLE<span>CART.</span>
    </div>

    <nav class="nav">

        <a href="dashboard.php">Dashboard</a>

        <a href="products.php" class="active">
            Shop Products
        </a>

        <a href="cart.php">Shopping Cart</a>

        <a href="my_orders.php">My Orders</a>

        <a href="logout.php">Logout</a>

    </nav>

</header>

<main class="container">

    <div class="heading">

        <h1>Explore Our Products</h1>

        <p>
            Discover your favourite products at PurpleCart.
        </p>

    </div>

    <div class="products">

        <?php if (mysqli_num_rows($result) > 0): ?>

            <?php while ($product = mysqli_fetch_assoc($result)): ?>

                <div class="product-card">

                    <div class="image-box">

                        <img
                            class="product-img"
                            src="images/<?php echo htmlspecialchars($product['image']); ?>"
                            alt="<?php echo htmlspecialchars($product['name']); ?>"
                        >

                    </div>

                    <span class="category">
                        <?php echo htmlspecialchars($product['category']); ?>
                    </span>

                    <h2>
                        <?php echo htmlspecialchars($product['name']); ?>
                    </h2>

                    <p class="description">
                        <?php echo htmlspecialchars($product['description']); ?>
                    </p>

                    <div class="price">
                        ₹<?php echo number_format((float)$product['price'], 2); ?>
                    </div>

                    <p class="stock">
                        <?php if ((int)$product['stock'] > 0): ?>
                            In Stock: <?php echo (int)$product['stock']; ?>
                        <?php else: ?>
                            Out of Stock
                        <?php endif; ?>
                    </p>

                    <form action="add_to_cart.php" method="POST">

                        <input
                            type="hidden"
                            name="product_id"
                            value="<?php echo (int)$product['id']; ?>"
                        >

                        <button
                            type="submit"
                            class="add-btn"
                            <?php echo ((int)$product['stock'] <= 0) ? 'disabled' : ''; ?>
                        >
                            <?php echo ((int)$product['stock'] <= 0) ? 'Out of Stock' : 'Add to Cart'; ?>
                        </button>

                    </form>

                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <div class="empty">
                No products available at the moment.
            </div>

        <?php endif; ?>

    </div>

</main>

<footer class="footer">
    © 2026 PurpleCart. All rights reserved.
</footer>

</body>
</html>
```