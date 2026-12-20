
<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id']) ||
    !isset($_SESSION['user_role']) ||
    $_SESSION['user_role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

function getCount($conn, $sql) {
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    return (int)$row['total'];
}

$totalProducts = getCount($conn, "SELECT COUNT(*) AS total FROM products");
$totalUsers = getCount($conn, "SELECT COUNT(*) AS total FROM users");
$totalOrders = getCount($conn, "SELECT COUNT(*) AS total FROM orders");

$result = mysqli_query(
    $conn,
    "SELECT COALESCE(SUM(total_amount), 0) AS total FROM orders"
);
$sales = mysqli_fetch_assoc($result)['total'];

$recentProducts = mysqli_query(
    $conn,
    "SELECT * FROM products ORDER BY id DESC LIMIT 5"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Dashboard</title>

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
    padding: 30px;
    min-width: 0;
}

.topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 32px;
}

.topbar h1 {
    font-size: 27px;
}

.admin {
    background: white;
    padding: 11px 18px;
    border-radius: 10px;
    font-size: 14px;
}

/* Welcome */

.welcome {
    margin-bottom: 25px;
}

.welcome p {
    color: #777080;
    margin-top: 8px;
}

/* Statistics */

.stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 18px;
    margin-bottom: 30px;
}

.card {
    background: white;
    padding: 23px;
    border-radius: 14px;
    border: 1px solid #eee9f5;
}

.card .icon {
    background: #eee7ff;
    color: #7138d8;
    width: 42px;
    height: 42px;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 11px;
    font-size: 20px;
    margin-bottom: 17px;
}

.card p {
    color: #827b8d;
    font-size: 13px;
    margin-bottom: 8px;
}

.card h2 {
    font-size: 25px;
}

/* Content */

.section {
    background: white;
    padding: 24px;
    border-radius: 14px;
    border: 1px solid #eee9f5;
}

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 22px;
}

.section-header h2 {
    font-size: 19px;
}

.btn {
    background: #7138d8;
    color: white;
    padding: 11px 17px;
    border-radius: 8px;
    text-decoration: none;
    font-size: 13px;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th, td {
    text-align: left;
    padding: 16px 12px;
    border-bottom: 1px solid #eeeaf3;
    font-size: 13px;
}

th {
    background: #f8f6fc;
    color: #746b81;
}

.status {
    background: #eee7ff;
    color: #7138d8;
    padding: 6px 11px;
    border-radius: 20px;
    font-size: 12px;
}

.empty {
    padding: 25px;
    color: #777080;
    text-align: center;
}

.footer {
    color: #928a9b;
    font-size: 12px;
    margin-top: 25px;
}

/* Responsive */

@media(max-width: 1000px) {
    .stats {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media(max-width: 650px) {
    .sidebar {
        width: 75px;
        padding: 20px 8px;
    }

    .logo {
        font-size: 14px;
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

    .stats {
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }

    .card {
        padding: 15px;
    }

    .section {
        overflow-x: auto;
    }

    table {
        min-width: 500px;
    }
}
</style>
</head>

<body>

<div class="layout">

    <aside class="sidebar">

        <div class="logo">PURPLE<span>CART.</span></div>

        <nav class="nav">
            <a href="admin.php" class="active">▦ Dashboard</a>
            <a href="admin_products.php">◇ Products</a>
            <a href="manage_orders.php">▤ Orders</a>
            <a href="admin_customers.php">♙ Customers</a>
            <a href="#">▥ Analytics</a>
            <a href="logout.php">↪ Logout</a>
        </nav>

    </aside>

    <main class="main">

        <header class="topbar">
            <h1>Dashboard</h1>

            <div class="admin">
                ♙ Admin
            </div>
        </header>

        <div class="welcome">
            <h2>Hello, <?php echo htmlspecialchars($_SESSION['user_name']); ?> 👋</h2>
            <p>Here's what's happening with your store today.</p>
        </div>

        <div class="stats">

            <div class="card">
                <div class="icon">▦</div>
                <p>Total Products</p>
                <h2><?php echo $totalProducts; ?></h2>
            </div>

            <div class="card">
                <div class="icon">♙</div>
                <p>Total Customers</p>
                <h2><?php echo $totalUsers; ?></h2>
            </div>

            <div class="card">
                <div class="icon">▤</div>
                <p>Total Orders</p>
                <h2><?php echo $totalOrders; ?></h2>
            </div>

            <div class="card">
                <div class="icon">₹</div>
                <p>Total Sales</p>
                <h2>₹<?php echo number_format((float)$sales, 2); ?></h2>
            </div>

        </div>

        <section class="section">

            <div class="section-header">
                <h2>Recent Products</h2>
                <a href="admin_products.php" class="btn">View Products →</a>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Product Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                    </tr>
                </thead>

                <tbody>

                <?php if (mysqli_num_rows($recentProducts) > 0): ?>

                    <?php while ($product = mysqli_fetch_assoc($recentProducts)): ?>

                    <tr>
                        <td><?php echo htmlspecialchars($product['name']); ?></td>
                        <td><?php echo htmlspecialchars($product['category']); ?></td>
                        <td>₹<?php echo number_format((float)$product['price'], 2); ?></td>
                        <td>
                            <span class="status">
                                <?php echo (int)$product['stock']; ?>
                            </span>
                        </td>
                    </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="4" class="empty">
                            No products available yet.
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>
            </table>

        </section>

        <p class="footer">
            © 2026 PurpleCart. Admin Dashboard.
        </p>

    </main>

</div>

</body>
</html>
