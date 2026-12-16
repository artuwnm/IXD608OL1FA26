<?php
session_start();

require_once dirname(__DIR__, 3) . '/private_config/database.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $product_id = filter_input(
        INPUT_POST,
        'product_id',
        FILTER_VALIDATE_INT
    );

    $quantity = filter_input(
        INPUT_POST,
        'quantity',
        FILTER_VALIDATE_INT
    );

    if (isset($_POST['remove_id'])) {

        $remove_id = filter_input(
            INPUT_POST,
            'remove_id',
            FILTER_VALIDATE_INT
        );

        if ($remove_id) {
            unset($_SESSION['cart'][$remove_id]);
        }

    } elseif ($product_id && $quantity && $quantity > 0) {

        $stmt = $conn->prepare(
            "SELECT quantity FROM products WHERE id = ?"
        );

        $stmt->bind_param("i", $product_id);
        $stmt->execute();

        $product = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($product && (int)$product['quantity'] > 0) {

            $stock = (int)$product['quantity'];

            if (isset($_POST['update_quantity'])) {

                if (isset($_SESSION['cart'][$product_id])) {
                    $_SESSION['cart'][$product_id] = min(
                        $quantity,
                        $stock
                    );
                }

            } else {

                $current = $_SESSION['cart'][$product_id] ?? 0;

                $_SESSION['cart'][$product_id] = min(
                    $current + $quantity,
                    $stock
                );
            }
        }
    }

    header("Location: cart.php");
    exit;
}

$cart_items = [];
$total = 0;
$total_quantity = 0;

foreach ($_SESSION['cart'] as $id => $quantity) {

    $id = (int)$id;

    $stmt = $conn->prepare(
        "SELECT id, name, price, quantity, image
         FROM products WHERE id = ?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $product = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$product || (int)$product['quantity'] <= 0) {
        unset($_SESSION['cart'][$id]);
        continue;
    }

    $quantity = min(
        (int)$quantity,
        (int)$product['quantity']
    );

    if ($quantity <= 0) {
        unset($_SESSION['cart'][$id]);
        continue;
    }

    $_SESSION['cart'][$id] = $quantity;

    $subtotal = (float)$product['price'] * $quantity;

    $total += $subtotal;
    $total_quantity += $quantity;

    $product['cart_quantity'] = $quantity;
    $product['subtotal'] = $subtotal;

    $cart_items[] = $product;
}

include __DIR__ . '/parts/header.php';
?>

<style>
    .cart-page .cart-item {
        display: grid;
        grid-template-columns: 180px minmax(0, 1fr);
        gap: 24px;
        align-items: start;
        background: #ffffff;
        border: 1px solid #ded5c9;
        border-radius: 8px;
        padding: 24px;
        margin-bottom: 20px;
    }

    .cart-product-image {
        width: 100%;
        height: 180px;
        object-fit: contain;
        background: #242424;
        border-radius: 6px;
    }

    .cart-product-info h2 {
        margin-top: 0;
    }

    .cart-product-info h2 a {
        color: #242424;
        text-decoration: none;
    }

    .cart-quantity-form {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        margin: 15px 0;
    }

    .cart-quantity-form input {
        width: 75px;
        padding: 10px;
        border: 1px solid #B98555;
        border-radius: 4px;
        font-size: 16px;
    }

    .cart-page .button {
        display: inline-block;
        padding: 12px 18px;
        background: #85552f;
        color: #ffffff;
        border: none;
        border-radius: 5px;
        text-decoration: none;
        cursor: pointer;
    }

    .cart-page .button:hover {
        background: #242424;
    }

    .cart-page .remove-button {
        background: transparent;
        color: #A33A32;
        border: 1px solid #A33A32;
    }

    .cart-page .remove-button:hover {
        background: #A33A32;
        color: #ffffff;
    }

    .cart-page .cart-summary {
        background: #ffffff;
        border: 1px solid #ded5c9;
        border-radius: 8px;
        padding: 24px;
        margin-top: 25px;
    }

    .cart-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    @media (max-width: 600px) {
        .cart-page .cart-item {
            grid-template-columns: 1fr;
            padding: 16px;
        }

        .cart-product-image {
            height: 240px;
        }

        .cart-actions {
            flex-direction: column;
        }

        .cart-actions .button {
            text-align: center;
        }
    }
</style>

<section class="cart-page">

    <h1>Your Shopping Cart</h1>

    <?php if (empty($cart_items)): ?>

        <p>Your cart is currently empty.</p>

        <a href="products.php" class="button">
            Continue Shopping
        </a>

    <?php else: ?>

        <div class="cart-items">

            <?php foreach ($cart_items as $item): ?>

                <article class="cart-item">

                    <div>

                        <?php if (!empty($item['image'])): ?>

                            <a href="product.php?id=<?= (int)$item['id'] ?>">

                                <img
                                    class="cart-product-image"
                                    src="img/<?= rawurlencode(basename($item['image'])) ?>"
                                    alt="<?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?>"
                                >

                            </a>

                        <?php else: ?>

                            <p>Photo coming soon</p>

                        <?php endif; ?>

                    </div>

                    <div class="cart-product-info">

                        <h2>
                            <a href="product.php?id=<?= (int)$item['id'] ?>">
                                <?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?>
                            </a>
                        </h2>

                        <p>
                            Price:
                            $<?= number_format((float)$item['price'], 2) ?>
                        </p>

                        <form
                            action="cart.php"
                            method="POST"
                            class="cart-quantity-form"
                        >

                            <input
                                type="hidden"
                                name="product_id"
                                value="<?= (int)$item['id'] ?>"
                            >

                            <label for="quantity-<?= (int)$item['id'] ?>">
                                Quantity:
                            </label>

                            <input
                                type="number"
                                id="quantity-<?= (int)$item['id'] ?>"
                                name="quantity"
                                min="1"
                                max="<?= (int)$item['quantity'] ?>"
                                value="<?= (int)$item['cart_quantity'] ?>"
                                required
                            >

                            <button
                                type="submit"
                                name="update_quantity"
                                value="1"
                                class="button"
                            >
                                Update
                            </button>

                        </form>

                        <p>
                            <strong>
                                Subtotal:
                                $<?= number_format($item['subtotal'], 2) ?>
                            </strong>
                        </p>

                        <form action="cart.php" method="POST">

                            <input
                                type="hidden"
                                name="remove_id"
                                value="<?= (int)$item['id'] ?>"
                            >

                            <button
                                type="submit"
                                class="button remove-button"
                            >
                                Remove Item
                            </button>

                        </form>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

        <div class="cart-summary">

            <h2>Order Summary</h2>

            <p>
                Total Items: <?= $total_quantity ?>
            </p>

            <h3>
                Total: $<?= number_format($total, 2) ?>
            </h3>

            <p>
                Shipping and taxes are not included.
            </p>

            <div class="cart-actions">

                <a href="products.php" class="button">
                    Continue Shopping
                </a>

                <a href="checkout.php" class="button">
                    Proceed to Checkout
                </a>

            </div>

        </div>

    <?php endif; ?>

</section>

<?php
include __DIR__ . '/parts/footer.php';
$conn->close();
?>