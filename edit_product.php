
<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id']) ||
    !isset($_SESSION['user_role']) ||
    $_SESSION['user_role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: admin_products.php");
    exit();
}

$id = (int)$_GET['id'];
$message = "";

// Fetch existing product
$stmt = mysqli_prepare($conn, "SELECT * FROM products WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$product = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$product) {
    die("Product not found.");
}

// Update product
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = (float)$_POST['price'];
    $category = trim($_POST['category']);
    $stock = (int)$_POST['stock'];

    $image = $product['image'];
    $newImagePath = "";

    if (
        $name === "" ||
        $description === "" ||
        $category === "" ||
        $price <= 0 ||
        $stock < 0
    ) {
        $message = "Please enter valid product details.";
    } else {

        // Optional image upload
        if (
            isset($_FILES['image']) &&
            $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE
        ) {

            if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
                $message = "Image upload failed.";
            } else {

                $extension = strtolower(
                    pathinfo(
                        $_FILES['image']['name'],
                        PATHINFO_EXTENSION
                    )
                );

                $allowed = ['jpg', 'jpeg', 'png', 'webp'];

                $imageInfo = getimagesize($_FILES['image']['tmp_name']);

                if (
                    !in_array($extension, $allowed) ||
                    $imageInfo === false ||
                    $_FILES['image']['size'] > 2 * 1024 * 1024
                ) {
                    $message = "Upload a valid JPG, PNG or WEBP image under 2 MB.";
                } else {

                    $image = uniqid('product_', true) . '.' . $extension;

                    $newImagePath = __DIR__ . '/images/' . $image;

                    if (!move_uploaded_file(
                        $_FILES['image']['tmp_name'],
                        $newImagePath
                    )) {
                        $message = "Unable to upload image.";
                    }
                }
            }
        }

        if ($message === "") {

            $sql = "UPDATE products
                    SET name = ?,
                        description = ?,
                        price = ?,
                        image = ?,
                        category = ?,
                        stock = ?
                    WHERE id = ?";

            $stmt = mysqli_prepare($conn, $sql);

            mysqli_stmt_bind_param(
                $stmt,
                "ssdssii",
                $name,
                $description,
                $price,
                $image,
                $category,
                $stock,
                $id
            );

            if (mysqli_stmt_execute($stmt)) {

                mysqli_stmt_close($stmt);

                header("Location: admin_products.php");
                exit();

            } else {

                if ($newImagePath !== "" && file_exists($newImagePath)) {
                    unlink($newImagePath);
                }

                $message = "Unable to update product.";
                mysqli_stmt_close($stmt);
            }
        }
    }

    // Keep entered details visible if validation fails
    $product['name'] = $name;
    $product['description'] = $description;
    $product['price'] = $price;
    $product['category'] = $category;
    $product['stock'] = $stock;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Edit Product | PurpleCart</title>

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
    margin: 35px auto;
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

.current-image {
    width: 110px;
    height: 110px;
    object-fit: contain;
    display: block;
    margin: 12px 0;
    border: 1px solid #eeeaf3;
    border-radius: 8px;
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

@media(max-width: 600px) {
    .container {
        padding: 15px;
    }

    .form-box {
        padding: 20px;
    }
}

</style>

</head>

<body>

<div class="container">

<a href="admin_products.php" class="back">
← Back to Products
</a>

<h1>Edit Product</h1>

<p>Update your product information below.</p>

<div class="form-box">

<form method="POST" enctype="multipart/form-data">

<label>Product Name</label>

<input
    type="text"
    name="name"
    value="<?php echo htmlspecialchars($product['name']); ?>"
    required
>

<label>Product Description</label>

<textarea name="description" required><?php
echo htmlspecialchars($product['description']);
?></textarea>

<label>Price (₹)</label>

<input
    type="number"
    name="price"
    min="0.01"
    step="0.01"
    value="<?php echo htmlspecialchars((string)$product['price']); ?>"
    required
>

<label>Category</label>

<select name="category" required>

    <option value="">Select Category</option>

    <?php
    $categories = [
        'Electronics',
        'Fashion',
        'Accessories',
        'Home & Living',
        'Beauty'
    ];

    foreach ($categories as $category):
    ?>

        <option
            value="<?php echo htmlspecialchars($category); ?>"
            <?php echo $product['category'] === $category ? 'selected' : ''; ?>
        >
            <?php echo htmlspecialchars($category); ?>
        </option>

    <?php endforeach; ?>

</select>

<label>Stock Quantity</label>

<input
    type="number"
    name="stock"
    min="0"
    value="<?php echo (int)$product['stock']; ?>"
    required
>

<label>Current Product Image</label>

<img
    class="current-image"
    src="images/<?php echo htmlspecialchars($product['image']); ?>"
    alt="Current Product"
>

<label>Change Product Image (Optional)</label>

<input
    type="file"
    name="image"
    accept=".jpg,.jpeg,.png,.webp"
>

<button type="submit" class="submit-btn">
Save Changes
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
