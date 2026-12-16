<?php
// Checkout Page - Module 11

// Get cart functions and database connection
require __DIR__ . '/parts/cart_functions.php';
require __DIR__ . '/config.php';

// Get cart items
$items = cartItemsFromDatabase($conn);

// Calculate cart totals
$totals = cartTotals($items);

// Redirect if cart is empty
if (!$items) {
    header('Location: cart.php');
    exit;
}

// Include header
include __DIR__ . '/parts/header.php';
?>

<main>

    <!-- Checkout Header -->
    <section class="hero">

        <p>LUNE JEWELRY</p>

        <h2>Checkout</h2>

        <p>Class demonstration only — no real payment.</p>

    </section>

    <!-- Checkout Form -->
    <section class="about">

        <h2>Shipping Information</h2>

        <form action="checkout_actions.php" method="post">

            <p>
                <label for="customer_name">Name</label><br>
                <input
                    type="text"
                    name="customer_name"
                    id="customer_name"
                    required
                >
            </p>

            <p>
                <label for="address">Address</label><br>
                <input
                    type="text"
                    name="address"
                    id="address"
                    required
                >
            </p>

            <p>
                <label for="city">City</label><br>
                <input
                    type="text"
                    name="city"
                    id="city"
                    required
                >
            </p>

            <p>
                <label for="zip">ZIP Code</label><br>
                <input
                    type="text"
                    name="zip"
                    id="zip"
                    required
                >
            </p>


            <!-- Order Summary -->
            <h2>Order Summary</h2>

            <?php foreach ($items as $item): ?>
                <div style="display:flex; align-items:center; gap:16px; padding:16px 0; border-bottom:1px solid #ddd;">
                    <img
                        src="images/products/<?= rawurlencode(basename($item['thumbnail'] ?? '')) ?>"
                        alt="<?= htmlspecialchars($item['name']) ?>"
                        style="width:80px; height:80px; object-fit:cover;"
                    >
                    <div>
                        <strong><?= htmlspecialchars($item['name']) ?></strong>
                        <p>Quantity: <?= $item['amount'] ?></p>
                        <p>$<?= number_format($item['price'], 2) ?> each</p>
                        <p>Item Total: $<?= number_format($item['total'], 2) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>

            <p>Subtotal: $<?= number_format($totals['subtotal'], 2) ?></p>
            <p>Taxes: $<?= number_format($totals['tax'], 2) ?></p>

            <!-- Order Total -->
            <p>
                <strong>
                    Total:
                    $<?= number_format($totals['total'], 2) ?>
                </strong>
            </p>

            <!-- Complete Checkout -->
            <p>
                <input
                    type="submit"
                    class="button"
                    value="Complete Fake Checkout"
                >
            </p>

        </form>

    </section>

</main>

<?php include __DIR__ . '/parts/footer.php'; ?>

</body>
</html>

<?php $conn->close(); ?>