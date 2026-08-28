<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_index = $_POST['product_index'];
  $data_path = "database/products.json";
 if (file_exists($data_path)) {
 $json_data = file_get_contents($data_path);
  $products = json_decode($json_data, true);
 if (isset($products[$product_index])) {
     if (!isset($_SESSION['cart'])) {
      $_SESSION['cart'] = [];
     }
 $_SESSION['cart'][] = $products[$product_index];
        }
    }
}

header("Location: product.php");
exit();
?>