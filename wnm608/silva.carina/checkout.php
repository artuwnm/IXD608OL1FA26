
<?php


include_once "lib/php/functions.php";
$cart_items = getCartItems();
$cart_total = array_reduce($cart_items, function($r,$o) { return $r + $o->total; }, 0);
$shipping = 10.50;
$tax = $cart_total * 0.081;
$order_total = $cart_total + $shipping + $tax;

?><!DOCTYPE html>
<html lang="en">

<head>
    <title>Checkout | Clay &amp; Coil</title>
    <?php include "sections/meta.php"; ?>
</head>

<body>
    <?php include "sections/navbar.php"; ?>
    <div class="container">
        <h2>Checkout</h2>

        <?php if ($cart_items) { ?>
            <form class="form" method="post" action="confirmation.php">

                <div class="grid gap">
                    <div class="col-xs-12 col-lg-7">
                        <div class="card">
                            <div class="card-section">
                                <h3>Contact information</h3>
                            </div>

                            <div class="card-section">
                                <div class="form-control">
                                    <label for="contact-email" class="form-label">Email address</label>
                                    <input id="contact-email" name="email" type="email" placeholder="Email address" class="form-input"
                                        autocomplete="email" required>
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-section">
                                <h3>Shipping address</h3>
                            </div>

                            <div class="card-section">
                                <div class="grid gap">
                                    <div class="col-xs-12 col-md-6">
                                        <div class="form-control">
                                            <label for="first-name" class="form-label"> First name </label>
                                            <input id="first-name" name="first-name" type="text" placeholder="First name" class="form-input" autocomplete="given-name" required >
                                        </div>
                                    </div>

                                    <div class="col-xs-12 col-md-6">
                                        <div class="form-control">
                                            <label for="last-name" class="form-label"> Last name </label>
                                            <input id="last-name" name="last-name" type="text" placeholder="Last name" class="form-input" autocomplete="family-name" required >
                                        </div>
                                    </div>
                                    <div class="col-xs-12">
                                        <div class="form-control">
                                            <label for="address-street" class="form-label"> Street address </label>
                                            <input  id="address-street" name="address-street" type="text" placeholder="Street address" class="form-input" autocomplete="shipping address-line1" required>
                                        </div>
                                    </div>
                                    <div class="col-xs-12">
                                        <div class="form-control">
                                            <label for="address-apartment" class="form-label"> Apartment, suite, etc. (optional) </label>
                                            <input  id="address-apartment" name="address-apartment" type="text" placeholder="Apartment or suite" class="form-input" autocomplete="shipping address-line2" >
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-md-6">
                                        <div class="form-control">
                                            <label for="address-city" class="form-label"> City</label>

                                            <input id="address-city" name="address-city" type="text" placeholder="City" class="form-input" autocomplete="shipping address-level2" required >
                                        </div>
                                    </div>

                                    <div class="col-xs-12 col-md-6">
                                        <div class="form-control">
                                            <label for="address-state" class="form-label"> State </label>
                                            <input id="address-state"  name="address-state" type="text" placeholder="State" class="form-input" autocomplete="shipping address-level1" required >
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-md-6">
                                        <div class="form-control">
                                            <label for="address-zip" class="form-label"> ZIP code</label>
                                            <input id="address-zip" name="address-zip" type="text" placeholder="ZIP code" class="form-input" autocomplete="shipping postal-code" required >
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-md-6">
                                        <div class="form-control">
                                            <label for="address-country" class="form-label"> Country </label>
                                            <input id="address-country" name="address-country" type="text" placeholder="Country" class="form-input" autocomplete="shipping country-name" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-section">
                                <h3>Payment</h3>
                                <small>Demonstration only. No payment will be processed.</small>
                            </div>
                            <div class="card-section">
                                <div class="grid gap">
                                    <div class="col-xs-12">
                                        <div class="form-control">
                                            <label for="payment-name" class="form-label"> Name on card </label>
                                            <input id="payment-name" type="text" value="Demo Customer" class="form-input" disabled>
                                        </div>
                                    </div>

                                    <div class="col-xs-12">
                                        <div class="form-control">
                                            <label for="payment-number" class="form-label"> Card number </label>
                                            <input id="payment-number" type="text" value="•••• •••• •••• 4242" class="form-input" disabled>
                                        </div>
                                    </div>

                                    <div class="col-xs-6">
                                        <div class="form-control">
                                            <label for="payment-expiration" class="form-label"> Expiration</label>
                                            <input id="payment-expiration" type="text" placeholder="MM / YY" class="form-input" disabled>
                                        </div>
                                    </div>

                                    <div class="col-xs-6">
                                        <div class="form-control">
                                            <label for="payment-cvv" class="form-label"> CVV </label>
                                            <input id="payment-cvv" type="text" placeholder="CVV" class="form-input" disabled>
                                        </div>
                                    </div>
                                    <div class="col-xs-12">
                                        <div class="form-control">
                                            <label for="payment-zip" class="form-label">Billing ZIP code</label>
                                            <input id="payment-zip" type="text" placeholder="ZIP code" class="form-input" disabled>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xs-12 col-lg-5">
                        <div class="card">
                            <div class="card-section">
                                <h2>Order summary</h2>
                                <small> Your ritual essentials.</small>
                            </div>

                            <?php foreach ($cart_items as $item) { ?>
                                <div class="card-section">
                                    <div class="grid gap flex-align-center">
                                        <div class="col-xs-4 col-md-3">
                                            <figure class="figure ratio-4-5">
                                                <img src="img/<?= htmlspecialchars($item->thumb_image_url) ?>" alt="<?= htmlspecialchars($item->title) ?>">
                                            </figure>
                                        </div>
                                        <div class="col-xs-8 col-md-9">
                                            <strong><?= htmlspecialchars($item->title) ?></strong>
                                            <div>
                                                <small><?= htmlspecialchars($item->size) ?> &middot; Qty: <?= (int)$item->amount ?></small>
                                            </div>
                                            <div>
                                                <strong>$<?= number_format($item->total, 2) ?></strong>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>

                            <div class="card-section display-flex">
                                <div class="flex-stretch"> <strong>Sub Total</strong></div>
                                <div class="flex-none">$<?= number_format($cart_total, 2) ?></div>
                            </div>

                            <div class="card-section display-flex">
                                <div class="flex-stretch"><strong>Shipping</strong></div>
                                <div class="flex-none">$<?= number_format($shipping, 2) ?></div>
                            </div>

                            <div class="card-section display-flex">
                                <div class="flex-stretch"><strong>Tax</strong></div>
                                <div class="flex-none">$<?= number_format($tax, 2) ?></div>

                            </div>

                            <div class="card-section display-flex">
                                <div class="flex-stretch"><strong>Total</strong></div>
                                <div class="flex-none"><strong>$<?= number_format($order_total, 2)?></strong></div>
                            </div>

                            <div class="card-section">
                                <div class="form-control">
                                    <button type="submit" class="form-button">Place order</button>
                                </div>
                                <div class="form-control">
                                    <div class="display-flex flex-justify-center">
                                        <a href="cart.php">&larr; Return to cart</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

        <?php } else { ?>
            <div class="card">
                <div class="card-section">
                    <h2>Your cart is empty.</h2>
                    <p>Find a little goodness for your next hair ritual.</p>
                    <a href="product_list.php" class="form-button">Continue shopping</a>
                </div>
            </div>
        <?php } ?>
    </div>

    <?php include "sections/footbar.php"; ?>

</body>
</html>
