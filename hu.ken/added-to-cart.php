
<?php

require_once __DIR__ . '/parts/session.php';
require_once __DIR__ . '/parts/products-data.php';

$added = $_SESSION['last_added'] ?? null;

if (!$added || !isset($products[$added['id']])) {
    header('Location: products.php');
    exit;
}

$product = $products[$added['id']];
$quantity = (int) $added['quantity'];
$price = (float) $product['price'];
$total = $price * $quantity;

$image = 'images/products/' . basename($product['image']);

function escapeAdded($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Added to Cart | Morning Brew Coffee</title>

    <link rel="stylesheet" href="css/storetheme.css">

    <style>

        .added-card {
            max-width: 700px;
            margin: 40px auto;
            padding: 32px;
            background: #fff;
            border: 1px solid #e5ded7;
            border-radius: 12px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.05);
        }

        .added-heading {
            text-align: center;
            margin-bottom: 30px;
        }

        .added-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 64px;
            height: 64px;
            margin: 0 auto 16px;
            border-radius: 50%;
            background: #e7f2e9;
            color: #357a45;
            font-size: 32px;
        }

        .added-product {
            display: flex;
            align-items: center;
            gap: 24px;
            padding: 24px 0;
            border-top: 1px solid #e5ded7;
            border-bottom: 1px solid #e5ded7;
        }

        .added-product img {
            width: 150px;
            height: 150px;
            object-fit: contain;
            border-radius: 8px;
        }

        .added-details {
            flex: 1;
        }

        .added-details p {
            margin: 6px 0;
        }

        .added-price {
            font-size: 20px;
            font-weight: 600;
            color: #4b3024;
        }

        .added-actions {
            display: flex;
            gap: 16px;
            margin-top: 24px;
        }

        .added-button {
            flex: 1;
            display: block;
            padding: 14px 20px;
            border-radius: 6px;
            text-align: center;
            text-decoration: none;
            font-weight: 600;
        }

        .added-primary {
            background: #4b3024;
            color: #fff;
        }

        .added-secondary {
            border: 1px solid #4b3024;
            color: #4b3024;
        }

        .added-button:hover {
            opacity: 0.85;
        }

        @media (max-width: 600px) {

            .added-card {
                padding: 20px;
                margin: 20px auto;
            }

            .added-product {
                gap: 16px;
            }

            .added-product img {
                width: 100px;
                height: 100px;
            }

            .added-actions {
                flex-direction: column;
            }

        }

    </style>

</head>

<body>

<?php include __DIR__ . '/parts/nav.php'; ?>

<main>

    <section class="section">

        <div class="container">

            <div class="added-card">

                <div class="added-heading">

                    <?php if ($quantity > 0): ?>

                        <div class="added-icon">&#10003;</div>

                        <h1>Added to Your Cart!</h1>

                        <p>Your item has been successfully added.</p>

                    <?php else: ?>

                        <h1>Cart Quantity Limit Reached</h1>

                        <p>You already have the maximum quantity of this item.</p>

                    <?php endif; ?>

                </div>

                <div class="added-product">

                    <img
                        src="<?= escapeAdded($image) ?>"
                        alt="<?= escapeAdded($product['name']) ?>"
                    >

                    <div class="added-details">

                        <h2><?= escapeAdded($product['name']) ?></h2>

                        <p>
                            Size: <?= escapeAdded($added['size']) ?>
                        </p>

                        <p>
                            Grind: <?= escapeAdded($added['grind']) ?>
                        </p>

                        <p>
                            Quantity Added: <?= $quantity ?>
                        </p>

                        <p>
                            Quantity in Cart:
                            <?= (int) $added['cart_quantity'] ?>
                        </p>

                        <?php if ($quantity > 0): ?>

                            <p class="added-price">
                                $<?= number_format($total, 2) ?>
                            </p>

                        <?php endif; ?>

                    </div>

                </div>

                <div class="added-actions">

                    <a href="cart.php"
                       class="added-button added-primary">
                        View Cart
                    </a>

                    <a href="products.php"
                       class="added-button added-secondary">
                        Continue Shopping
                    </a>

                </div>

            </div>

        </div>

    </section>

</main>

</body>
</html>
