
<?php
require_once __DIR__ . '/parts/session.php';
require_once __DIR__ . '/parts/products-data.php';

// Calculate order items
$cartItems = [];
$cartSubtotal = 0;

foreach ($_SESSION['cart'] ?? [] as $cartKey => $item) {

    if (!is_array($item)) {
        continue;
    }

    $id = (int) ($item['id'] ?? 0);
    $quantity = (int) ($item['quantity'] ?? 0);

    if (!isset($products[$id]) || $quantity <= 0) {
        continue;
    }

    $product = $products[$id];
    $subtotal = $product['price'] * $quantity;

    $cartItems[] = [
        'product' => $product,
        'size' => $item['size'] ?? '12 oz',
        'grind' => $item['grind'] ?? 'Whole Bean',
        'quantity' => $quantity,
        'subtotal' => $subtotal
    ];

    $cartSubtotal += $subtotal;
}

// Demo tax calculation
$taxRate = 0.0825;
$cartTax = round($cartSubtotal * $taxRate, 2);
$cartTotal = $cartSubtotal + $cartTax;

include __DIR__ . '/parts/header.php';
?>

<style>

    .checkout-layout {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 32px;
        max-width: 1100px;
        margin: 30px auto;
        align-items: start;
    }

    .checkout-card {
        background: #ffffff;
        border: 1px solid #e5ded7;
        border-radius: 12px;
        padding: 28px;
        min-width: 0;
    }

    .checkout-card h2 {
        margin-top: 0;
        margin-bottom: 24px;
        color: #4b3024;
    }

    .checkout-form {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .checkout-form label {
        font-weight: 600;
        font-size: 14px;
    }

    .checkout-form input {
        width: 100%;
        box-sizing: border-box;
        padding: 12px 14px;
        border: 1px solid #d6cec6;
        border-radius: 6px;
        font: inherit;
    }

    .checkout-form input:focus {
        outline: 2px solid #8b6b52;
        outline-offset: 2px;
    }

    .checkout-form button {
        width: 100%;
        margin-top: 12px;
        padding: 14px;
        background: #4b3024;
        color: #ffffff;
        border: none;
        border-radius: 6px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
    }

    .checkout-form button:hover {
        background: #654536;
    }

    .checkout-back {
        text-align: center;
        margin-top: 10px;
    }

    .checkout-summary {
        background: #faf7f3;
    }

    .checkout-item {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 16px 0;
        border-bottom: 1px solid #e5ded7;
    }

    .checkout-item img {
        width: 80px;
        height: 80px;
        object-fit: contain;
        border-radius: 6px;
    }

    .checkout-item-details {
        flex: 1;
        min-width: 0;
    }

    .checkout-item-details h3 {
        font-size: 16px;
        margin: 0 0 6px;
    }

    .checkout-item-details p {
        font-size: 13px;
        color: #666;
        margin: 4px 0;
    }

    .checkout-item-price {
        font-weight: 600;
        white-space: nowrap;
    }

    .checkout-totals {
        margin-top: 24px;
    }

    .checkout-total-row {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        margin: 14px 0;
    }

    .checkout-grand-total {
        border-top: 1px solid #d6cec6;
        padding-top: 18px;
        font-size: 22px;
        font-weight: 700;
        color: #4b3024;
    }

    @media (max-width: 768px) {

        .checkout-layout {
            grid-template-columns: 1fr;
            gap: 20px;
        }

        .checkout-card {
            padding: 20px;
        }

        .checkout-summary {
            order: -1;
        }

        .checkout-item img {
            width: 60px;
            height: 60px;
        }

    }

</style>

<main>

    <section class="section">

        <div class="container">

            <div class="section-heading">

                <p class="eyebrow">Almost finished</p>

                <h1>Checkout</h1>

                <p>
                    You're one step away from your next great cup.
                </p>

            </div>

            <?php if (!empty($cartItems)): ?>

                <div class="checkout-layout">

                    <div class="checkout-card">

                        <h2>Contact Information</h2>

                        <form
                            class="checkout-form"
                            action="confirmation.php"
                            method="post"
                        >

                            <label for="customer-name">
                                Full Name
                            </label>

                            <input
                                type="text"
                                id="customer-name"
                                name="name"
                                placeholder="Your full name"
                                autocomplete="name"
                                required
                            >

                            <label for="customer-email">
                                Email Address
                            </label>

                            <input
                                type="email"
                                id="customer-email"
                                name="email"
                                placeholder="Your email"
                                autocomplete="email"
                                required
                            >

                            <button type="submit">
                                Place Order
                            </button>

                            <a
                                href="cart.php"
                                class="checkout-back text-link"
                            >
                                Back to Cart
                            </a>

                        </form>

                    </div>

                    <div class="checkout-card checkout-summary">

                        <h2>Order Summary</h2>

                        <?php foreach ($cartItems as $item): ?>

                            <div class="checkout-item">

                                <img
                                    src="images/products/<?= htmlspecialchars(basename($item['product']['image'])) ?>"
                                    alt="<?= htmlspecialchars($item['product']['name']) ?>"
                                >

                                <div class="checkout-item-details">

                                    <h3>
                                        <?= htmlspecialchars($item['product']['name']) ?>
                                    </h3>

                                    <p>
                                        <?= htmlspecialchars($item['size']) ?>
                                        |
                                        <?= htmlspecialchars($item['grind']) ?>
                                    </p>

                                    <p>
                                        Quantity:
                                        <?= (int) $item['quantity'] ?>
                                    </p>

                                </div>

                                <span class="checkout-item-price">

                                    $<?= number_format($item['subtotal'], 2) ?>

                                </span>

                            </div>

                        <?php endforeach; ?>

                        <div class="checkout-totals">

                            <div class="checkout-total-row">

                                <span>Subtotal</span>

                                <span>
                                    $<?= number_format($cartSubtotal, 2) ?>
                                </span>

                            </div>

                            <div class="checkout-total-row">

                                <span>Estimated Tax (8.25%)</span>

                                <span>
                                    $<?= number_format($cartTax, 2) ?>
                                </span>

                            </div>

                            <div class="checkout-total-row checkout-grand-total">

                                <span>Order Total</span>

                                <span>
                                    $<?= number_format($cartTotal, 2) ?>
                                </span>

                            </div>

                        </div>

                    </div>

                </div>

            <?php else: ?>

                <div class="section-heading">

                    <h2>Your cart is empty</h2>

                    <p>Add some coffee before checking out.</p>

                    <a
                        href="products.php"
                        class="button button-primary"
                    >
                        Back to Shop
                    </a>

                </div>

            <?php endif; ?>

        </div>

    </section>

</main>

<?php include __DIR__ . '/parts/footer.php'; ?>
