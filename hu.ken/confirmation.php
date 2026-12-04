
<?php
require_once __DIR__ . '/parts/session.php';
require_once __DIR__ . '/parts/products-data.php';

// Only accept checkout form submissions
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: checkout.php');
    exit;
}

// Get customer information
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');

// Validate customer information
if (
    $name === '' ||
    !filter_var($email, FILTER_VALIDATE_EMAIL)
) {
    header('Location: checkout.php');
    exit;
}

// Calculate order details
$orderItems = [];
$orderSubtotal = 0;
$purchasedIds = [];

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

    $orderItems[] = [
        'product' => $product,
        'size' => $item['size'] ?? '12 oz',
        'grind' => $item['grind'] ?? 'Whole Bean',
        'quantity' => $quantity,
        'subtotal' => $subtotal
    ];

    $purchasedIds[] = $id;
    $orderSubtotal += $subtotal;
}

// Prevent empty orders
if (empty($orderItems)) {
    header('Location: cart.php');
    exit;
}

// Demo tax calculation
$taxRate = 0.0825;
$orderTax = round($orderSubtotal * $taxRate, 2);
$orderTotal = $orderSubtotal + $orderTax;

// Select recommended products
$recommendedIds = [];

foreach ($products as $id => $product) {

    if (
        !in_array((int) $id, $purchasedIds, true) &&
        (int) ($product['stock'] ?? 0) > 0
    ) {
        $recommendedIds[] = $id;
    }
}

shuffle($recommendedIds);

$recommendedIds = array_slice($recommendedIds, 0, 3);

// Clear shopping cart after demo checkout
$_SESSION['cart'] = [];
unset($_SESSION['last_added']);

function escapeConfirmation($value) {
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}

include __DIR__ . '/parts/header.php';
?>

<style>

    .confirmation-heading {
        text-align: center;
        max-width: 700px;
        margin: 0 auto 32px;
    }

    .confirmation-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 72px;
        height: 72px;
        margin: 0 auto 20px;
        border-radius: 50%;
        background: #e7f2e9;
        color: #357a45;
        font-size: 36px;
    }

    .confirmation-note {
        color: #666;
        font-size: 14px;
    }

    .confirmation-card {
        max-width: 760px;
        margin: 30px auto;
        padding: 28px;
        background: #fff;
        border: 1px solid #e5ded7;
        border-radius: 12px;
    }

    .confirmation-item {
        display: flex;
        align-items: center;
        gap: 18px;
        padding: 20px 0;
        border-bottom: 1px solid #e5ded7;
    }

    .confirmation-item img {
        width: 90px;
        height: 90px;
        object-fit: contain;
        border-radius: 6px;
    }

    .confirmation-details {
        flex: 1;
        min-width: 0;
    }

    .confirmation-details h3 {
        margin: 0 0 8px;
        font-size: 18px;
    }

    .confirmation-details p {
        margin: 4px 0;
        color: #666;
        font-size: 14px;
    }

    .confirmation-price {
        font-weight: 600;
        white-space: nowrap;
    }

    .confirmation-totals {
        margin-top: 24px;
    }

    .confirmation-total-row {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        margin: 14px 0;
    }

    .confirmation-grand-total {
        border-top: 1px solid #d6cec6;
        padding-top: 18px;
        font-size: 22px;
        font-weight: 700;
        color: #4b3024;
    }

    .confirmation-actions {
        text-align: center;
        margin-top: 24px;
    }

    .confirmation-button {
        display: inline-block;
        padding: 14px 24px;
        background: #4b3024;
        color: #fff;
        border-radius: 6px;
        text-decoration: none;
        font-weight: 600;
    }

    .confirmation-button:hover {
        background: #654536;
    }

    .recommended-section {
        margin-top: 64px;
    }

    .recommended-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 24px;
        max-width: 1100px;
        margin: 30px auto;
    }

    .recommended-card {
        display: flex;
        flex-direction: column;
        padding: 20px;
        background: #fff;
        border: 1px solid #e5ded7;
        border-radius: 12px;
        text-align: center;
    }

    .recommended-card img {
        width: 100%;
        height: 220px;
        object-fit: contain;
        border-radius: 8px;
    }

    .recommended-card h3 {
        margin: 16px 0 8px;
        font-size: 20px;
    }

    .recommended-card p {
        color: #4b3024;
        font-weight: 600;
        margin-bottom: 20px;
    }

    .recommended-card .confirmation-button {
        margin-top: auto;
    }

    @media (max-width: 768px) {

        .confirmation-card {
            padding: 20px;
        }

        .confirmation-item {
            gap: 12px;
        }

        .confirmation-item img {
            width: 60px;
            height: 60px;
        }

        .recommended-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        .recommended-card img {
            height: 160px;
        }

    }

    @media (max-width: 480px) {

        .recommended-grid {
            grid-template-columns: 1fr;
        }

        .recommended-card img {
            height: 200px;
        }

    }

</style>

<main>

    <section class="section">

        <div class="container">

            <div class="confirmation-heading">

                <div class="confirmation-icon">
                    &#10003;
                </div>

                <p class="eyebrow">
                    Morning Brew Coffee
                </p>

                <h1>Thank You for Your Order!</h1>

                <p>
                    Thank you,
                    <?= escapeConfirmation($name) ?>!
                </p>

                <p>
                    Your order has been placed successfully.
                </p>

                <p class="confirmation-note">
                    This is a demo order confirmation.
                    No payment has been processed.
                </p>

            </div>

            <div class="confirmation-card">

                <h2>Order Summary</h2>

                <?php foreach ($orderItems as $item): ?>

                    <div class="confirmation-item">

                        <img
                            src="images/products/<?= escapeConfirmation(basename($item['product']['image'])) ?>"
                            alt="<?= escapeConfirmation($item['product']['name']) ?>"
                        >

                        <div class="confirmation-details">

                            <h3>
                                <?= escapeConfirmation($item['product']['name']) ?>
                            </h3>

                            <p>
                                <?= escapeConfirmation($item['size']) ?>
                                |
                                <?= escapeConfirmation($item['grind']) ?>
                            </p>

                            <p>
                                Quantity:
                                <?= (int) $item['quantity'] ?>
                            </p>

                        </div>

                        <span class="confirmation-price">

                            $<?= number_format($item['subtotal'], 2) ?>

                        </span>

                    </div>

                <?php endforeach; ?>

                <div class="confirmation-totals">

                    <div class="confirmation-total-row">

                        <span>Subtotal</span>

                        <span>
                            $<?= number_format($orderSubtotal, 2) ?>
                        </span>

                    </div>

                    <div class="confirmation-total-row">

                        <span>Estimated Tax (8.25%)</span>

                        <span>
                            $<?= number_format($orderTax, 2) ?>
                        </span>

                    </div>

                    <div class="confirmation-total-row confirmation-grand-total">

                        <span>Order Total</span>

                        <span>
                            $<?= number_format($orderTotal, 2) ?>
                        </span>

                    </div>

                </div>

                <div class="confirmation-actions">

                    <p>Your shopping cart has been cleared.</p>

                    <a
                        href="products.php"
                        class="confirmation-button"
                    >
                        Continue Shopping
                    </a>

                </div>

            </div>

            <?php if (!empty($recommendedIds)): ?>

                <div class="recommended-section">

                    <div class="section-heading">

                        <p class="eyebrow">
                            Discover More
                        </p>

                        <h2>You May Also Like</h2>

                        <p>
                            Explore more of our favorite coffee blends.
                        </p>

                    </div>

                    <div class="recommended-grid">

                        <?php foreach ($recommendedIds as $recommendedId): ?>

                            <?php $recommended = $products[$recommendedId]; ?>

                            <article class="recommended-card">

                                <img
                                    src="images/products/<?= escapeConfirmation(basename($recommended['image'])) ?>"
                                    alt="<?= escapeConfirmation($recommended['name']) ?>"
                                    loading="lazy"
                                >

                                <h3>
                                    <?= escapeConfirmation($recommended['name']) ?>
                                </h3>

                                <p>
                                    $<?= number_format($recommended['price'], 2) ?>
                                </p>

                                <a
                                    href="product.php?id=<?= (int) $recommendedId ?>"
                                    class="confirmation-button"
                                >
                                    View Product
                                </a>

                            </article>

                        <?php endforeach; ?>

                    </div>

                </div>

            <?php endif; ?>

        </div>

    </section>

</main>

<?php include __DIR__ . '/parts/footer.php'; ?>
