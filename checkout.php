<?php 
session_start();

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $total = $_POST['total'];
    
    $order_data =[
        'customer_name' => $name,
        'phone' => $phone,
        'address' => $address,
        'total' => $total,
        'items' => $_SESSION['cart'] ?? [],
        'date' => date('Y-m-d H:i:s')
    ];
    
    $json_order = json_encode($order_data, JSON_UNESCAPED_UNICODE);
    file_put_contents('orders.json', $json_order . PHP_EOL, FILE_APPEND);
    
    unset($_SESSION['cart']);
    
    include('inc/header.php');
    include('inc/nav.php');
?>
<div class="container my-5 text-center">
    <div class="alert alert-success p-5 rounded shadow-sm">
        <h2 class="fw-bold mb-3">Order Placed Successfully, <?php echo htmlspecialchars($name);?></h2>
        <p class="text-muted mp-4">Thank you for your purchase. We have received your order and will contact you soon.</p>
        <a href="product.php" class="btn btn-primary px-4">Back to products</a>
    </div>
</div>
<?php
    include('inc/footer.php');
} else {
    header('Location: cart.php');
    exit();
}
?>