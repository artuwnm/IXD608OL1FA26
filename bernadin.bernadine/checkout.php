
<?php

include_once "lib/php/functions.php";
include_once "parts/templates.php";

$cart_items = getCartItems();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout | Dearly Designed</title>

    <?php include "parts/meta.php"; ?>

    <style>
       @import url('https://fonts.googleapis.com/css2?family=Antic+Didone&family=Luckiest+Guy&family=Satisfy&display=swap');
        @import url('https://fonts.googleapis.com/css2?family=Antic+Didone&family=Luckiest+Guy&family=Satisfy&family=Tangerine:wght@400;700&display=swap');
    </style>
</head>

<body>

    <?php include "parts/navbar.php"; ?>

    <main class="container">

        <div class="card soft">
            <h1>Checkout</h1>
            <p>Please enter your information to complete your order.</p>
        </div>

        <?php if (empty($cart_items)) { ?>

            <div class="card soft">
                <h2>Your cart is empty</h2>
                <p>Add some invitations before proceeding to checkout.</p>
                <a href="product_list.php" class="form-button">
                    Browse Invitations
                </a>
            </div>

        <?php } else { ?>

            <div class="grid gap">

                <div class="col-7">

                    <div class="card soft">

                        <form action="confirmation.php" method="post">

                            <h2>Shipping Information</h2>

                            <div class="form-control">
                                <label for="address-street">Street Address</label>
                                <input
                                    id="address-street"
                                    name="street"
                                    type="text"
                                    class="form-input"
                                    placeholder="Street address"
                                    autocomplete="street-address"
                                    required>
                            </div>

                            <div class="form-control">
                                <div class="grid gap">

                                    <div class="col-6">
                                        <label for="address-city">City</label>
                                        <input
                                            id="address-city"
                                            name="city"
                                            type="text"
                                            class="form-input"
                                            placeholder="City"
                                            autocomplete="address-level2"
                                            required>
                                    </div>

                                    <div class="col-6">
                                        <label for="address-state">State</label>
                                        <input
                                            id="address-state"
                                            name="state"
                                            type="text"
                                            class="form-input"
                                            placeholder="State"
                                            autocomplete="address-level1"
                                            required>
                                    </div>

                                </div>
                            </div>

                            <div class="form-control">
                                <div class="grid gap">

                                    <div class="col-6">
                                        <label for="address-zip">Zip Code</label>
                                        <input
                                            id="address-zip"
                                            name="zip"
                                            type="text"
                                            class="form-input"
                                            placeholder="Zip Code"
                                            autocomplete="postal-code"
                                            required>
                                    </div>

                                    <div class="col-6">
                                        <label for="address-country">Country</label>
                                        <input
                                            id="address-country"
                                            name="country"
                                            type="text"
                                            class="form-input"
                                            placeholder="Country"
                                            autocomplete="country-name"
                                            required>
                                    </div>

                                </div>
                            </div>

                            <h2>Payment</h2>

                            <form>
                                <div class="form-control">
                                    <label for="payment-name" class="form-label">Full Name</label>
                                    <input id="payment-name" type="text" placeholder="Name" class="form-input">
                                </div>

                                <div class="form-control">
                                    <label for="payment-number" class="form-label">Card Number</label>
                                    <input type="payment-numbe" type="text" placeholder="####-####-####-####" class="form-input">
                                </div>

                                <div class="form-control">
                                    <div class="grid gap">
                                        <div class="col-6">
                                            <label for="payment-exp" class="form-label">Expiration</label>
                                            <input type="payment-exp" type="text" placeholder="MM/YYYY" class="form-input">
                                        </div>

                                        <div class="col-6">
                                            <label for="payment-cvv" class="form-label">CVV</label>
                                            <input type="payment-cvv" type="text" placeholder="CVV" class="form-input">
                                        </div>
                                    </div>
                                </div>

                                <div class="form-control">
                                    <label for="payment-zip" class="form-label">Zip Code</label>
                                    <input type="payment-zip" type="text" placeholder="Zip Code" class="form-input">
                                </div>
                            </form>



                            <div class="col-7">
                            <a href="confirmation.php" class="form-button">Place Order</a>
                            </div>  
                        </form>

                        <p>
                            <a href="cart.php">Return to Cart</a>
                        </p>

                    </div>

                </div>

                <div class="col-5">

                    <div class="card soft">

                        <h2>Items in Cart</h2>

                        <div class="card-section">

                            <?php

                            echo array_reduce(
                                $cart_items,
                                function($result, $item) {

                                    $name = htmlspecialchars(
                                        $item->name,
                                        ENT_QUOTES,
                                        'UTF-8'
                                    );

                                    $total = number_format(
                                        $item->total,
                                        2,
                                        '.',
                                        ''
                                    );

                                    return $result . "
                                        <div class='display-flex'>
                                            <div class='flex-stretch'>
                                                $name
                                                <small> x $item->amount</small>
                                            </div>
                                            <div class='flex-none'>
                                                &dollar;$total
                                            </div>
                                        </div>
                                    ";
                                },
                                ''
                            );

                            ?>

                        </div>

                        <?= cartTotals(); ?>

                    </div>

                </div>

            </div>

        <?php } ?>

    </main>
<?php include "parts/footer.php"; ?>

</body>
</html>
