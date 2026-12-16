<?php

function productsListTemplate($r,$o) {

    $badge = trim($o->badge ?? '');

    $badge_element = $badge !== ''
        ? '<span class="product-badge">'
            . htmlspecialchars($badge) .
          '</span>'
        : '';

    return $r.<<<HTML

		<div class="col-xs-12 col-md-4">
			<figure class="figure product product-overlay ratio-4-5 display-flex flex-column">
				<div class="product-media flex-none">
					$badge_element
					<a href="product_item.php?id=$o->id"><img src="img/$o->thumb_image_url" alt=""></a>

					<form method="post" action="cart_actions.php?action=add-to-cart">
						<input type="hidden" name="product-id" value="$o->id">
						<input type="hidden" name="product-amount" value="1">
						<input type="hidden" name="product-size" value="$o->size">
						<button type="submit" class="form-button add-to-cart">Add to cart</button>
					</form>
				</div>
				<figcaption class="flex-stretch display-flex flex-column">
					<div class="caption-body flex-stretch display-flex flex-column">
						<h4>$o->title</h4>

						<div class="product-small">
							<span class="product-size-oz">$o->size</span>
							<span class="product-price">&dollar;$o->price</span>
						</div>
					</div>
				</figcaption>
			</figure>
		</div>

	HTML;
}
       
function cartListTemplate($r, $o) {

    $totalfixed = number_format($o->total, 2, '.', '');

    $title = htmlspecialchars($o->title);
    $image = htmlspecialchars($o->thumb_image_url);
    $size = htmlspecialchars($o->size);

    return $r.<<<HTML
        <div class="card-section">
            <div class="grid gap">
                <div class="col-xs-4 col-md-3">
                    <figure class="figure admin-list-thumb">
                        <a href="product_item.php?id=$o->id">
                            <img src="img/$image" alt="$title">
                        </a>
                    </figure>
                </div>

                <div class="col-xs-8 col-md-9">
                    <div class="grid gap flex-align-center">
                        <div class="col-xs-12 col-md-6">
                            <a href="product_item.php?id=$o->id"><strong>$title</strong></a>
                            <div> <small>$size</small></div>
                        </div>

                        <div class="col-xs-12 col-md-6"><strong>&dollar;$totalfixed</strong></div>
                        <div class="col-xs-4 col-md-6">
                            <form action="cart_actions.php?action=delete-cart-item" method="post">
                                <input type="hidden" name="product-id" value="$o->id">
                                <button type="submit" class="cart-remove"> Remove</button>
                            </form>
                        </div>

                        <div class="col-xs-8 col-md-6">
                            <div class="display-flex flex-justify-end">
                                <form action="cart_actions.php?action=update-cart-item" method="post">
                                    <input type="hidden" name="product-id" value="$o->id">
                                    <div class="quantity-stepper">
                                        <button type="button" aria-label="Decrease quantity" onclick="if(this.nextElementSibling.valueAsNumber > 1) { this.nextElementSibling.stepDown(); this.form.requestSubmit();}"> &minus;
                                        </button>
                                        <input type="number" name="amount" id="qty-$o->id" aria-label="Quantity" min="1"step="1"value="$o->amount"required onchange="this.form.requestSubmit()">
                                        <button type="button" aria-label="Increase quantity" onclick="this.previousElementSibling.stepUp();this.form.requestSubmit();"> &plus;
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
HTML;
}


function cartTotals() {
	$cart = getCartItems();
	$cartprice = array_reduce($cart, function($r,$o){return $r + $o->total;},0);

	$pricefixed = number_format($cartprice,2,'.','');
	$taxfixed = number_format($cartprice*0.081,2,'.','');
	$taxedfixed = number_format($cartprice*1.081,2,'.','');

	$fixedplusshipping = number_format($taxedfixed + 10.50, 2, '.', '');

	return <<<HTML
		<div class="card-section display-flex">
		  <div class="flex-stretch"><strong>Sub Total</strong></div>
		  <div class="flex-none">&dollar;$pricefixed</div>
		</div>
		<div class="card-section display-flex">
		  <div class="flex-stretch"><strong>Shipping</strong></div>
		  <div class="flex-none">&dollar;10.50</div>
		</div>
		<div class="card-section display-flex">
		  <div class="flex-stretch"><strong>Tax</strong></div>
		  <div class="flex-none">&dollar;$taxfixed</div>
		</div>
		<div class="card-section display-flex">
		  <div class="flex-stretch"><strong>Total</strong></div>
		  <div class="flex-none">&dollar;$fixedplusshipping</div>
		</div>
		<div class="card-section">
		  <a href="checkout.php" class="form-button">checkout</a>
		</div>


	HTML; 
}

function recommendedProducts($a) {
	$products = array_reduce($a,'productsListTemplate');
	echo <<<HTML
	<div class="grid gap productlist">$products</div>
	HTML;
}

function recommendedCategory($cat,$limit=4) {

	$result = makeQuery(makeConn(),"SELECT * FROM `products` WHERE `collection`='$cat' ORDER BY `date_created` DESC LIMIT $limit");
	recommendedProducts($result);
}

function recommendedCollection($key, $limit = 3) {
	$collections = [
		'cleanse' => 'Cleanse / Begin with a clean root.',
		'restore' => 'Restore / Mend what heat and color take.',
		'shape'   => 'Shape / Define every coil.',
		'seal'    => 'Seal / Keep the softness in.',
	];

	if (!isset($collections[$key])) return;

	$collection = addslashes($collections[$key]);
	$limit = (int)$limit;

	$result = makeQuery(makeConn(), "SELECT * FROM `products` WHERE `collection`='$collection' ORDER BY `date_created` DESC LIMIT $limit");
	recommendedProducts($result);
}






