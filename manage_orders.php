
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

// Update order status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {

    $order_id = (int)$_POST['order_id'];
    $status = $_POST['status'];

    $allowed = ['Pending', 'Processing', 'Shipped', 'Delivered', 'Cancelled'];

    if (in_array($status, $allowed, true)) {

        $stmt = mysqli_prepare(
            $conn,
            "UPDATE orders SET status = ? WHERE id = ?"
        );

        mysqli_stmt_bind_param($stmt, "si", $status, $order_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }

    header("Location: manage_orders.php");
    exit();
}

// Fetch orders and customer information
$sql = "SELECT orders.*, users.name, users.email
        FROM orders
        INNER JOIN users ON orders.user_id = users.id
        ORDER BY orders.id ASC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Manage Orders | PurpleCart</title>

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
}

.header {
    margin: 25px 0;
}

.header h1 {
    font-size: 27px;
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
}

.status-form {
    display: flex;
    align-items: center;
    gap: 8px;
}

select {
    padding: 9px;
    border: 1px solid #ddd;
    border-radius: 7px;
    background: white;
}

.update-btn {
    background: #7138d8;
    color: white;
    border: none;
    padding: 9px 12px;
    border-radius: 7px;
    cursor: pointer;
}

.update-btn:hover {
    background: #5725b5;
}

.empty {
    text-align: center;
    padding: 30px;
    color: #777;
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

<a href="admin.php" class="back">← Back to Dashboard</a>

<div class="header">
    <h1>Order Management</h1>
    <p>View and manage customer orders.</p>
</div>

<div class="table-box">

<table>

<thead>
<tr>
    <th>Order ID</th>
    <th>Customer</th>
    <th>Email</th>
    <th>Date</th>
    <th>Total</th>
    <th>Payment</th>
    <th>Status</th>
    <th>Update</th>
</tr>
</thead>

<tbody>

<?php if ($result && mysqli_num_rows($result) > 0): ?>

<?php while ($order = mysqli_fetch_assoc($result)): ?>

<tr>

<td>#<?php echo (int)$order['id']; ?></td>

<td><?php echo htmlspecialchars($order['name']); ?></td>

<td><?php echo htmlspecialchars($order['email']); ?></td>

<td><?php echo htmlspecialchars($order['created_at']); ?></td>

<td>₹<?php echo number_format((float)$order['total_amount'], 2); ?></td>

<td><?php echo htmlspecialchars($order['payment_method']); ?></td>

<td><?php echo htmlspecialchars($order['status']); ?></td>

<td>

<form method="POST" class="status-form">

<input type="hidden" name="order_id"
value="<?php echo (int)$order['id']; ?>">

<select name="status">

<?php
$statuses = [
    'Pending',
    'Processing',
    'Shipped',
    'Delivered',
    'Cancelled'
];

foreach ($statuses as $status):
?>

<option value="<?php echo $status; ?>"
<?php echo $order['status'] === $status ? 'selected' : ''; ?>>
<?php echo $status; ?>
</option>

<?php endforeach; ?>

</select>

<button type="submit" name="update_status"
class="update-btn">
Save
</button>

</form>

</td>

</tr>

<?php endwhile; ?>

<?php else: ?>

<tr>
<td colspan="8" class="empty">
No orders found.
</td>
</tr>

<?php endif; ?>

</tbody>
</table>

</div>
</div>

</body>
</html>
