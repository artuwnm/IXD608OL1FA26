const listItemTemplate = templater(o=>`
	<div class="col-xs-12 col-md-4">
		<figure class="figure product product-overlay ratio-4-5 display-flex flex-column">
			<div class="product-media flex-none">
				<a href="product_item.php?id=${o.id}"><img src="img/${o.thumb_image_url}" alt=""></a>

				<form method="post" action="cart_actions.php?action=add-to-cart">
					<input type="hidden" name="product-id" value="${o.id}">
					<input type="hidden" name="product-amount" value="1">
					<input type="hidden" name="product-size" value="${o.size}">
					<button type="submit" class="form-button add-to-cart">Add to cart</button>
				</form>
			</div>
			<figcaption class="flex-stretch display-flex flex-column">
				<div class="caption-body flex-stretch display-flex flex-column">
					<h4>${o.title}</h4>

					<div class="product-small">
						<span class="product-size-oz">${o.size}</span>
						<span class="product-price">&dollar;${o.price}</span>
					</div>
				</div>
			</figcaption>
		</figure>
	</div>
`);