<?php

$Collections = [

    [
        "id" => 0,
        "name" => "Cleanse",
        "image" => "img/cleanse-collection-thumbnail.png"
    ],
    [
        "id" => 1,
        "name" => "Restore",
        "image" => "img/restore-collection-thumbnail.png"
    ],
    [
        "id" => 2,
        "name" => "Shape",
        "image" => "img/shape-collection-thumbnail.png"
    ],
        [
        "id" => 4,
        "name" => "Seal",
        "image" => "img/seal-collection-thumbnail.png"
    ]
];

?>
<div class="grid gap">

	<?php foreach ($Collections as $collection): ?>
		<div class="col-xs-6 col-md-3">
			<figure class="figure collection product-overlay">
				<a href="product_list.php?collection=<?= urlencode($collection['name']) ?>">
					<img src="<?= $collection['image'] ?>" alt="<?= htmlspecialchars($collection['name']) ?>">
				</a>
				<figcaption><?= htmlspecialchars($collection['name']) ?></figcaption>
			</figure>
		</div>
	<?php endforeach; ?>

</div>

