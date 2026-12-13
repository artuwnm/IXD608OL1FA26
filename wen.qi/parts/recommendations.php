<section class="recommendations">
	<hr>
	<div class="section-heading">
		<div>
			<p class="eyebrow">You may also like</p>
			<h2>More objects with a story</h2>
		</div>
		<a href="product_list.php" class="ghost-button">View all objects <?php echo arrowIcon() ?></a>
	</div>
	<div class="grid gap md-large shop-grid">
		<?php foreach ($recommended as $suggestion) { ?>
			<div class="col-xs-6 col-lg-4"><?php productCard($suggestion) ?></div>
		<?php } ?>
	</div>
</section>
