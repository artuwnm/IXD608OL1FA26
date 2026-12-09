<?php
function productCard($product) {
	$price = number_format($product->price, 2);
	$name  = e($product->name);
	$thumb = e($product->thumbnail);
	$id    = intval($product->id);

	return <<<HTML
	<div class="product-card">
		<div class="product-image">
			<img src="img/{$thumb}" alt="{$name}">
		</div>

		<h2 class="product-title">{$name}</h2>
		<p class="product-price">\$$price</p>

		<div class="row actions">
			<div class="flex-none">
				<a href="product_item.php?id={$id}" class="btn-primary">Add to Bag</a>
			</div>
			<div class="flex-stretch"></div>
			<div class="flex-none">
				<button type="button" class="btn-icon btn-fav" data-product-id="{$id}" aria-pressed="false" aria-label="Save {$name} to favorites">
				<svg viewBox="0 0 24 24" aria-hidden="true">
					<path d="M12 21s-7.5-4.6-9.6-9.2C1 8.6 3 5 6.6 5c2.1 0 3.6 1.2 4.4 2.6h2C13.8 6.2 15.3 5 17.4 5 21 5 23 8.6 21.6 11.8 19.5 16.4 12 21 12 21z"/>
				</svg>
				</button>
			</div>
		</div>
	</div>
	HTML;
}