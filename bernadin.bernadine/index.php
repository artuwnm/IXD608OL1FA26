<?php


include_once "lib/php/functions.php";

$featured = makeQuery(makeConn(), "SELECT * FROM products ORDER BY id ASC LIMIT 3");


?><!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<title>Dearly Designed</title>

	<?php include "parts/meta.php"; ?>


<style>
@import url('https://fonts.googleapis.com/css2?family=Antic+Didone&family=Luckiest+Guy&family=Satisfy&display=swap');
@import url('https://fonts.googleapis.com/css2?family=Antic+Didone&family=Luckiest+Guy&family=Satisfy&family=Tangerine:wght@400;700&display=swap');
</style>

	<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>

	<body>

		<?php include "parts/navbar.php"; ?>

	<main>

   <section class="home-hero">
            <img src="img/opening.jpg" alt="Floral invitation design">

            <div class="hero-content">
                <h1>Dearly Designed</h1>
                <p>Make every moment special with invitations designed just for you.</p>
                <a href="product_list.php" class="home-button">
                    Explore Invitations
                </a>
            </div>
    </section>
        <section class="container">
        <h2>Featured Invitations</h2>
        <p>Explore some of our favorite designs for life's special moments.</p>

        <div class="grid gap">

            <?php foreach($featured as $product): ?>

                <div class="col-md-4">
                    <div class="card soft">

                        <img
                            src="img/<?= htmlspecialchars($product->thumbnail) ?>"
                            alt="<?= htmlspecialchars($product->name) ?>"
                        >

                        <div class="card-section">
                            <h3><?= htmlspecialchars($product->name) ?></h3>

                            <p>$<?= number_format($product->price, 2) ?></p>

                            <a href="product_item.php?id=<?= $product->id ?>">
                                View Invitation
                            </a>
                        </div>

                    </div>
                </div>

            <?php endforeach; ?>

        </div>

        <a href="product_list.php" class="home-button">
            Browse All Invitations
        </a>
    </section>

	</main>
	<?php include "parts/footer.php"; ?>

	</body>
</html>
