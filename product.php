<?php 
session_start();
include('inc/header.php');
include('inc/nav.php');

$data_path = "./database/products.json";
$products = [];
if (file_exists($data_path)) {
    $json_data = file_get_contents($data_path);
    $products = json_decode($json_data, true);
}
?>
<div class="container my-5">
    <div class="text-center mb-4">
        <h2 class="fw-bold text-dark">All The Ordinary Products</h2>
        <hr class="w-25 mx-auto">
    </div>

    <div class="row row-cols-1 row-cols-md-3 row-cols-lg-5 g-4">
      <?php if (!empty($products)): ?>
    <?php foreach ($products as $index => $product): ?> 
    <div class="col">
     <div class="card shadow-sm border h-100 position-relative">
     <?php if(!empty($product['is_sale'])): ?>
      <span class="badge bg-danger position-absolute top-0 start-0 m-2">sale</span>
     <?php endif; ?>
                        
    <img src="<?php echo $product['image_url']; ?>" class="card-img-top" style="height: 188px; object-fit: cover;" alt="product Image"> 
                        
     <div class="card-body d-flex flex-column">
     <h5 class="card-title fs-6 fw-bold"><?php echo $product['product_name']; ?></h5>
     <p class="card-text text-muted small flex-grow-1"><?php echo $product['description']; ?></p>  
     <div class="d-flex align-items-center justify-content-between mb-3">
    <span class="text-success fw-bold"><?php echo $product['price']; ?> EGP</span>
  <?php if(!empty($product['old_price'])): ?>
     <span class="text-muted text-decoration-line-through small"><?php echo $product['old_price']; ?> EGP</span>
     <?php endif; ?>
     </div> 
     <form action="add_to_cart.php" method="POST">
 <input type="hidden" name="product_index" value="<?php echo $index; ?>">
  <button type="submit" class="btn btn-dark btn-sm w-100">ADD TO CART</button>
     </form>
   </div>
     </div>
     </div>
 <?php endforeach; ?> 
 <?php else: ?>
<p class="text-center w-100">No products found</p>
  <?php endif; ?>
    </div>
</div>

<footer style="background-color: #050606; color: #fff;" class="text-center py-3 mt-5">
    <p class="mb-0">Copyright 2026, made by Eman</p>
</footer>

<?php include('inc/footer.php'); ?>