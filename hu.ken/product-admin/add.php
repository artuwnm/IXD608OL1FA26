<?php
require_once __DIR__ . '/../parts/db-pdo.php';

session_start();

if (empty($_SESSION['admin_csrf'])) {
    $_SESSION['admin_csrf'] = bin2hex(random_bytes(32));
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = filter_var($_POST['price'] ?? '', FILTER_VALIDATE_FLOAT);
    $category = trim($_POST['category'] ?? '');
    $stock = filter_var($_POST['stock'] ?? '', FILTER_VALIDATE_INT);
    $image = trim($_POST['image'] ?? '');

    if (!hash_equals($_SESSION['admin_csrf'], $_POST['csrf'] ?? '')) {

        $error = 'Invalid request. Please refresh the page.';

    } elseif (
        $name === '' ||
        $description === '' ||
        $category === '' ||
        $price === false ||
        $price <= 0 ||
        $stock === false ||
        $stock < 0 ||
        !preg_match('/^[a-zA-Z0-9_-]+\.(jpg|jpeg|png|webp)$/i', $image) ||
        !is_file(__DIR__ . '/../images/products/' . $image)
    ) {

        $error = 'Please enter valid product information and an existing image filename.';

    } else {

        try {

            $stmt = $pdo->prepare("
                INSERT INTO products
                (name, description, price, category, stock, image)
                VALUES (?, ?, ?, ?, ?, ?)
            ");

            $stmt->execute([
                $name,
                $description,
                $price,
                $category,
                $stock,
                $image
            ]);

            header('Location: index.php');
            exit;

        } catch (PDOException $e) {

            error_log($e->getMessage());
            $error = 'Unable to add product.';

        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Add Product | Morning Brew Coffee</title>

    <link rel="stylesheet" href="../css/storetheme.css">

</head>

<body>

<main>
    <section class="section">
        <div class="container">

            <div class="section-heading">

                <p class="eyebrow">Product Administration</p>

                <h1>Add New Product</h1>

                <p>Create a new coffee product for your store.</p>

            </div>

            <?php if ($error): ?>

                <p style="color: red;">
                    <?= htmlspecialchars($error) ?>
                </p>

            <?php endif; ?>

            <div class="admin-form-card">

                <form method="post" class="admin-form">

                    <input type="hidden"
                           name="csrf"
                           value="<?= htmlspecialchars($_SESSION['admin_csrf']) ?>">

                    <label for="name">Product Name</label>

                    <input type="text"
                           id="name"
                           name="name"
                           required>

                    <label for="description">Description</label>

                    <textarea id="description"
                              name="description"
                              rows="4"
                              required></textarea>

                    <label for="price">Price ($)</label>

                    <input type="number"
                           id="price"
                           name="price"
                           min="0.01"
                           step="0.01"
                           required>

                    <label for="category">Category</label>

                    <input type="text"
                           id="category"
                           name="category"
                           value="coffee"
                           required>

                    <label for="stock">Stock Quantity</label>

                    <input type="number"
                           id="stock"
                           name="stock"
                           min="0"
                           required>

                    <label for="image">Image Filename</label>

                    <input type="text"
                           id="image"
                           name="image"
                           placeholder="house-blend.jpeg"
                           required>

                    <button type="submit"
                            class="button button-primary">

                        Add Product

                    </button>

                    <a href="index.php" class="text-link">
                        Cancel
                    </a>

                </form>

            </div>

        </div>
    </section>
</main>

</body>
</html>