
<?php
// GEMWHIZ - Demo Checkout

session_start();

require_once dirname(__DIR__, 3) . '/private_config/database.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$cart_items = [];
$total = 0;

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
        continue;
    }

    $quantity = min(
        (int)$quantity,
        (int)$product['quantity']
    );

    if ($quantity <= 0) {
        continue;
    }

    $subtotal = (float)$product['price'] * $quantity;
    $total += $subtotal;

    $product['cart_quantity'] = $quantity;
    $product['subtotal'] = $subtotal;

    $cart_items[] = $product;
}

include __DIR__ . '/parts/header.php';
?>

<style>
    .checkout {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px 0 40px;
    }

    .checkout-layout {
        display: grid;
        grid-template-columns: minmax(0, 1.2fr) minmax(0, 1fr);
        gap: 28px;
        align-items: start;
        margin-top: 25px;
    }

    .checkout-panel {
        background: #fff;
        border: 1px solid #d8d2c8;
        border-radius: 8px;
        padding: 25px;
        min-width: 0;
    }

    .checkout fieldset {
        border: none;
        padding: 0;
        margin: 0 0 25px;
        min-width: 0;
    }

    .checkout legend {
        font-family: Georgia, serif;
        font-size: 22px;
        font-weight: bold;
        margin-bottom: 20px;
    }

    .checkout-field {
        margin-bottom: 18px;
    }

    .checkout-field label {
        display: block;
        font-weight: bold;
        margin-bottom: 8px;
    }

    .checkout-field input {
        display: block;
        width: 100%;
        box-sizing: border-box;
        padding: 12px;
        border: 1px solid #b9b2a8;
        border-radius: 5px;
        background: #faf9f6;
        font-size: 16px;
    }

    .checkout-field input:focus {
        outline: 2px solid #B98555;
        outline-offset: 2px;
    }

    .checkout-address-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
    }

    .checkout-summary h3 {
        margin-top: 0;
        font-size: 24px;
    }

    .checkout-reminder {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .checkout-item {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 18px 0;
        border-bottom: 1px solid #e5dfd5;
    }

    .checkout-item img {
        width: 85px;
        height: 85px;
        object-fit: contain;
        background: #242424;
        border-radius: 5px;
        flex-shrink: 0;
    }

    .checkout-item-info {
        flex: 1;
        min-width: 0;
        overflow-wrap: anywhere;
    }

    .checkout-item-info p {
        margin: 6px 0;
        font-size: 14px;
    }

    .checkout-total-row {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        padding: 12px 0;
    }

    .checkout-grand-total {
        border-top: 1px solid #d8d2c8;
        margin-top: 10px;
        padding-top: 18px;
        font-size: 22px;
        font-weight: bold;
        color: #85552f;
    }

    .checkout-notice {
        background: #f1ece4;
        border-left: 3px solid #B98555;
        padding: 15px;
        margin: 20px 0;
        font-size: 14px;
        line-height: 1.6;
    }

    .checkout .button {
        display: inline-block;
        background: #85552f;
        color: #fff;
        border: none;
        border-radius: 5px;
        padding: 14px 20px;
        font-size: 16px;
        font-weight: bold;
        text-align: center;
        text-decoration: none;
        cursor: pointer;
    }

    .checkout .button:hover {
        background: #694022;
    }

    .checkout-submit {
        width: 100%;
    }

    .checkout-back {
        margin-top: 20px;
    }

    @media (max-width: 900px) {
        .checkout-layout {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 600px) {
        .checkout-panel {
            padding: 18px;
        }

        .checkout-address-row {
            grid-template-columns: 1fr;
            gap: 0;
        }

        .checkout-item img {
            width: 65px;
            height: 65px;
        }
    }
</style>

<section class="checkout">

    <h2>Checkout</h2>

    <?php if (empty($cart_items)): ?>

        <div class="checkout-panel">

            <p>Your shopping cart is empty.</p>

            <a href="products.php" class="button">
                Continue Shopping
            </a>

        </div>

    <?php else: ?>

        <p>
            Complete your information below to continue
            your GEMWHIZ shopping experience.
        </p>

        <form action="confirmation.php" method="POST"
              autocomplete="off">

            <div class="checkout-layout">

                <div class="checkout-panel">

                    <fieldset>

                        <legend>Customer Information</legend>

                        <div class="checkout-field">
                            <label for="fullname">Full Name</label>
                            <input
                                type="text"
                                id="fullname"
                                name="fullname"
                                placeholder="Jane Doe"
                                required
                            >
                        </div>

                        <div class="checkout-field">
                            <label for="email">Email Address</label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                placeholder="jane@example.com"
                                required
                            >
                        </div>

                    </fieldset>

                    <fieldset>

                        <legend>Shipping Information</legend>

                        <div class="checkout-field">
                            <label for="address">Street Address</label>
                            <input
                                type="text"
                                id="address"
                                name="address"
                                placeholder="123 Example Street"
                                required
                            >
                        </div>

                        <div class="checkout-field">
                            <label for="city">City</label>
                            <input
                                type="text"
                                id="city"
                                name="city"
                                required
                            >
                        </div>

                        <div class="checkout-address-row">

                            <div class="checkout-field">
                                <label for="state">State</label>
                                <input
                                    type="text"
                                    id="state"
                                    name="state"
                                    required
                                >
                            </div>

                            <div class="checkout-field">
                                <label for="zipcode">ZIP Code</label>
                                <input
                                    type="text"
                                    id="zipcode"
                                    name="zipcode"
                                    required
                                >
                            </div>

                        </div>

                    </fieldset>

                </div>

                <div class="checkout-panel checkout-summary">

                    <h3>Order Summary</h3>

                    <ul class="checkout-reminder">

                        <?php foreach ($cart_items as $item): ?>

                            <li class="checkout-item">

                                <?php if (!empty($item['image'])): ?>

                                    <img
                                        src="img/<?= htmlspecialchars(rawurlencode(basename($item['image'])), ENT_QUOTES, 'UTF-8') ?>"
                                        alt="<?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?>"
                                    >

                                <?php endif; ?>

                                <div class="checkout-item-info">

                                    <strong>
                                        <?= htmlspecialchars($item['name']) ?>
                                    </strong>

                                    <p>
                                        Unit Price:
                                        $<?= number_format((float)$item['price'], 2) ?>
                                    </p>

                                    <p>
                                        Quantity:
                                        <?= (int)$item['cart_quantity'] ?>
                                    </p>

                                    <p>
                                        <strong>
                                            Subtotal:
                                            $<?= number_format($item['subtotal'], 2) ?>
                                        </strong>
                                    </p>

                                </div>

                            </li>

                        <?php endforeach; ?>

                    </ul>

                    <div class="checkout-total-row">
                        <span>Subtotal</span>
                        <span>$<?= number_format($total, 2) ?></span>
                    </div>

                    <div class="checkout-total-row">
                        <span>Shipping</span>
                        <span>Not calculated</span>
                    </div>

                    <div class="checkout-total-row">
                        <span>Taxes</span>
                        <span>Not calculated</span>
                    </div>

                    <div class="checkout-total-row checkout-grand-total">
                        <span>Demo Total</span>
                        <span>$<?= number_format($total, 2) ?></span>
                    </div>

                    <div class="checkout-notice">
                        This is a demonstration checkout.
                        No payment or real order will be processed.
                        Please use fictional information only.
                    </div>

                    <button
                        type="submit"
                        class="button checkout-submit"
                    >
                        View Demo Confirmation
                    </button>

                </div>

            </div>

        </form>

        <p class="checkout-back">
            <a href="cart.php">Back to Cart</a>
        </p>

    <?php endif; ?>

</section>

<?php
include __DIR__ . '/parts/footer.php';
$conn->close();
?>
