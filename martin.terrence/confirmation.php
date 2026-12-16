<?php
// GEMWHIZ - Demo Order Confirmation

session_start();

require_once dirname(__DIR__, 3) . '/private_config/database.php';

// Only process a submitted checkout form.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: checkout.php");
    exit;
}

// Get customer information.
$fullname = trim($_POST['fullname'] ?? '');
$email = trim($_POST['email'] ?? '');
$address = trim($_POST['address'] ?? '');
$city = trim($_POST['city'] ?? '');
$state = trim($_POST['state'] ?? '');
$zipcode = trim($_POST['zipcode'] ?? '');

// Validate customer information.
if (
    $fullname === '' ||
    $email === '' ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    $address === '' ||
    $city === '' ||
    $state === '' ||
    $zipcode === ''
) {
    header("Location: checkout.php");
    exit;
}

// Make sure the shopping cart exists.
if (empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit;
}

// Retrieve order products.
$order_items = [];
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

    $order_items[] = $product;
}

if (empty($order_items)) {
    header("Location: cart.php");
    exit;
}

// Save the demonstration order.
$_SESSION['demo_order'] = [
    'fullname' => $fullname,
    'items' => $order_items,
    'total' => $total
];

// Clear the shopping cart.
$_SESSION['cart'] = [];

include __DIR__ . '/parts/header.php';
?>

<style>

.gw-confirmation {
    max-width: 900px;
    margin: 30px auto;
}

.gw-confirmation-card {
    background: #fff;
    border: 1px solid #d8d2c8;
    border-radius: 8px;
    padding: 30px;
    margin-bottom: 24px;
}

.gw-confirmation-heading {
    text-align: center;
}

.gw-confirmation-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 70px;
    height: 70px;
    margin: 0 auto 20px;
    border: 2px solid #4F6B52;
    border-radius: 50%;
    color: #4F6B52;
    font-size: 36px;
}

.gw-confirmation-heading h2 {
    margin-bottom: 15px;
    font-size: 32px;
}

.gw-confirmation-name {
    color: #85552f;
    font-size: 20px;
    font-weight: bold;
}

.gw-confirmation-collection {
    color: #666;
    margin-bottom: 24px;
}

.gw-confirmation-item {
    display: flex;
    align-items: center;
    gap: 20px;
    padding: 20px 0;
    border-bottom: 1px solid #ded8cf;
}

.gw-confirmation-image {
    width: 110px;
    height: 110px;
    flex-shrink: 0;
    background: #242424;
    border-radius: 6px;
    overflow: hidden;
}

.gw-confirmation-image img {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: contain;
}

.gw-confirmation-info {
    flex: 1;
    min-width: 0;
}

.gw-confirmation-info h4 {
    margin: 0 0 10px;
    font-size: 18px;
}

.gw-confirmation-info p {
    margin: 6px 0;
}

.gw-confirmation-total {
    display: flex;
    justify-content: space-between;
    gap: 15px;
    padding: 24px 0;
    color: #85552f;
    font-size: 24px;
    font-weight: bold;
}

.gw-confirmation-notice {
    background: #F1ECE4;
    border-left: 3px solid #B98555;
    padding: 16px;
    line-height: 1.6;
    font-size: 14px;
}

.gw-confirmation-actions {
    display: flex;
    gap: 15px;
    margin-top: 24px;
}

.gw-confirmation-actions a {
    flex: 1;
    display: block;
    padding: 14px 20px;
    border: 1px solid #85552f;
    border-radius: 5px;
    text-align: center;
    text-decoration: none;
    font-weight: bold;
}

.gw-confirmation-actions .gw-primary {
    background: #85552f;
    color: #fff;
}

.gw-confirmation-actions .gw-secondary {
    background: transparent;
    color: #85552f;
}

.gw-confirmation-actions .gw-primary:hover {
    background: #634025;
}

.gw-confirmation-actions .gw-secondary:hover {
    background: #F1ECE4;
}

@media (max-width: 600px) {

    .gw-confirmation {
        margin: 15px auto;
    }

    .gw-confirmation-card {
        padding: 20px;
    }

    .gw-confirmation-heading h2 {
        font-size: 26px;
    }

    .gw-confirmation-item {
        gap: 12px;
    }

    .gw-confirmation-image {
        width: 80px;
        height: 80px;
    }

    .gw-confirmation-total {
        font-size: 20px;
    }

    .gw-confirmation-actions {
        flex-direction: column;
    }
}

</style>

<section class="gw-confirmation">

    <div class="gw-confirmation-card gw-confirmation-heading">

        <div class="gw-confirmation-icon" aria-hidden="true">
            &#10003;
        </div>

        <h2>Order Confirmation</h2>

        <p class="gw-confirmation-name">
            Thank you,
            <?= htmlspecialchars($fullname, ENT_QUOTES, 'UTF-8') ?>!
        </p>

        <p>
            You have successfully completed your
            GEMWHIZ demonstration checkout.
        </p>

        <p>Thank you for exploring our handcrafted collection.</p>

    </div>

    <div class="gw-confirmation-card">

        <h3>Demo Order Summary</h3>

        <p class="gw-confirmation-collection">
            Fall Alchemy Collection
        </p>

        <?php foreach ($order_items as $item): ?>

            <article class="gw-confirmation-item">

                <?php if (!empty($item['image'])): ?>

                    <div class="gw-confirmation-image">

                        <img
                            src="img/<?= htmlspecialchars(
                                rawurlencode(basename($item['image'])),
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>"
                            alt="<?= htmlspecialchars(
                                $item['name'],
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>"
                        >

                    </div>

                <?php endif; ?>

                <div class="gw-confirmation-info">

                    <h4>
                        <?= htmlspecialchars(
                            $item['name'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </h4>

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
                            $<?= number_format(
                                (float)$item['subtotal'],
                                2
                            ) ?>
                        </strong>
                    </p>

                </div>

            </article>

        <?php endforeach; ?>

        <div class="gw-confirmation-total">

            <span>Demo Total</span>

            <span>
                $<?= number_format($total, 2) ?>
            </span>

        </div>

        <p>Shipping and taxes are not included.</p>

        <div class="gw-confirmation-notice">

            This is a demonstration checkout.
            No actual order has been placed,
            and no payment has been processed.

        </div>

        <div class="gw-confirmation-actions">

            <a href="products.php" class="gw-primary">
                Continue Shopping
            </a>

            <a href="index.php" class="gw-secondary">
                Return Home
            </a>

        </div>

    </div>

</section>

<?php
include __DIR__ . '/parts/footer.php';
$conn->close();
?>