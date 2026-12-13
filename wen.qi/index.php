<?php
include "lib/php/functions.php";

$page_title = "Home";
$featured = fetchAll("SELECT * FROM products WHERE stock > 0 ORDER BY featured DESC, created_at DESC, id DESC LIMIT 4");

$collections = [
	["Ceramics", "Earth, fire, and enduring form", "product_list.php?material=Ceramic", "material = 'Ceramic'"],
	["Woven goods", "Natural fibers, ancient rhythms", "product_list.php?category=" . urlencode("Baskets & Storage"), "category = 'Baskets & Storage'"],
	["Textiles", "Pattern, place, and patient hands", "product_list.php?category=" . urlencode("Textiles & Wearables"), "category = 'Textiles & Wearables'"]
];
// how wide each collection card is on large, medium and small screens
$columns = ["col-xs-12 col-md-6 col-lg-5", "col-xs-12 col-md-6 col-lg-4", "col-xs-12 col-lg-3"];

foreach ($collections as $i => $collection) {
	$match = fetchOne("SELECT image FROM products WHERE " . $collection[3] . " ORDER BY featured DESC, id LIMIT 1");
	$collections[$i][3] = $match ? $match->image : "img/placeholder.png";
}

$story = fetchOne("SELECT image FROM products WHERE country = 'Japan' AND material = 'Ceramic' ORDER BY id LIMIT 1");
if (!$story) {
	$story = fetchOne("SELECT image FROM products WHERE material = 'Ceramic' ORDER BY id LIMIT 1");
}
$story_image = $story ? $story->image : "img/placeholder.png";
?><!DOCTYPE html>
<html lang="en">
<head>
	<?php include "parts/head.php" ?>
</head>
<body>

	<?php include "parts/header.php" ?>

	<main class="home-page">
		<section class="hero">
			<img src="https://images.unsplash.com/photo-1642716400883-59604ec43f0e?auto=format&amp;fit=crop&amp;q=85&amp;w=2000" alt="A considered collection of handwoven baskets and tableware">
			<div class="hero-shade"></div>
			<div class="container hero-content">
				<p class="eyebrow">A world of uncommon objects</p>
				<h1>Made far away.<br>Found for here.</h1>
				<p class="hero-copy">Discover meaningful objects shaped by the places, hands, and traditions they come from.</p>
				<a href="product_list.php" class="button button-light">Explore the collection <?php echo arrowIcon() ?></a>
			</div>
			<div class="container hero-note"><span class="hero-number">01</span>Collected in Oaxaca, Mexico</div>
		</section>

		<section class="container section">
			<div class="section-heading">
				<div>
					<p class="eyebrow">Shop by craft</p>
					<h2>Made by hand, kept for years</h2>
				</div>
				<a href="product_list.php" class="ghost-button">View all objects <?php echo arrowIcon() ?></a>
			</div>
			<div class="grid gap md-large">
				<?php foreach ($collections as $i => $collection) { ?>
					<a href="<?php echo htmlspecialchars($collection[2]) ?>" class="collection-card collection-<?php echo $i + 1 ?> <?php echo $columns[$i] ?>">
						<img src="<?php echo htmlspecialchars($collection[3]) ?>" alt="">
						<span class="collection-shade"></span>
						<span class="collection-copy">
							<small>0<?php echo $i + 1 ?></small>
							<strong><?php echo $collection[0] ?></strong>
							<em><?php echo $collection[1] ?></em>
						</span>
						<span class="circle-arrow"><?php echo arrowIcon(20) ?></span>
					</a>
				<?php } ?>
			</div>
		</section>

		<section class="origin-band">
			<div class="container grid gap md-large">
				<div class="col-xs-12 col-md-6">
					<p class="eyebrow">This month&rsquo;s destination</p>
					<h2>Oaxaca,<br><em>Mexico</em></h2>
				</div>
				<div class="col-xs-12 col-md-4 origin-copy">
					<p>In the valleys of Oaxaca, clay is still shaped without a wheel and dyed fibers carry stories through generations.</p>
					<a href="product_list.php?origin=Mexico" class="ghost-button">Discover Oaxaca <?php echo arrowIcon() ?></a>
				</div>
				<div class="col-xs-12 col-md-2 origin-mark" aria-hidden="true">20&deg;N<br>97&deg;W</div>
			</div>
		</section>

		<section class="container section">
			<div class="section-heading">
				<div>
					<p class="eyebrow">Newly found</p>
					<h2>Objects worth discovering</h2>
				</div>
				<a href="product_list.php?sort=newest" class="ghost-button">Shop new arrivals <?php echo arrowIcon() ?></a>
			</div>
			<div class="grid gap md-large">
				<?php foreach ($featured as $product) { ?>
					<div class="col-xs-6 col-lg-3"><?php productCard($product) ?></div>
				<?php } ?>
			</div>
		</section>

		<section class="container grid gap md-large story">
			<div class="col-xs-12 col-lg-7">
				<img class="story-image" src="<?php echo htmlspecialchars($story_image) ?>" alt="A handmade ceramic vessel">
			</div>
			<div class="col-xs-12 col-lg-5 story-copy">
				<p class="eyebrow">Stories from the source</p>
				<h2>The hands remember what the mind forgets.</h2>
				<p class="story-text">Step inside a family pottery in Seto, where each vessel carries the quiet evidence of its maker&mdash;and a craft refined over six generations.</p>
				<a href="about.php#stories" class="ghost-button">Read the story <?php echo arrowIcon() ?></a>
			</div>
		</section>

		<section class="home-newsletter">
			<div class="container">
				<p class="eyebrow">Letters from afar</p>
				<h2>Bring the world a little closer.</h2>
				<p class="home-newsletter-copy">New discoveries, maker stories, and remarkable places&mdash;sent occasionally and always with care.</p>
				<form class="subscribe-form" data-thanks="You're on the list. Welcome to Far &amp; Found.">
					<label>
						<span class="sr-only">Email address</span>
						<input type="email" placeholder="Email address" required>
					</label>
					<button type="submit" class="button">Subscribe <?php echo arrowIcon() ?></button>
				</form>
				<p class="subscribe-message" aria-live="polite">No clutter. Just good objects and the stories behind them.</p>
			</div>
		</section>
	</main>

	<?php include "parts/footer.php" ?>
</body>
</html>
