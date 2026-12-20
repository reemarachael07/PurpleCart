```php
<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$userName = $_SESSION['user_name'] ?? 'Customer';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>My Dashboard | PurpleCart</title>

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

.layout {
    display: flex;
    min-height: 100vh;
}

/* Sidebar */

.sidebar {
    width: 235px;
    background: #171321;
    color: white;
    padding: 30px 18px;
    flex-shrink: 0;
}

.logo {
    font-size: 23px;
    font-weight: bold;
    margin-bottom: 45px;
}

.logo span {
    color: #a78bfa;
}

.nav a {
    display: block;
    text-decoration: none;
    color: #c6bfd4;
    padding: 14px;
    margin-bottom: 9px;
    border-radius: 9px;
    font-size: 14px;
}

.nav a.active,
.nav a:hover {
    background: #7138d8;
    color: white;
}

/* Main */

.main {
    flex: 1;
    min-width: 0;
    padding: 30px;
}

.topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 35px;
}

.topbar h1 {
    font-size: 27px;
}

.user-badge {
    background: white;
    padding: 12px 18px;
    border-radius: 10px;
    font-size: 14px;
}

/* Welcome */

.welcome {
    margin-bottom: 28px;
}

.welcome h2 {
    font-size: 24px;
}

.welcome p {
    color: #827b8d;
    margin-top: 10px;
}

/* Cards */

.cards {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 18px;
    margin-bottom: 30px;
}

.card {
    background: white;
    padding: 24px;
    border-radius: 14px;
    border: 1px solid #eee9f5;
}

.card-icon {
    width: 45px;
    height: 45px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #eee7ff;
    color: #7138d8;
    border-radius: 12px;
    font-size: 21px;
    margin-bottom: 17px;
}

.card h3 {
    font-size: 17px;
    margin-bottom: 9px;
}

.card p {
    color: #827b8d;
    font-size: 13px;
    line-height: 1.6;
}

.card a {
    display: inline-block;
    margin-top: 17px;
    color: #7138d8;
    text-decoration: none;
    font-size: 13px;
    font-weight: bold;
}

/* Information section */

.section {
    background: white;
    padding: 25px;
    border-radius: 14px;
    border: 1px solid #eee9f5;
}

.section h2 {
    font-size: 19px;
    margin-bottom: 20px;
}

.info {
    display: flex;
    justify-content: space-between;
    padding: 15px 0;
    border-bottom: 1px solid #eeeaf3;
    font-size: 14px;
}

.info:last-child {
    border-bottom: none;
}

.info span:first-child {
    color: #827b8d;
}

.footer {
    margin-top: 25px;
    color: #928a9b;
    font-size: 12px;
}

/* Responsive */

@media(max-width: 900px) {
    .cards {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media(max-width: 600px) {
    .sidebar {
        width: 75px;
        padding: 20px 8px;
    }

    .logo {
        font-size: 13px;
        text-align: center;
    }

    .nav a {
        font-size: 11px;
        text-align: center;
        padding: 12px 3px;
    }

    .main {
        padding: 15px;
    }

    .cards {
        grid-template-columns: 1fr;
    }

    .topbar h1 {
        font-size: 21px;
    }
}
</style>
</head>

<body>

<div class="layout">

    <aside class="sidebar">

        <div class="logo">
            PURPLE<span>CART.</span>
        </div>

        <nav class="nav">

            <a href="dashboard.php" class="active">
                ▦ Dashboard
            </a>

            <a href="products.php">
                ◇ Shop Products
            </a>

            <a href="cart.php">
                🛒 Shopping Cart
            </a>

            <a href="my_orders.php">
                ▤ My Orders
            </a>

            <a href="logout.php">
                ↪ Logout
            </a>

        </nav>

    </aside>

    <main class="main">

        <header class="topbar">

            <h1>My Dashboard</h1>

            <div class="user-badge">
                ♙ <?php echo htmlspecialchars($userName); ?>
            </div>

        </header>

        <div class="welcome">

            <h2>
                Welcome back,
                <?php echo htmlspecialchars($userName); ?>! 👋
            </h2>

            <p>
                Welcome to PurpleCart. Discover products
                and manage your shopping experience.
            </p>

        </div>

        <div class="cards">

            <div class="card">

                <div class="card-icon">▦</div>

                <h3>Explore Products</h3>

                <p>
                    Browse our collection and discover
                    products you love.
                </p>

                <a href="products.php">
                    Start Shopping →
                </a>

            </div>

            <div class="card">

                <div class="card-icon">🛒</div>

                <h3>Shopping Cart</h3>

                <p>
                    View your selected products and
                    continue to checkout.
                </p>

                <a href="cart.php">
                    View Cart →
                </a>

            </div>

            <div class="card">

                <div class="card-icon">▤</div>

                <h3>My Orders</h3>

                <p>
                    Track your orders and check
                    your purchase history.
                </p>

                <a href="my_orders.php">
                    View Orders →
                </a>

            </div>

        </div>

        <section class="section">

            <h2>My Account</h2>

            <div class="info">
                <span>Customer Name</span>
                <strong>
                    <?php echo htmlspecialchars($userName); ?>
                </strong>
            </div>

            <div class="info">
                <span>Account Status</span>
                <strong style="color:#16a36a;">
                    Active
                </strong>
            </div>

            <div class="info">
                <span>Account Type</span>
                <strong>Customer</strong>
            </div>

        </section>

        <p class="footer">
            © 2026 PurpleCart. All rights reserved.
        </p>

    </main>

</div>

</body>
</html>
