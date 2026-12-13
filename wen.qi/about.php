<?php
include "lib/php/functions.php";

$page_title = "About";

// [place, country for the shop link, heading, story]
$stories = [
	["Seto, Japan", "Japan", "The hands remember what the mind forgets.", "In Seto, potters have worked the same pale clay for more than a thousand years. The family workshop behind our Cloudline vase is in its sixth generation. Every piece is thrown on the wheel, dried slowly, and glazed so the crackle settles differently each time. No two vases leave the kiln alike, and that is the point."],
	["Oaxaca, Mexico", "Mexico", "Clay shaped without a wheel", "In the valleys of Oaxaca, vessels are still built by hand, coil by coil, and fired in the open air. The smoke leaves soft marks on every surface."],
	["Cusco, Peru", "Peru", "Woven in the highlands", "Alpaca fleece is spun by hand and woven on foot looms high in the Andes, making throws that are warm, light, and made to last for years."]
];

// one photo for each story, from a product made in that place
foreach ($stories as $i => $story) {
	$match = fetchOne("SELECT image FROM products WHERE origin = '" . $story[0] . "' ORDER BY featured DESC, id LIMIT 1");
	$stories[$i][] = $match ? $match->image : "img/placeholder.png";
}
$main_story = array_shift($stories);

// every place and craft in the collection, straight from the products table
$makers = fetchAll("SELECT origin, country, craft, COUNT(*) AS objects FROM products GROUP BY origin, country, craft ORDER BY country, origin");
?><!DOCTYPE html>
<html lang="en">
<head>
	<?php include "parts/head.php" ?>
</head>
<body>

	<?php include "parts/header.php" ?>

	<main class="about-page">
		<div class="container">
			<div class="about-intro">
				<p class="eyebrow">Our approach</p>
				<h1>Discover the world through the products that define it.</h1>
				<p>FAR &amp; FOUND is a curated marketplace for distinctive products, cultural goods, and regional specialties from around the world. We look for objects made by hand, in small batches, by people who know their craft well.</p>
				<p class="tagline">From there, to here.</p>
			</div>
		</div>

		<section class="container grid gap md-large story" id="stories">
			<div class="col-xs-12 col-lg-7">
				<img class="story-image" src="<?php echo htmlspecialchars($main_story[4]) ?>" alt="A handmade ceramic vase from <?php echo $main_story[0] ?>">
			</div>
			<div class="col-xs-12 col-lg-5 story-copy">
				<p class="eyebrow">Stories from the source &middot; <?php echo $main_story[0] ?></p>
				<h2><?php echo $main_story[2] ?></h2>
				<p class="story-text"><?php echo $main_story[3] ?></p>
				<a href="product_list.php?origin=<?php echo urlencode($main_story[1]) ?>" class="ghost-button">Shop objects from <?php echo $main_story[1] ?> <?php echo arrowIcon() ?></a>
			</div>
		</section>

		<section class="container">
			<div class="grid gap md-large">
				<?php foreach ($stories as $story) { ?>
					<article class="col-xs-12 col-md-6 story-card">
						<img src="<?php echo htmlspecialchars($story[4]) ?>" alt="">
						<p class="eyebrow"><?php echo $story[0] ?></p>
						<h3><?php echo $story[2] ?></h3>
						<p><?php echo $story[3] ?></p>
						<a href="product_list.php?origin=<?php echo urlencode($story[1]) ?>" class="ghost-button">Shop objects from <?php echo $story[1] ?> <?php echo arrowIcon() ?></a>
					</article>
				<?php } ?>
			</div>
		</section>

		<section class="container section" id="makers">
			<div class="section-heading">
				<div>
					<p class="eyebrow">Makers</p>
					<h2>Where our objects come from</h2>
				</div>
				<a href="product_list.php" class="ghost-button">View all objects <?php echo arrowIcon() ?></a>
			</div>
			<div class="grid gap md-large">
				<?php foreach ($makers as $maker) { ?>
					<div class="col-xs-6 col-lg-4">
						<a class="maker-card" href="product_list.php?origin=<?php echo urlencode($maker->country) ?>">
							<strong><?php echo htmlspecialchars($maker->origin) ?></strong>
							<span><?php echo htmlspecialchars($maker->craft) ?> &middot; <?php echo $maker->objects ?> <?php echo $maker->objects == 1 ? "object" : "objects" ?></span>
						</a>
					</div>
				<?php } ?>
			</div>
		</section>

		<section class="container section about-info">
			<div class="grid gap md-large">
				<div class="col-xs-12 col-lg-6" id="shipping">
					<p class="eyebrow">Shipping &amp; returns</p>
					<h3>Shipping</h3>
					<p>Every order is packed by hand and ships from the United States. Choose a speed at checkout:</p>
					<table class="table">
						<tr><th>Method</th><th>Arrives in</th><th>Cost</th></tr>
						<?php foreach (shippingMethods() as $method) { ?>
							<tr>
								<td><?php echo $method->name ?></td>
								<td><?php echo $method->days ?> business days</td>
								<td><?php echo $method->cost == 0 ? "Free" : money($method->cost) ?></td>
							</tr>
						<?php } ?>
					</table>
					<h3>Returns</h3>
					<p>You can return any unused object within 30 days of delivery for a full refund. Send it back in its original packaging and we will refund your card within five business days of receiving it.</p>
					<p>Small marks, uneven glaze and color changes are part of handmade work, not faults. If something arrives damaged, write to us within 7 days with a photo and we will replace it or refund it.</p>
				</div>
				<div class="col-xs-12 col-lg-6" id="contact">
					<p class="eyebrow">Contact</p>
					<h3>Write to us</h3>
					<p>Questions about an object, an order, or a maker? Send us a note. We answer Monday to Friday, 9am to 5pm Pacific time, usually within one business day. If it is about an order, add your order number (it starts with FF-).</p>
					<form data-thanks="Thank you. Your note is on its way, and we will reply within one business day.">
						<label class="field"><span>Name</span><input type="text" name="name" placeholder="Your name" autocomplete="name" required></label>
						<label class="field"><span>Email address</span><input type="email" name="email" placeholder="you@example.com" autocomplete="email" required></label>
						<label class="field"><span>Order number (optional)</span><input type="text" name="order" placeholder="FF-00000"></label>
						<label class="field"><span>Message</span><textarea name="message" rows="5" placeholder="How can we help?" required></textarea></label>
						<button type="submit" class="button">Send message <?php echo arrowIcon() ?></button>
					</form>
					<p class="subscribe-message" aria-live="polite"></p>
				</div>
			</div>
		</section>
	</main>

	<?php include "parts/footer.php" ?>

</body>
</html>
