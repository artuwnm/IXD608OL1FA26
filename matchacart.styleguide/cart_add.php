<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include_once "admin/function.php";

$isFetch = ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'fetch';

function cartReply($success, $message, $id, $isFetch) {
	if ($isFetch) {
		header('Content-Type: application/json');
		echo json_encode([
			'success'   => $success,
			'message'   => $message,
			'cartCount' => cartCount(),
		]);
	} elseif ($success) {
		header("Location: cart-checkout.php?added=$id");
	} else {
		header("Location: " . ($id ? "product_item.php?id=$id" : "product_list.php"));
	}
	exit;
}

$id        = intval($_POST['id'] ?? 0);
$amount    = max(1, intval($_POST['quantity'] ?? 1));
$packaging = trim($_POST['packaging'] ?? '');

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || $id < 1) {
	cartReply(false, 'No product selected.', 0, $isFetch);
}

$found = makeQuery(makeConn(), "SELECT `id` FROM `products` WHERE `id` = $id");
if (empty($found)) {
	cartReply(false, 'That product no longer exists.', $id, $isFetch);
}

addToCart($id, $amount, $packaging);
cartReply(true, 'Added to bag.', $id, $isFetch);