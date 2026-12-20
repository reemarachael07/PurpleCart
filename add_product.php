
<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id']) ||
    !isset($_SESSION['user_role']) ||
    $_SESSION['user_role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = (float)$_POST['price'];
    $category = trim($_POST['category']);
    $stock = (int)$_POST['stock'];

    if (
        $name === "" ||
        $description === "" ||
        $category === "" ||
        $price <= 0 ||
        $stock < 0 ||
        !isset($_FILES['image']) ||
        $_FILES['image']['error'] !== UPLOAD_ERR_OK
    ) {
        $message = "Please enter valid product details and select an image.";
    } else {

        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $extension = strtolower(
            pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION)
        );

        $imageInfo = getimagesize($_FILES['image']['tmp_name']);

        if (
            !in_array($extension, $allowed) ||
            $imageInfo === false ||
            $_FILES['image']['size'] > 2 * 1024 * 1024
        ) {
            $message = "Upload a valid JPG, PNG or WEBP image under 2 MB.";
        } else {

            $image = uniqid('product_', true) . '.' . $extension;
            $uploadPath = __DIR__ . '/images/' . $image;

            if (move_uploaded_file(
                $_FILES['image']['tmp_name'],
                $uploadPath
            )) {

                $sql = "INSERT INTO products
                (name, description, price, image, category, stock)
                VALUES (?, ?, ?, ?, ?, ?)";

                $stmt = mysqli_prepare($conn, $sql);

                mysqli_stmt_bind_param(
                    $stmt,
                    "ssdssi",
                    $name,
                    $description,
                    $price,
                    $image,
                    $category,
                    $stock
                );

                if (mysqli_stmt_execute($stmt)) {
                    mysqli_stmt_close($stmt);
                    header("Location: admin_products.php");
                    exit();
                } else {
                    unlink($uploadPath);
                    $message = "Unable to save product. Please try again.";
                }

                mysqli_stmt_close($stmt);

            } else {
                $message = "Image upload failed.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Add Product | PurpleCart</title>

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
    max-width: 850px;
    margin: 40px auto;
    padding: 20px;
}

.back {
    color: #7138d8;
    text-decoration: none;
}

h1 {
    margin-top: 25px;
}

.form-box {
    background: white;
    padding: 30px;
    border-radius: 14px;
    margin-top: 25px;
}

label {
    display: block;
    margin: 18px 0 8px;
    font-weight: 600;
}

input, textarea, select {
    width: 100%;
    padding: 13px;
    border: 1px solid #ddd6eb;
    border-radius: 8px;
    font-size: 14px;
    font-family: inherit;
}

textarea {
    min-height: 110px;
    resize: vertical;
}

input:focus, textarea:focus, select:focus {
    outline: none;
    border-color: #7138d8;
}

.submit-btn {
    margin-top: 25px;
    width: 100%;
    padding: 14px;
    background: #7138d8;
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 15px;
    cursor: pointer;
}

.submit-btn:hover {
    background: #5725b5;
}

.message {
    color: #d32f2f;
    margin-top: 15px;
}

</style>
</head>

<body>

<div class="container">

<a href="admin_products.php" class="back">
← Back to Products
</a>

<h1>Add New Product</h1>

<p>Enter the details below to add a product to your store.</p>

<div class="form-box">

<form method="POST" enctype="multipart/form-data">

<label>Product Name</label>
<input type="text" name="name" required>

<label>Product Description</label>
<textarea name="description" required></textarea>

<label>Price (₹)</label>
<input type="number" name="price" min="0.01"
step="0.01" required>

<label>Category</label>
<select name="category" required>
    <option value="">Select Category</option>
    <option value="Electronics">Electronics</option>
    <option value="Fashion">Fashion</option>
    <option value="Accessories">Accessories</option>
    <option value="Home & Living">Home & Living</option>
    <option value="Beauty">Beauty</option>
</select>

<label>Stock Quantity</label>
<input type="number" name="stock" min="0" required>

<label>Product Image</label>
<input type="file" name="image"
accept=".jpg,.jpeg,.png,.webp" required>

<button type="submit" class="submit-btn">
+ Add Product
</button>

<?php if ($message !== ""): ?>
<p class="message">
<?php echo htmlspecialchars($message); ?>
</p>
<?php endif; ?>

</form>

</div>
</div>

</body>
</html>
