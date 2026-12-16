<?php

include "../lib/php/functions.php";

$empty_product = (object)[
    "id" => "",
    "sku" => "",
    "handle" => "",
    "url" => "",
    "title" => "",
    "description" => "",
    "instructions" => "",
    "category" => "",
    "collection" => "",
    "tags" => "",
    "size" => "",
    "price" => "",
    "compare_at_price" => "",
    "status" => "draft",
    "is_featured" => 0,
    "badge" => "",
    "thumb_image_url" => "",
    "images" => "",
    "seo_title" => "",
    "meta_description" => ""
];

$demo_product = (object)[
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
    "price" => "28.00",
    "compare_at_price" => "32.00",
    "status" => "draft",
    "is_featured" => "0",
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
                (int)$_GET['id']
            ]);
            header("location:{$_SERVER['PHP_SELF']}?id=" . (int)$_GET['id']);
            exit;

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
            exit;

        case 'delete':
            // delete only runs from the Delete form (POST), never from a plain link
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                header("location:{$_SERVER['PHP_SELF']}");
                exit;
            }
            $statement = $conn->prepare("DELETE FROM `products` WHERE id=?");
            $statement->execute([(int)$_GET['id']]);
            header("location:{$_SERVER['PHP_SELF']}");
            exit;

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

    // "new" stays a word; anything else is forced to a number
    $id = $_GET['id'] == "new" ? "new" : (int)$_GET['id'];

    // escape every field once, so quotes in a title can't break the form
    $o = (object)array_map(fn($v) => htmlspecialchars((string)$v, ENT_QUOTES), (array)$o);

    $is_new  = $id === "new";
    $is_demo = $is_new && ($_GET['demo'] ?? '') === "1";

    $addoredit      = $is_new ? "Add" : "Edit";
    $createorupdate = $is_new ? "create" : "update";
    $save_label     = $is_new ? "Create product" : "Save changes";
    $heading        = $is_new ? ($o->title !== "" ? $o->title : "New product") : $o->title;

    $statuschecked   = $o->status == "active" ? "checked" : "";
    $featuredchecked = $o->is_featured == 1 ? "checked" : "";
    $badge_value     = $o->badge;

    // top bar: sample data (new) / view (edit)
    $sample_item = "";
    if ($is_new) {
        $sample_link = $is_demo
            ? "<a href='{$_SERVER['PHP_SELF']}?id=new'>Clear sample data</a>"
            : "<a href='{$_SERVER['PHP_SELF']}?id=new&amp;demo=1'>Load sample data</a>";
        $sample_item = "<li>$sample_link</li>";
    }

    $site_root = dirname(dirname($_SERVER['PHP_SELF']));   // /csilva20/wnm608/silva.carina

    $view_item = $is_new ? "" :
        "<li><a href='$site_root/product_item.php?id=$id' target='_blank' rel='noopener'>View product</a></li>";

    $banner = $is_demo
        ? "<div class='card medium'><small>Sample data loaded. This product has not been saved.</small></div>"
        : "";

    $thumb = $o->thumb_image_url !== ""
        ? "<img src='img/$o->thumb_image_url' alt='$o->title'>"
        : "<small class='form-text-helper'>No thumbnail yet</small>";

    $url_value = $o->handle !== "" ? "https://curlsandcoil.com/products/$o->handle" : "";

    $images = array_reduce(explode(",", $o->images), function($r, $img) {
        $img = trim($img);
        if ($img == "") return $r;
        return $r. "<img src='img/$img'>";
    }, "");

    // delete lives in its own card, away from Save (only when editing)
    $danger = "";
    if (!$is_new) {
        $danger = <<<HTML

            <div class="card">
                <h4>Delete product</h4>
                <p class="form-text-invaild">This permanently removes the product from your store.</p>
                <button type="submit" form="delete-form" class="form-button"
                    onclick="return confirm('Delete this product? This cannot be undone.')">Delete product</button>
            </div>

HTML;
    }

    $display = <<<HTML

        <div class="card">
            <h4>Product Information</h4>
            <div class="form-control">
                <label class="form-label" for="product-title">Title</label>
                <input class="form-input" name="product-title" id="product-title" type="text" value="$o->title" placeholder="e.g. Bounce | Volumizing Mousse">
            </div>
            <div class="form-control">
                <label class="form-label" for="product-description">Description</label>
                <textarea class="form-input" id="product-description" name="product-description" placeholder="Describe the formula, benefits and key ingredients.">$o->description</textarea>
            </div>
        </div>


        <div class="card">
            <h4>Media</h4>
            <div class="grid gap">

                <div class="col-xs-12 col-md-5">

                    <div class="form-control">
                        <label class="form-label" for="product-thumb_image_url">Thumbnail file name</label>
                        <input class="form-input small" name="product-thumb_image_url" id="product-thumb_image_url" type="text" value="$o->thumb_image_url" placeholder="product-thumbnail.png">
                    </div>

                    <div class="form-control">
                        <label class="form-label">Thumbnail Image</label>
                        <div class="admin-media-images">
                            $thumb
                        </div>
                    </div>

                </div>

                <div class="col-xs-12 col-md-7">

                    <div class="form-control">
                        <label class="form-label" for="product-images">Supporting Images Urls</label>
                        <input class="form-input small" name="product-images" id="product-images" type="text" value="$o->images" placeholder="image-01.png,image-02.png,image-03.png">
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
                        <input class="form-input " name="product-price" id="product-price" type="text" value="$o->price" placeholder="0.00">
                    </div>
                </div>

                <div class="col-xs-12 col-md-6">

                    <div class="form-control">
                        <label class="form-label" for="product-compare_at_price">Compare-at Price</label>
                        <input class="form-input " name="product-compare_at_price" id="product-compare_at_price" type="text" value="$o->compare_at_price" placeholder="Optional original price">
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
                        <input class="form-input " name="product-sku" id="product-sku" type="text" value="$o->sku" placeholder="CC-SHP-000">
                    </div>

                </div>

                <div class="col-xs-12 col-md-6">

                    <div class="form-control">
                        <label class="form-label" for="product-size">Size</label>
                        <input class="form-input " name="product-size" id="product-size" type="text" value="$o->size" placeholder="e.g. 8 oz">
                    </div>

                </div>

            </div>

            <div class="form-control">
                <label class="form-label" for="product-instructions">Instructions</label>
                <textarea class="form-input" name="product-instructions"
                    id="product-instructions" placeholder="How should this product be used?">$o->instructions</textarea>
            </div>

        </div>


        <!-- Search Engine Listing -->

        <div class="card">

            <h4>Search Engine Listing</h4>

            <div class="form-control">
                <label class="form-label" for="product-seo_title">SEO Title</label>
                <input class="form-input " name="product-seo_title" id="product-seo_title" type="text" value="$o->seo_title" placeholder="Product name | Clay &amp; Coil">
            </div>

            <div class="form-control">
                <label class="form-label" for="product-meta_description">Meta Description</label>

                <textarea class="form-input" id="product-meta_description" name="product-meta_description" placeholder="Briefly describe the product for search engines.">$o->meta_description</textarea>
            </div>

            <hr>

            <div class="form-control">
                <label class="form-label" for="product-handle"> Product Handle</label>
                <input class="form-input " name="product-handle" id="product-handle" type="text" value="$o->handle" placeholder="product-name">
            </div>

            <div class="form-control">
                <label class="form-label" for="product-url">URL</label>
                <div>$o->url</div>
                <input class="form-input " name="product-url" id="product-url" type="text" value="$url_value" placeholder="Filled in from the handle">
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
                <input class="form-input small" name="product-category" id="product-category" type="text" value="$o->category" placeholder="e.g. Mousse">
            </div>

            <div class="form-control">
                <label class="form-label" for="product-collection">Collection</label>
                <input class="form-input small" name="product-collection" id="product-collection" type="text" value="$o->collection" placeholder="e.g. Shape / Define every coil.">
            </div>

            <div class="form-control">
                <label class="form-label" for="product-tags">Tags</label>
                <input class="form-input"
                    name="product-tags"
                    id="product-tags"
                    type="text"
                    value="$o->tags"
                    placeholder="volume, curl-definition, silicone-free">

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
                <label class="form-label" for="product-badge"> Custom badge</label>
                <input class="form-input" name="product-badge" id="product-badge" type="text" value="$badge_value" placeholder="e.g. New Arrival" maxlength="32">
                <small>Leave blank to hide the badge.</small>
            </div>
        </div>

HTML;


    $form = <<<HTML

        <form method="post" action="{$_SERVER['PHP_SELF']}?id=$id&amp;action=$createorupdate">

            <nav class="card">
                <div class="display-flex flex-align-center">
                    <div class="flex-none"><a href="{$_SERVER['PHP_SELF']}">&larr; Back</a></div>
                    <div class="flex-stretch"></div>
                    <div class="nav nav-flex flex-none"><ul>$sample_item $view_item</ul></div>
                    <div class="flex-none"><input class="form-button" type="submit" value="$save_label"></div>
                </div>
            </nav>

            $banner

            <div class="card">
                <div class="grid gap">
                    <div class="col-xs-12 col-md-8">
                        <div class="form-label">
                            $addoredit Product
                        </div>
                        <h2>$heading</h2>
                    </div>
                </div>
            </div>

            <div class="grid gap">
                <div class="col-xs-12 col-md-8">$display</div>
                <aside class="col-xs-12 col-md-4">$sidebar</aside>
            </div>

            $danger

        </form>

        <form id="delete-form" method="post" action="{$_SERVER['PHP_SELF']}?id=$id&amp;action=delete"></form>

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

            if ($_GET['id'] == "new") {

                showProductPage(
                    ($_GET['demo'] ?? '') === "1" ? $demo_product : $empty_product
                );

            } else {

                $result = makeQuery(makeConn(), "SELECT * FROM `products` WHERE `id`=".(int)$_GET['id']);

                if ($result) {
                    showProductPage($result[0]);
                } else {
                    echo "<div class='card'><h3>Product not found.</h3>
                          <a href='{$_SERVER['PHP_SELF']}'>Back to product list</a></div>";
                }
            }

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