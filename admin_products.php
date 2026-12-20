
<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id']) ||
    !isset($_SESSION['user_role']) ||
    $_SESSION['user_role'] !== 'admin') {
    header("Location: login.php");
    exit();
}


$search = trim($_GET['search'] ?? '');
$category = trim($_GET['category'] ?? '');
$sort = $_GET['sort'] ?? 'default';

$sql = "SELECT * FROM products WHERE 1=1";

if ($search !== '') {
    $safeSearch = mysqli_real_escape_string($conn, $search);
    $sql .= " AND name LIKE '%$safeSearch%'";
}

if ($category !== '') {
    $safeCategory = mysqli_real_escape_string($conn, $category);
    $sql .= " AND category = '$safeCategory'";
}

$sortOptions = [
    'default' => 'id ASC',
    'price_low' => 'price ASC',
    'price_high' => 'price DESC'
];

$orderBy = $sortOptions[$sort] ?? 'id ASC';

$sql .= " ORDER BY $orderBy";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Manage Products | PurpleCart</title>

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
    display: inline-block;
    margin-bottom: 15px;
}

.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
}

.header h1 {
    font-size: 27px;
    margin: 0;
}

.add-btn {
    background: #7138d8;
    color: white;
    padding: 12px 20px;
    text-decoration: none;
    border-radius: 8px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.add-btn:hover {
    background: #5725b5;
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
    table-layout: auto;
}

th, td {
    padding: 16px 12px;
    border-bottom: 1px solid #eeeaf3;
    text-align: left;
    vertical-align: middle;
    white-space: nowrap;
}

th {
    background: #f6f1ff;
    color: #7138d8;
    font-weight: 600;
}

.product-img {
    width: 65px;
    height: 65px;
    object-fit: contain;
    border-radius: 8px;
    display: block;
}

/* ACTION BUTTONS */

.action-buttons {
    display: flex;
    align-items: center;
    justify-content: flex-start;
    gap: 10px;
    min-height: 65px;
}

.action-buttons form {
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0;
    padding: 0;
}

.edit-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    width: 76px;
    height: 36px;
    padding: 0 10px;
    background: #7138d8;
    color: white;
    text-decoration: none;
    border-radius: 7px;
    font-size: 13px;
    font-weight: 500;
    flex-shrink: 0;
}

.edit-btn:hover {
    background: #5725b5;
}

.delete-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    padding: 0;
    background: #fff0f1;
    color: #dc3545;
    border: none;
    border-radius: 7px;
    cursor: pointer;
    flex-shrink: 0;
}

.delete-btn:hover {
    background: #ffe0e3;
}

.action-buttons svg {
    display: block;
    flex-shrink: 0;
}

/* MOBILE RESPONSIVENESS */

@media (max-width: 600px) {

    .container {
        padding: 15px;
    }

    .header {
        gap: 15px;
        flex-wrap: wrap;
    }

    .header h1 {
        font-size: 23px;
    }

    .table-box {
        padding: 12px;
    }

    th, td {
        padding: 12px 10px;
    }

    .action-buttons {
        gap: 7px;
    }

}

/* SEARCH AND FILTER SECTION */

.filter-bar {
    display: flex;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
    margin-bottom: 20px;
    background: white;
    padding: 18px;
    border-radius: 12px;
}

.filter-bar input,
.filter-bar select {
    height: 42px;
    padding: 0 14px;
    border: 1px solid #e5dff0;
    border-radius: 8px;
    background: #faf9fd;
    color: #211c2b;
    font-size: 14px;
    outline: none;
}

.filter-bar input {
    flex: 1;
    min-width: 200px;
}

.filter-bar select {
    min-width: 170px;
}

.filter-bar input:focus,
.filter-bar select:focus {
    border-color: #7138d8;
}

.search-btn {
    height: 42px;
    padding: 0 20px;
    border: none;
    border-radius: 8px;
    background: #7138d8;
    color: white;
    cursor: pointer;
}

.clear-btn {
    color: #7138d8;
    text-decoration: none;
    font-size: 14px;
}

</style>

</head>

<body>

<div class="container">

<a href="admin.php" class="back">
← Back to Dashboard
</a>

<div class="header">

    <h1>Product Management</h1>

    <a href="add_product.php" class="add-btn">
        + Add Product
    </a>


</div>

<form method="GET" action="admin_products.php" class="filter-bar">

    <input
        type="text"
        name="search"
        placeholder="Search products..."
        value="<?php echo htmlspecialchars($search); ?>"
    >

    <select name="category">
        <option value="">All Categories</option>

        <?php
        $categoriesResult = mysqli_query(
            $conn,
            "SELECT DISTINCT category FROM products
             WHERE category IS NOT NULL AND category != ''
             ORDER BY category ASC"
        );

        while ($cat = mysqli_fetch_assoc($categoriesResult)):
        ?>

            <option
                value="<?php echo htmlspecialchars($cat['category']); ?>"
                <?php echo ($category === $cat['category']) ? 'selected' : ''; ?>
            >
                <?php echo htmlspecialchars($cat['category']); ?>
            </option>

        <?php endwhile; ?>
    </select>

    <select name="sort">
        <option value="default"
            <?php echo $sort === 'default' ? 'selected' : ''; ?>>
            Default Order
        </option>

        <option value="price_low"
            <?php echo $sort === 'price_low' ? 'selected' : ''; ?>>
            Price: Low to High
        </option>

        <option value="price_high"
            <?php echo $sort === 'price_high' ? 'selected' : ''; ?>>
            Price: High to Low
        </option>
    </select>

    <button type="submit" class="search-btn">Search</button>

    <a href="admin_products.php" class="clear-btn">Clear</a>

</form>

<div class="table-box">


<table>

<thead>

<tr>
    <th>ID</th>
    <th>Image</th>
    <th>Product Name</th>
    <th>Category</th>
    <th>Price</th>
    <th>Stock</th>
    <th>Actions</th>
</tr>

</thead>

<tbody>

<?php if ($result && mysqli_num_rows($result) > 0): ?>

<?php while ($product = mysqli_fetch_assoc($result)): ?>

<tr>

    <td>
        <?php echo (int)$product['id']; ?>
    </td>

    <td>
        <img
            class="product-img"
            src="images/<?php echo htmlspecialchars($product['image']); ?>"
            alt="<?php echo htmlspecialchars($product['name']); ?>"
        >
    </td>

    <td>
        <?php echo htmlspecialchars($product['name']); ?>
    </td>

    <td>
        <?php echo htmlspecialchars($product['category']); ?>
    </td>

    <td>
        ₹<?php echo number_format((float)$product['price'], 2); ?>
    </td>

    <td>
        <?php echo (int)$product['stock']; ?>
    </td>

    <!-- ACTIONS COLUMN -->

    <td>
        <div class="action-buttons">

            <a
                href="edit_product.php?id=<?php echo (int)$product['id']; ?>"
                class="edit-btn"
                title="Edit Product"
            >

                <svg width="16" height="16"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2"
                     stroke-linecap="round"
                     stroke-linejoin="round">

                    <path d="M12 20h9"/>
                    <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z"/>

                </svg>

                Edit

            </a>

            <form
                action="delete_product.php"
                method="POST"
                onsubmit="return confirm('Are you sure you want to delete this product?');"
            >

                <input
                    type="hidden"
                    name="product_id"
                    value="<?php echo (int)$product['id']; ?>"
                >

                <button
                    type="submit"
                    class="delete-btn"
                    title="Delete Product"
                >

                    <svg width="17" height="17"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <path d="M3 6h18"/>
                        <path d="M8 6V4h8v2"/>
                        <path d="m19 6-1 14H6L5 6"/>
                        <path d="M10 11v5M14 11v5"/>

                    </svg>

                </button>

            </form>

        </div>
    </td>

</tr>

<?php endwhile; ?>

<?php else: ?>

<tr>
    <td colspan="7" style="text-align:center;">
        No products found.
    </td>
</tr>

<?php endif; ?>

</tbody>

</table>

</div>

</div>

</body>
</html>
