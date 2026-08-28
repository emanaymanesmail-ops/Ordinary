<?php 
session_start(); 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$product_name = sanitize_input($_POST['product_name']);
	$price = sanitize_input($_POST['price']);
	$stock_quantity = sanitize_input($_POST['stock_quantity']);
	$image = sanitize_input($_POST['image_url']);
	$image = filter_var($image, FILTER_VALIDATE_URL);
	$description = sanitize_input($_POST['description']);
	$status = sanitize_input($_POST['status']);
	$product = [ 
		'product_name' => $product_name,
		'price' => $price,
		'stock_quantity' => $stock_quantity,
		'image_url' => $image,
		'description' => $description,
		'status' => $status
	];

	$data_path = "../database/products.json";
	$json_data = file_get_contents($data_path);

	$products = json_decode($json_data, true);

	$products[] = $product;

	$json_string = json_encode($products,JSON_PRETTY_PRINT);
	
	$res_store = file_put_contents($data_path,$json_string);

	if($res_store)
	{
		$_SESSION['success'] = "Product created successfully.";
		
		header("Location: ../product-create.php");
		exit();
	}else{

		$_SESSION['error'] = "Failed to create product. Please try again.";
		header("Location: ../product-create.php");
		exit();

    }

}else{
	die('Form submission is not implemented yet.');
}
	
function sanitize_input($data) {
	$data = trim($data);
	$data = htmlspecialchars($data);
	return $data;
}