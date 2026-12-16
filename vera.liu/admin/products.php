<?php
session_start();
require __DIR__ . '/../config.php';

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

if (empty($_SESSION['admin_csrf'])) {
    $_SESSION['admin_csrf'] = bin2hex(random_bytes(32));
}

$token = $_SESSION['admin_csrf'];
$id = (int)($_GET['id'] ?? 0);
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!hash_equals($token, $_POST['csrf'] ?? '')) {
        die('Invalid request.');
    }

    $action = $_POST['action'] ?? '';

    if ($action === 'delete' && $id > 0) {
        $stmt = $conn->prepare(
            "DELETE FROM products WHERE id = ?"
        );
        $stmt->bind_param("i", $id);
        $stmt->execute();
        header("Location: products.php");
        exit;
    }

    if ($action === 'save') {

        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $url = trim($_POST['url'] ?? '');
        $price = (float)($_POST['price'] ?? 0);
        $category = trim($_POST['category'] ?? '');
        $thumbnail = trim($_POST['thumbnail'] ?? '');
        $images = trim($_POST['images'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if ($name === '' || $category === '' || $price < 0) {
            $error = 'Please enter valid product information.';
        } else {

            if ($id > 0) {
                $stmt = $conn->prepare(
                    "UPDATE products SET
                    name=?, email=?, url=?, price=?,
                    category=?, thumbnail=?, images=?,
                    description=?, date_modify=NOW()
                    WHERE id=?"
                );

                $stmt->bind_param(
                    "sssdssssi",
                    $name, $email, $url, $price,
                    $category, $thumbnail, $images,
                    $description, $id
                );

            } else {
                $stmt = $conn->prepare(
                    "INSERT INTO products
                    (name, email, url, price, category,
                    thumbnail, images, description,
                    date_create, date_modify)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())"
                );

                $stmt->bind_param(
                    "sssdssss",
                    $name, $email, $url, $price,
                    $category, $thumbnail, $images,
                    $description
                );
            }

            if (!$stmt->execute()) {
                die("Database error: " . e($stmt->error));
            }
            header("Location: products.php");
            exit;
        }
    }
}

$isNew = isset($_GET['new']);
$product = [];

if ($id > 0) {
    $stmt = $conn->prepare(
        "SELECT * FROM products WHERE id=?"
    );
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $product = $stmt->get_result()->fetch_assoc();

    if (!$product) {
        die('Product not found.');
    }
}

if ($error !== '') {
    $product = $_POST;
}

$products = $conn->query(
    "SELECT * FROM products ORDER BY id ASC"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Product Admin | LUNE Jewelry</title>

<style>
* { box-sizing: border-box; }

body {
    margin: 0;
    font-family: "Inter", sans-serif;
    background: #f7f5f1;
    color: #222;
}

header {
    background: #222;
    color: white;
    padding: 24px 5%;
}

header h1 {
    margin: 0 0 16px;
    font-size: 24px;
}

nav {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
}

nav a {
    color: white;
    text-decoration: none;
}

main {
    max-width: 1100px;
    margin: 40px auto;
    padding: 0 20px;
}

.card {
    background: white;
    padding: 24px;
    border-radius: 8px;
    margin-bottom: 24px;
}

.table-wrap {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th, td {
    padding: 16px 12px;
    border-bottom: 1px solid #ddd;
    text-align: left;
}

th {
    background: #f3f1ed;
}

label {
    display: block;
    margin: 18px 0 8px;
    font-weight: bold;
}

input, textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #ccc;
    border-radius: 4px;
    font: inherit;
}

textarea {
    min-height: 120px;
}

.button, button {
    display: inline-block;
    padding: 12px 20px;
    background: #222;
    color: white;
    border: 0;
    border-radius: 4px;
    text-decoration: none;
    cursor: pointer;
}

.delete {
    background: #9c3434;
}

.actions {
    display: flex;
    gap: 12px;
    margin-top: 24px;
}

.thumbnail {
    width: 64px;
    height: 64px;
    object-fit: cover;
    background: #eee;
}

.error {
    color: #9c3434;
}
</style>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">
</head>

<body>

<header>
    <h1>LUNE | Product Administration</h1>
    <nav>
        <a href="products.php">Product List</a>
        <a href="products.php?new=1">Add New Product</a>
        <a href="index.php">User Admin</a>
        <a href="../index.php">Back to Website</a>
    </nav>
</header>

<main>

<?php if ($id > 0 || $isNew): ?>

<div class="card">

    <h2><?= $isNew ? 'Add New Product' : 'Edit Product' ?></h2>

    <?php if ($error): ?>
        <p class="error"><?= e($error) ?></p>
    <?php endif; ?>

    <form method="post">

        <input type="hidden" name="csrf" value="<?= e($token) ?>">
        <input type="hidden" name="action" value="save">

        <label>Product Name</label>
        <input name="name" maxlength="64" required
               value="<?= e($product['name'] ?? '') ?>">

        <label>Price ($)</label>
        <input type="number" name="price"
               step="0.01" min="0" required
               value="<?= e($product['price'] ?? '') ?>">

        <label>Category</label>
        <input name="category" maxlength="32" required
               value="<?= e($product['category'] ?? '') ?>">

        <label>Description</label>
        <textarea name="description"><?= e($product['description'] ?? '') ?></textarea>

        <label>Contact Email</label>
        <input type="email" name="email" maxlength="128" required
               value="<?= e($product['email'] ?? 'hello@example.com') ?>">

        <label>Product URL</label>
        <input type="url" name="url" maxlength="256" required
               value="<?= e($product['url'] ?? 'https://example.com/') ?>">

        <label>Thumbnail Filename</label>
        <input name="thumbnail" maxlength="128"
               value="<?= e($product['thumbnail'] ?? '') ?>">

        <label>Additional Images (comma-separated)</label>
        <input name="images" maxlength="256"
               value="<?= e($product['images'] ?? '') ?>">

        <div class="actions">
            <button type="submit">Save Product</button>
            <a class="button" href="products.php">Cancel</a>
        </div>

    </form>

</div>

<?php if ($id > 0): ?>

<div class="card">
    <h3>Delete Product</h3>
    <p>This action permanently removes the product.</p>

    <form method="post"
          onsubmit="return confirm('Delete this product?');">

        <input type="hidden" name="csrf" value="<?= e($token) ?>">
        <input type="hidden" name="action" value="delete">

        <button class="delete" type="submit">
            Delete Product
        </button>

    </form>
</div>

<?php endif; ?>

<?php else: ?>

<div class="card">

    <h2>Product List</h2>
    <p><?= $products->num_rows ?> products in database</p>

    <a class="button" href="products.php?new=1">
        + Add New Product
    </a>

    <div class="table-wrap" style="margin-top: 24px;">

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Product Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>

        <?php while ($row = $products->fetch_assoc()): ?>

            <tr>
                <td><?= (int)$row['id'] ?></td>

                <td>
                    <?php if (
                        $row['thumbnail'] &&
                        is_file(__DIR__ . '/../images/products/' . basename($row['thumbnail']))
                    ): ?>
                        <img class="thumbnail"
                             src="../images/products/<?= rawurlencode(basename($row['thumbnail'])) ?>"
                             alt="<?= e($row['name']) ?>">
                    <?php else: ?>
                        No image
                    <?php endif; ?>
                </td>

                <td><?= e($row['name']) ?></td>
                <td><?= e($row['category']) ?></td>

                <td>$<?= number_format((float)$row['price'], 2) ?></td>

                <td>
                    <a class="button"
                       href="products.php?id=<?= (int)$row['id'] ?>">
                        Edit
                    </a>
                </td>
            </tr>

        <?php endwhile; ?>

        </tbody>
    </table>

    </div>
</div>

<?php endif; ?>

</main>
</body>
</html>
