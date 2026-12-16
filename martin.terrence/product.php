<?php
// GEMWHIZ - Individual Product Detail

require_once dirname(__DIR__, 3) . '/private_config/database.php';

// Get the product ID from the URL.
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

$product = null;

if ($id && $id > 0) {
    $stmt = $conn->prepare(
        "SELECT id, name, description, price, category, quantity, image
         FROM products
         WHERE id = ?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $result = $stmt->get_result();
    $product = $result->fetch_assoc();

    $stmt->close();
}

include __DIR__ . '/parts/header.php';
?>

<style>

.product-detail {
    max-width: 1200px;
    margin: 20px auto;
}

.product-detail-container {
    display: grid;
    grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
    gap: 35px;
    align-items: start;
    margin-top: 24px;
}

.product-detail .product-image {
    background: transparent;
    border-radius: 8px;
    overflow: hidden;
}

.product-detail .product-image img {
    display: block;
    width: 100%;
    max-width: 100%;
    height: auto;
    border-radius: 8px;
    object-fit: contain;
}

.product-detail .product-info {
    background: #fff;
    border: 1px solid #d8d2c8;
    border-radius: 8px;
    padding: 30px;
}

.product-detail .product-info h1 {
    margin: 0 0 20px;
    font-size: 30px;
    line-height: 1.3;
}

.product-detail .product-price {
    color: #85552f;
    font-size: 28px;
    font-weight: bold;
    margin-bottom: 24px;
}

.product-detail .product-info p {
    line-height: 1.7;
}

.product-detail .product-info form {
    margin-top: 25px;
    padding-top: 20px;
    border-top: 1px solid #ded8cf;
}

.product-detail label {
    display: block;
    font-weight: bold;
    margin-bottom: 10px;
}

.product-detail input[type="number"] {
    display: block;
    width: 90px;
    padding: 12px;
    margin-bottom: 20px;
    border: 1px solid #B98555;
    border-radius: 5px;
    background: #F8F6F2;
    font-size: 16px;
}

.product-detail .button {
    display: block;
    width: 100%;
    padding: 15px 20px;
    background: #85552f;
    color: #fff;
    border: none;
    border-radius: 5px;
    text-align: center;
    text-decoration: none;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
}

.product-detail .button:hover {
    background: #634025;
}

.product-detail .back-to-shop {
    color: #85552f;
    font-weight: bold;
    text-decoration: none;
}

.product-detail .back-to-shop:hover {
    text-decoration: underline;
}

@media (max-width: 768px) {

    .product-detail-container {
        grid-template-columns: 1fr;
        gap: 20px;
    }

    .product-detail .product-info {
        padding: 22px;
    }

    .product-detail .product-info h1 {
        font-size: 25px;
    }

    .product-detail .product-price {
        font-size: 24px;
    }
}

</style>

<section class="product-detail">

    <?php if ($product): ?>

        <p>
            <a href="products.php" class="back-to-shop">
                &larr; Back to Shop
            </a>
        </p>

        <div class="product-detail-container">

            <div class="product-image">

                <?php if (!empty($product['image'])): ?>

                    <img
                        src="img/<?= htmlspecialchars(
                            rawurlencode(basename($product['image'])),
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>"
                        alt="<?= htmlspecialchars(
                            $product['name'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>"
                    >

                <?php else: ?>

                    <p>Product photograph coming soon.</p>

                <?php endif; ?>

            </div>

            <div class="product-info">

                <h1>
                    <?= htmlspecialchars(
                        $product['name'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>
                </h1>

                <p class="product-price">
                    $<?= number_format(
                        (float)$product['price'],
                        2
                    ) ?>
                </p>

                <p>
                    <?= htmlspecialchars(
                        $product['description'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>
                </p>

                <p>
                    <strong>Category:</strong>

                    <?= htmlspecialchars(
                        $product['category'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>
                </p>

                <p>
                    <strong>Availability:</strong>

                    <?= (int)$product['quantity'] > 0
                        ? 'In Stock'
                        : 'Out of Stock' ?>
                </p>

                <?php if ((int)$product['quantity'] > 0): ?>

                    <form action="cart.php" method="POST">

                        <input
                            type="hidden"
                            name="product_id"
                            value="<?= (int)$product['id'] ?>"
                        >

                        <label for="quantity">
                            Quantity:
                        </label>

                        <input
                            type="number"
                            id="quantity"
                            name="quantity"
                            value="1"
                            min="1"
                            max="<?= (int)$product['quantity'] ?>"
                            required
                        >

                        <button
                            type="submit"
                            name="add_to_cart"
                            class="button"
                        >
                            Add to Cart
                        </button>

                    </form>

                <?php else: ?>

                    <p>This item is currently unavailable.</p>

                <?php endif; ?>

            </div>

        </div>

    <?php else: ?>

        <h1>Product Not Found</h1>

        <p>
            Sorry, we couldn't find that gemstone.
        </p>

        <a href="products.php" class="button">
            Return to Shop
        </a>

    <?php endif; ?>

</section>

<?php
include __DIR__ . '/parts/footer.php';
$conn->close();
?>