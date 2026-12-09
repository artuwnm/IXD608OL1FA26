
<?php

include "../lib/php/functions.php";

$empty_product = (object)[
    "id" => "",
    "sku" => "CC-SHP-004",
    "handle" => "bounce-volumizing-mousse",
    "url" => "",
    "title" => "Bounce | Volumizing Mousse",
    "description" => "Lift without the weight. Bounce is an airy, aerosol-free mousse that gives curls full, springy body from root to tip. Hydrolyzed oat protein thickens each strand, flaxseed extract encourages clumping, and aloe and panthenol keep curls soft and hydrated, never crunchy. Small-batch and silicone-free, with a soft amber and vanilla scent.",
    "instructions" => "Pump a small amount into your palm. Scrunch through damp sections, focusing on the roots, then diffuse or air-dry.",
    "category" => "Mousse",
    "collection" => "Shape / Define every coil.",
    "tags" => "volume, body, oat-protein, flaxseed, aloe, panthenol, aerosol-free, silicone-free, small-batch, 2c-4c",
    "size" => "8 oz",
    "price" => "$28.00",
    "compare_at_price" => "26.00",
    "status" => "draft",
    "is_featured" => "1",
    "badge" => "",
    "thumb_image_url" => "bounce-placeholder.png",
    "images" => "",
    "seo_title" => "Bounce | Volumizing Mousse for Curls & Coils",
    "meta_description" => "Aerosol-free volumizing mousse for 2C-4C curls. Lightweight lift and soft, touchable hold without crunch or weight. Small-batch and silicone-free."
];


try {

    $conn = makePDOConn();
    switch ($_GET['action'] ?? '') {
        case 'update':
            $statement = $conn->prepare("UPDATE 
                `products` 
                SET
                    `title`=?,
                    `price`=?,
                    `category`=?,
                    `collection`=?,
                    `description`=?,
                    `instructions`=?,
                    `tags`=?,
                    `size`=?,
                    `compare_at_price`=?,
                    `badge`=?,
                    `thumb_image_url`=?,
                    `images`=?,
                    `seo_title`=?,
                    `sku`=?,
                    `url`=?,
                    `handle`=?,
                    `status`=?,
                    `is_featured`=?,
                    `meta_description`=?,
                    `date_modified`=NOW()
                WHERE `id`=?
                    ");

            $statement->execute([
                $_POST['product-title'],
                $_POST['product-price'],
                $_POST['product-category'],
                $_POST['product-collection'],
                $_POST['product-description'],
                $_POST['product-instructions'],
                $_POST['product-tags'],
                $_POST['product-size'],
                $_POST['product-compare_at_price'],
                trim($_POST['product-badge'] ?? ''),
                $_POST['product-thumb_image_url'],
                $_POST['product-images'],
                $_POST['product-seo_title'],
                $_POST['product-sku'],
                $_POST['product-url'],
                $_POST['product-handle'],
               isset($_POST['product-status']) ? "active" : "draft",
               isset($_POST['product-is_featured']) ? 1 : 0,
               $_POST['product-meta_description'],
               $_GET['id']

            ]);
            header("location:{$_SERVER['PHP_SELF']}?id={$_GET['id']}");
            break;

        case 'create':
            $statement = $conn->prepare("INSERT INTO 
                `products` 
                (
                    `title`,
                    `price`,
                    `category`,
                    `collection`,
                    `description`,
                    `instructions`,
                    `tags`,
                    `size`,
                    `compare_at_price`,
                    `badge`,
                    `thumb_image_url`,
                    `images`,
                    `seo_title`,
                    `sku`,
                    `url`,
                    `handle`,
                    `status`,
                    `is_featured`,
                    `meta_description`,
                    `date_created`,
                    `date_modified`
                )
                VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,NOW(),NOW())
            ");

            $statement->execute([
                $_POST['product-title'],
                $_POST['product-price'],
                $_POST['product-category'],
                $_POST['product-collection'],
                $_POST['product-description'],
                $_POST['product-instructions'],
                $_POST['product-tags'],
                $_POST['product-size'],
                $_POST['product-compare_at_price'],
                trim($_POST['product-badge'] ?? ''),
                $_POST['product-thumb_image_url'],
                $_POST['product-images'],
                $_POST['product-seo_title'],
                $_POST['product-sku'],
                $_POST['product-url'],
                $_POST['product-handle'],
                isset($_POST['product-status']) ? "active" : "draft",
                isset($_POST['product-is_featured']) ? 1 : 0,
                $_POST['product-meta_description']
            ]);

            $id = $conn->lastInsertId();

            header("location:{$_SERVER['PHP_SELF']}?id=$id");
            break;

        case 'delete':
            $statement = $conn->prepare("DELETE FROM `products` WHERE id=?");
            $statement->execute([$_GET['id']]);
            header("location:{$_SERVER['PHP_SELF']}");
            break;

    } 

} catch(PDOException $e) {
        die($e->getMessage());
    }



function productListItem($r, $o) {
    return $r.<<<HTML

        <div class="card soft">
            <div class="display-flex flex-align-center">
                <div class="flex-none admin-list-thumb">
                    <img src="img/$o->thumb_image_url">
                </div>
                <div class="flex-stretch" style="padding: 1em;">
                    $o->title
                </div>
                <div class="flex-none">
                    <a href="{$_SERVER['PHP_SELF']}?id=$o->id" class="form-button">Edit</a>
                </div>
            </div>
        </div>
HTML;
}

function showProductPage($o) {

    $id = $_GET['id'];
    $addoredit = $id == "new" ? "Add" : "Edit";
    $createorupdate = $id == "new" ? "create" : "update";

    $statuschecked = $o->status == "active" ? "checked" : "";
    $featuredchecked = $o->is_featured == 1 ? "checked" : "";
    $badge_value = htmlspecialchars($o->badge ?? '', ENT_QUOTES);

    $images = array_reduce(explode(",", $o->images), function($r, $o) {
        $o = trim($o);
        if ($o == "") return $r;
        return $r. "<img src='img/$o'>";
    }, "");

    $delete = $id == "new" ? "" :
        "<a href='{$_SERVER['PHP_SELF']}?id=$id&action=delete'>Delete</a>";

    $display = <<<HTML

        <div class="card">
            <h4>Product Information</h4>
            <div class="form-control">
                <label class="form-label" for="product-title">Title</label>
                <input class="form-input" name="product-title" id="product-title" type="text" value="$o->title" placeholder="Enter Product Title">
            </div>
            <div class="form-control">
                <label class="form-label" for="product-description">Description</label>
                <textarea class="form-input" id="product-description" name="product-description" placeholder="Product Description">$o->description</textarea>
            </div>
        </div>


        <div class="card">
            <h4>Media</h4>
            <div class="grid gap">

                <div class="col-xs-12 col-md-5">

                    <div class="form-control">
                        <label class="form-label" for="product-thumb_image_url">Thumbnail file name</label>
                        <input class="form-input small" name="product-thumb_image_url" id="product-thumb_image_url" type="text" value="$o->thumb_image_url" placeholder="ProductName_Thumbnail.png">
                    </div>

                    <div class="form-control">
                        <label class="form-label">Thumbnail Image</label>
                        <div class="admin-media-images">
                            <img src="img/$o->thumb_image_url" alt="$o->title">
                        </div>
                    </div>

                   
                </div>

                <div class="col-xs-12 col-md-7">

                    <div class="form-control">
                        <label class="form-label" for="product-images">Supporting Images Urls</label>
                        <input class="form-input small" name="product-images" id="product-images" type="text" value="$o->images" placeholder="lifestyleImage001.png,lifestyleImage002.png,lifestyleImage003.png">
                    </div>

                    <div class="form-control">
                        <label class="form-label" >Supporting Images</label>
                        <div class="admin-media-images">$images</div>
                    </div>

                    

        
                </div>
            </div>
        </div>


        <!-- Pricing -->

        <div class="card">

            <h4>Pricing</h4>
            <div class="grid gap">
                <div class="col-xs-12 col-md-6">
                    <div class="form-control">
                        <label class="form-label" for="product-price">Price</label>
                        <input class="form-input " name="product-price" id="product-price" type="text" value="$o->price" placeholder="&dollar;0.00">
                    </div>
                </div>

                <div class="col-xs-12 col-md-6">

                    <div class="form-control">
                        <label class="form-label" for="product-compare_at_price">Compare-at Price</label>
                        <input class="form-input " name="product-compare_at_price" id="product-compare_at_price" type="text" value="$o->compare_at_price" placeholder="&dollar;0.00">
                    </div>
                </div>

            </div>

        </div>


        <!-- Product Details -->

        <div class="card">

            <h4>Product Details</h4>

            <div class="grid gap">

                <div class="col-xs-12 col-md-6">

                    <div class="form-control">
                        <label class="form-label" for="product-sku">SKU</label>
                        <input class="form-input " name="product-sku" id="product-sku" type="text" value="$o->sku" placeholder="XX-XXX-000">
                    </div>

                </div>

                <div class="col-xs-12 col-md-6">

                    <div class="form-control">
                        <label class="form-label" for="product-size">Size</label>
                        <input class="form-input " name="product-size" id="product-size" type="text" value="$o->size" placeholder="&dollar;0.00">
                    </div>

                </div>

            </div>

            <div class="form-control">
                <label class="form-label">Instructions</label>
                <textarea class="form-input" name="product-instructions"
                    id="product-instructions">$o->instructions</textarea>
            </div>

        </div>


        <!-- Search Engine Listing -->

        <div class="card">

            <h4>Search Engine Listing</h4>

            <div class="form-control">
                <label class="form-label" for="product-seo_title">SEO Title</label>
                <input class="form-input " name="product-seo_title" id="product-seo_title" type="text" value="$o->seo_title" placeholder="Page Title">
            </div>

            <div class="form-control">
                <label class="form-label" for="product-meta_description">Meta Description</label>

                <textarea class="form-input" id="product-meta_description" name="product-meta_description" placeholder="Page Description">$o->meta_description</textarea>
            </div>

            <hr>

            <div class="form-control">
                <label class="form-label" for="product-handle"> Product Handle</label>
                <input class="form-input " name="product-handle" id="product-handle" type="text" value="$o->handle" placeholder="">
            </div>

            <div class="form-control">
                <label class="form-label">URL</label>
                <div>$o->url</div>
                <input class="form-input " name="product-url" id="product-url" type="text" value="https://curlsandcoil.com/products/$o->handle" placeholder="">
            </div>

        </div>

HTML;




    $sidebar = <<<HTML

        <div class="card">

            <h4>Product Status</h4>

            <div class="form-control">

                <div class="display-flex flex-align-center">
                    <div class="flex-stretch"></div>

                    <div class="flex-none ">
                        <label class="form-label" style="padding:0.5em;">DRAFT</label>
                    </div>

                    <div class="flex-none toggle">
                        <input type="checkbox" id="product-status" name="product-status" class="hidden" $statuschecked>
                        <label for="product-status"></label>
                    </div>

                    <div class="flex-none ">
                        <label class="form-label" style="padding:0.5em;">ACTIVE</label>
                    </div>
                    <div class="flex-stretch"></div>
                </div>
            </div>

        </div>

        <div class="card">

            <h4>Product Organization</h4>

            <div class="form-control">
                <label class="form-label" for="product-category">Category</label>
                <input class="form-input small" name="product-category" id="product-category" type="text" value="$o->category" placeholder="Category">
            </div>

            <div class="form-control">
                <label class="form-label" for="product-collection">Collection</label>
                <input class="form-input small" name="product-collection" id="product-collection" type="text" value="$o->collection" placeholder="ProductName_Thumbnail.png">
            </div>

            <div class="form-control">
                <label class="form-label">Tags</label>
                <input class="form-input"
                    name="product-tags"
                    id="product-tags"
                    type="text"
                    value="$o->tags">

            </div>

        </div>

        <div class="card">

            <h4>Product Features</h4>

            <div class="form-control">
                <label class="form-label">Is Featured</label>

                <div class="display-flex flex-align-center">
                    <div class="flex-stretch"></div>

                    <div class="flex-none ">
                        <label class="form-label" style="padding:0.5em;"></label>
                    </div>

                    <div class="flex-none toggle">
                        <input type="checkbox"
                            id="product-is_featured"
                            name="product-is_featured"
                            class="hidden"
                            $featuredchecked>
                        <label for="product-is_featured"></label>
                    </div>

                    <div class="flex-none ">
                        <label class="form-label" style="padding:0.5em;">FEATURED</label>
                    </div>
                    <div class="flex-stretch"></div>
                </div>
            </div>

            <div class="form-control">

                
            </div>

            <div class="form-control">
                <label class="form-label" for="product-badge"> Custom badge</label>
                <input class="form-input" name="product-badge" id="product-badge" type="text" value="$badge_value" placeholder="e.g. Bestseller"maxlength="32">
                <small>Leave blank to hide the badge.</small>
            </div>
        </div>

HTML;


    $form = <<<HTML

        <form method="post" action="{$_SERVER['PHP_SELF']}?id=$id&action=$createorupdate">

            <nav class="card">
            	<div class="display-flex">
            		<div class="flex-none"><a href="{$_SERVER['PHP_SELF']}">Back</a></div>
            		<div class="flex-stretch"></div>
            		<div class="flex-none"><div class="form-control"> $delete</div></div>
            		<div class="flex-none"><input class="form-button" type="submit" value="Save"></div>
            	</div>
            </nav>

            <div class="card">
                <div class="grid gap">
                    <div class="col-xs-12 col-md-8">
                        <div class="form-label">
                            $addoredit Product
                        </div>
                        <h2>$o->title</h2>
                    </div>
                </div>
            </div>

            <div class="grid gap">
                <div class="col-xs-12 col-md-8">$display</div>
                <aside class="col-xs-12 col-md-4">$sidebar</aside>
            </div>
        </form>

HTML;

    echo $form;

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <title>Product Admin Page</title>

    <?php include "../sections/meta.php"; ?>

</head>

<body>

    <header>

        <div class="container display-flex">

            <div class="flex-none">
                <h1>Product Admin</h1>
            </div>

            <div class="flex-stretch"></div>

            <nav class="nav nav-flex flex-none">

                <ul>

                    <li>
                        <a href="<?= $_SERVER['PHP_SELF'] ?>">
                            Product List
                        </a>
                    </li>

                    <li>
                        <a href="<?= $_SERVER['PHP_SELF'] ?>?id=new">
                            Add New Product
                        </a>
                    </li>

                </ul>

            </nav>

        </div>

    </header>


    <div class="container">

        <?php

        if (isset($_GET['id'])) {

            showProductPage(
                $_GET['id'] == "new" ?
                    $empty_product :
                    makeQuery(makeConn(), "SELECT * FROM `products` WHERE `id`=".(int)$_GET['id'])[0]
            );

        } else {

        ?>

            <h2>Product List</h2>

            <?php

            $result = makeQuery(makeConn(), "SELECT * FROM `products` ORDER BY `date_created` DESC");

            echo array_reduce($result, 'productListItem', '');

            ?>

        <?php } ?>

    </div>

</body>

</html>
