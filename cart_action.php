
<?php
session_start();
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $product_id = (int)($_POST['product_id'] ?? 0);
    $action = $_POST['action'] ?? '';

    if ($product_id > 0 && isset($_SESSION['cart'][$product_id])) {

        if ($action === 'remove') {

            unset($_SESSION['cart'][$product_id]);

        } elseif ($action === 'update') {

            $quantity = (int)($_POST['quantity'] ?? 1);

            $sql = "SELECT stock FROM products WHERE id = ?";
            $stmt = mysqli_prepare($conn, $sql);

            mysqli_stmt_bind_param($stmt, "i", $product_id);
            mysqli_stmt_execute($stmt);

            $result = mysqli_stmt_get_result($stmt);
            $product = mysqli_fetch_assoc($result);

            if ($product && $quantity > 0 && $quantity <= $product['stock']) {
                $_SESSION['cart'][$product_id] = $quantity;
            }

            mysqli_stmt_close($stmt);
        }
    }
}

header("Location: cart.php");
exit();
?>
