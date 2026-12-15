<?php

require_once __DIR__ . '/../../php/auth.php';
require_once __DIR__ . '/../../php/functions.php';

$products = [];
$error = '';

try {
    $conn = makeConn();

    $result = makeQuery(
        $conn,
        "SELECT id, name, price, category
         FROM products
         ORDER BY id ASC"
    );

    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }

    $result->free();
    $conn->close();

} catch (Throwable $e) {
    error_log($e->getMessage());
    $error = 'Unable to load products.';
}

function escapeAdmin($value) {
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}

$csrfToken = sopheaCsrfToken();

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="robots" content="noindex, nofollow">

    <title>SOPHEA | Product Administration</title>

    <link rel="stylesheet"
          href="/IXD608OL1FA26/amaya.jonathan/css/admin.css?v=5">

</head>

<body>

    <?php include __DIR__ . '/../../parts/admin-header.php'; ?>

    <main class="container">

        <h1 class="page-title">
            Product Administration
        </h1>

        <p class="page-description">
            Manage products in the SOPHEA collection.
        </p>

        <a href="products.php#product-form"
           class="button">
            Add New Product
        </a>

        <section class="product-section">

            <div class="section-heading">
                <h2>Product List</h2>
            </div>

            <?php if ($error !== ''): ?>

                <p class="message error">
                    <?= escapeAdmin($error) ?>
                </p>

            <?php elseif (empty($products)): ?>

                <p class="message">
                    No products found.
                </p>

            <?php else: ?>

                <ul class="product-list">

                    <?php foreach ($products as $product): ?>

                        <li>

                            <a href="products.php?id=<?= (int) $product['id'] ?>#product-form">

                                <div>

                                    <span class="product-name">
                                        <?= escapeAdmin($product['name']) ?>
                                    </span>

                                    <span class="product-category">
                                        <?= escapeAdmin($product['category']) ?>
                                    </span>

                                </div>

                                <div class="product-details">

                                    <span class="product-price">
                                        $<?= number_format(
                                            (float) $product['price'],
                                            2
                                        ) ?>
                                    </span>

                                    <span class="edit-link">
                                        Edit
                                    </span>

                                </div>

                            </a>

                        </li>

                    <?php endforeach; ?>

                </ul>

            <?php endif; ?>

        </section>

    </main>

    <?php include __DIR__ . '/../../parts/admin-footer.php'; ?>

</body>
</html>