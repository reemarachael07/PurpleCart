
<?php
session_start();
include 'config.php';

if (
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['user_role']) ||
    $_SESSION['user_role'] !== 'admin'
) {
    header("Location: login.php");
    exit();
}

// Fetch customer details and order statistics
$sql = "
    SELECT
        u.id,
        u.name,
        u.email,
        u.created_at,
        COUNT(o.id) AS total_orders,
        COALESCE(SUM(o.total_amount), 0) AS total_spent
    FROM users u
    LEFT JOIN orders o ON u.id = o.user_id
    WHERE u.role = 'user'
    GROUP BY u.id, u.name, u.email, u.created_at
    ORDER BY u.id ASC
";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Database error: " . htmlspecialchars(mysqli_error($conn)));
}

$totalCustomers = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Customers | PurpleCart</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f5f3fa;
    color: #211c2b;
}

.container {
    padding: 35px;
}

.back {
    color: #7138d8;
    text-decoration: none;
    font-size: 14px;
}

.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin: 25px 0;
}

.header h1 {
    font-size: 27px;
    margin: 0;
}

.count-card {
    background: white;
    padding: 20px 24px;
    border-radius: 12px;
    border: 1px solid #eee9f5;
    margin-bottom: 22px;
}

.count-card p {
    color: #827b8d;
    font-size: 13px;
    margin: 0 0 8px;
}

.count-card h2 {
    margin: 0;
    font-size: 25px;
}

.table-box {
    background: white;
    padding: 22px;
    border-radius: 14px;
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th, td {
    padding: 17px 13px;
    text-align: left;
    border-bottom: 1px solid #eeeaf3;
    font-size: 13px;
    vertical-align: middle;
}

th {
    background: #f6f1ff;
    color: #7138d8;
    font-weight: 600;
}

.customer-name {
    font-weight: 600;
}

.customer-id {
    color: #7138d8;
    font-weight: 600;
}

.order-count {
    background: #eee7ff;
    color: #7138d8;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
}

.amount {
    font-weight: 600;
}

.empty {
    text-align: center;
    padding: 30px;
    color: #777080;
}

.footer {
    color: #928a9b;
    font-size: 12px;
    margin-top: 25px;
}

@media(max-width: 700px) {
    .container {
        padding: 15px;
    }

    .table-box {
        padding: 12px;
    }

    table {
        min-width: 850px;
    }
}
</style>

</head>

<body>

<div class="container">

<a href="admin.php" class="back">
    ← Back to Dashboard
</a>

<div class="header">
    <h1>Customer Management</h1>
</div>

<div class="count-card">
    <p>Total Registered Customers</p>
    <h2><?php echo $totalCustomers; ?></h2>
</div>

<div class="table-box">

<table>

<thead>
<tr>
    <th>Customer ID</th>
    <th>Customer Name</th>
    <th>Email Address</th>
    <th>Registration Date</th>
    <th>Total Orders</th>
    <th>Total Spent</th>
</tr>
</thead>

<tbody>

<?php if ($totalCustomers > 0): ?>

<?php while ($customer = mysqli_fetch_assoc($result)): ?>

<tr>

<td class="customer-id">
    #<?php echo (int)$customer['id']; ?>
</td>

<td class="customer-name">
    <?php echo htmlspecialchars($customer['name']); ?>
</td>

<td>
    <?php echo htmlspecialchars($customer['email']); ?>
</td>

<td>
    <?php echo htmlspecialchars($customer['created_at'] ?? 'N/A'); ?>
</td>

<td>
    <span class="order-count">
        <?php echo (int)$customer['total_orders']; ?>
    </span>
</td>

<td class="amount">
    ₹<?php echo number_format((float)$customer['total_spent'], 2); ?>
</td>

</tr>

<?php endwhile; ?>

<?php else: ?>

<tr>
    <td colspan="6" class="empty">
        No customers registered yet.
    </td>
</tr>

<?php endif; ?>

</tbody>
</table>

</div>

<p class="footer">
    © 2026 PurpleCart. Customer Management.
</p>

</div>

</body>
</html>
