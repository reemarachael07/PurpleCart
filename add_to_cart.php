
<?php
session_start();
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $product_id = (int) $_POST['product_id'];

    $sql = "SELECT id, stock FROM products WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "i", $product_id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $product = mysqli_fetch_assoc($result);

    if ($product && $product['stock'] > 0) {

        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        $current_quantity = $_SESSION['cart'][$product_id] ?? 0;

        if ($current_quantity < $product['stock']) {
            $_SESSION['cart'][$product_id] = $current_quantity + 1;
        }
    }

    mysqli_stmt_close($stmt);
}

header("Location: cart.php");
exit();
?>
