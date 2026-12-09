<?php

include_once "lib/php/functions.php";
include_once "sections/templates.php";

$cart_items = getCartItems();
$cart = getCart();

?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Cart | Clay &amp; Coil</title>
    <?php include "sections/meta.php"; ?>
</head>

<body>
    <?php include "sections/navbar.php"; ?>
    <div class="container">
        <h2>Your cart</h2>
        <?php if (count($cart_items)) { ?>
            <div class="grid gap">
                <!-- CART ITEMS -->
                <div class="col-xs-12 col-lg-7">
                    <div class="card">
                        <div class="card-section">
                            <h4>Your ritual essentials.</h4>
                            <small>
                                <?= array_reduce($cart, function($r, $o) {
                                    return $r + $o->amount;
                                }, 0) ?>
                                items in your cart
                            </small>
                        </div>
                        <?= array_reduce(
                            $cart_items,
                            'cartListTemplate',
                            ''
                        ) ?>
                        <div class="card-section">
                            <a href="product_list.php">
                                &larr; Continue shopping
                            </a>
                        </div>
                    </div>
                </div>

                <!-- ORDER SUMMARY -->
                <div class="col-xs-12 col-lg-5">
                    <div class="card">
                        <h3>Order summary</h3>
                        <?= cartTotals() ?>
                    </div>
                </div>
            </div>

        <?php } else { ?>

            <!-- EMPTY CART -->

            <div class="card">
                <div class="card-section">
                    <h3>Good hair days await.</h3>
                    <p>
                        Your cart is empty, but your next
                        ritual is waiting to be discovered.
                    </p>
                </div>

                <div class="card-section">
                    <a href="product_list.php" class="form-button">
                        Explore the collection
                    </a>

                </div>
            </div>

            <!-- PRODUCT DISCOVERY -->

            <h3>Start with a little restoration.</h3>
            <p>
                Give your hair a little extra love.
            </p>
            <?php recommendedCollection("restore"); ?>
        <?php } ?>
    </div>
    
    <?php include "sections/footbar.php"; ?>

</body>

</html>