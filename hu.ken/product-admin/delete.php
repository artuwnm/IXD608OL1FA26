
<?php
require_once __DIR__ . '/../parts/db-pdo.php';

session_start();

if (empty($_SESSION['admin_csrf'])) {
    $_SESSION['admin_csrf'] = bin2hex(random_bytes(32));
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    exit('Invalid product ID.');
}

$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    exit('Product not found.');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!hash_equals($_SESSION['admin_csrf'], $_POST['csrf'] ?? '')) {

        $error = 'Invalid request.';

    } else {

        try {

            $stmt = $pdo->prepare(
                "DELETE FROM products WHERE id = ?"
            );

            $stmt->execute([$id]);

            header('Location: index.php');
            exit;

        } catch (PDOException $e) {

            error_log($e->getMessage());
            $error = 'Unable to delete product.';

        }
    }
}

function escape($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Delete Product | Morning Brew Coffee</title>

    <link rel="stylesheet" href="../css/storetheme.css">

    <style>
        .delete-card {
            max-width: 550px;
            margin: 30px auto;
            padding: 32px;
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 12px;
            text-align: center;
        }

        .delete-button {
            background: #b42318;
            color: #fff;
            border: none;
            padding: 12px 24px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
        }

        .delete-actions {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 24px;
            margin-top: 24px;
        }
    </style>

</head>

<body>

<main>
    <section class="section">
        <div class="container">

            <div class="section-heading">

                <p class="eyebrow">Product Administration</p>

                <h1>Delete Product</h1>

            </div>

            <div class="delete-card">

                <?php if ($error): ?>

                    <p style="color: red;">
                        <?= escape($error) ?>
                    </p>

                <?php endif; ?>

                <img
                    src="../images/products/<?= escape(basename($product['image'])) ?>"
                    alt="<?= escape($product['name']) ?>"
                    style="width: 140px; height: 140px; object-fit: contain;"
                >

                <h2><?= escape($product['name']) ?></h2>

                <p>
                    Are you sure you want to delete this product?
                </p>

                <p style="color: #b42318;">
                    This action cannot be undone.
                </p>

                <form method="post">

                    <input type="hidden"
                           name="csrf"
                           value="<?= escape($_SESSION['admin_csrf']) ?>">

                    <div class="delete-actions">

                        <button type="submit"
                                class="delete-button">
                            Delete Product
                        </button>

                        <a href="index.php" class="text-link">
                            Cancel
                        </a>

                    </div>

                </form>

            </div>

        </div>
    </section>
</main>

</body>
</html>
