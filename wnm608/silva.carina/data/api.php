<?php

include_once "../lib/php/functions.php";

$output = [];

$data = json_decode(file_get_contents("php://input"));

switch($data->type) {

	case "products_all":
		$output['result'] = makeQuery(makeConn(),"SELECT *
			FROM `products`
			ORDER BY `date_created` DESC
			LIMIT 12");
		break;

	case "product_search":
		$s = addslashes($data->search);
		$output['result'] = makeQuery(makeConn(),"SELECT *
			FROM `products`
			WHERE
				`title` LIKE '%$s%' OR
				`description` LIKE '%$s%' OR
				`category` LIKE '%$s%' OR
				`tags` LIKE '%$s%'
			ORDER BY `date_created` DESC
			LIMIT 12");
		break;

	case "product_filter":
		$v = addslashes($data->value);
		$output['result'] = makeQuery(makeConn(),"SELECT *
			FROM `products`
			WHERE `$data->column` LIKE '$v%'
			ORDER BY `date_created` DESC
			LIMIT 12");
		break;

	case "product_sort":
		$output['result'] = makeQuery(makeConn(),"SELECT *
			FROM `products`
			ORDER BY `$data->column` $data->dir
			LIMIT 12");
		break;

	default: $output['error'] = "No Valid Type";
}

echo json_encode($output,JSON_NUMERIC_CHECK|JSON_UNESCAPED_UNICODE);