<?php

include_once "lib/php/functions.php";

$id = (int)($_GET['id'] ?? 0);
$cart_product = cartItemById($id);

if (!$cart_product) {header("location:cart.php");
    exit;
}

$product = makeQuery(makeConn(),"SELECT * FROM `products` WHERE `id`=".$id)[0];

?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Added to Cart | Clay &amp; Coil</title>
    <?php include "sections/meta.php"; ?>

</head>
<body>

    <?php include "sections/navbar.php"; ?>

    <div class="container">

        <div class="card">

            <div class="card-section">
                <small>✓ ADDED TO YOUR CART</small>
            </div>

            <div class="card-section">
                <div class="grid gap flex-align-center">
                    <div class="col-xs-3 col-md-1">
                        <figure class="figure ratio-4-5">
                            <img src="img/<?= ($product->thumb_image_url) ?>" alt="<?= ($product->title) ?>">
                        </figure>
                    </div>

                    <div class="col-xs-9 col-md-7">
                        <h4><?=($product->title)?></h4>
                        <small><?=($product->size)?> &middot;Quantity:<?=$cart_product->amount?></small>
                        <h4>$<?= number_format($product->price,2)?></h4>
                    </div>

                    <div class="col-xs-12 col-md-4">
                        <div class="form-control">
                            <a href="cart.php" class="form-button">View your cart</a>
                        </div>
                        <div class="form-control">
                            <div class="display-flex flex-justify-center">
                                <a href="product_list.php"> Continue shopping</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card" style="height: 8em;"></div>

            <div>
                <h3>Complete your ritual.</h3>
                <p>A little more goodness for your hair.</p>
                <?php include "sections/featured_product_list.php"; ?>
            </div>
        </div>
     </div>

    <?php include "sections/footbar.php"; ?>

</body>

</html>