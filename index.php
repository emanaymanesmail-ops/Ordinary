<?php include 'inc/header.php'; ?>
<?php include 'inc/nav.php'; ?>

<?php
	$data_path = "./database/products.json";
	$json_data = file_get_contents($data_path);
	$products = json_decode($json_data, true);
?>
<div class="container-fluid p-0 mt-2">
<video autoplay muted loop playsinline class="rounded shadow w-100" style="height: 500px; object-fit: cover;">
    <source src="assets/videos/video.mp4" type="video/mp4">
</video>
</div>
<div class="container-fluid  my-4 text-center">
    <h3 class="fw-bold text-dark">All Moisturizer Products</h3>
    <hr class="w-25 mx-auto" style="margin-left: auto; margin-right: auto;">
    </div>
<div class="container-fluid px-3 my-5">
<div class="row row-cols-1 row cols-md-3 row-cols-lg-5 g-4">
  <?php if (!empty($products)): ?>
    <?php foreach ($products as $product): ?><div class="col-auto">
     <div class="card shadow-sm border h-100 position-relative" style="width: 16rem; background-color: #ffffff;">                   
      <?php if (!empty($product['is_sale'])): ?>
     <span class="badge bg-danger position-absolute top-0 start-0 m-2 px-2 py-1">Sale</span>
     <?php endif; ?>
      <img src="<?php echo $product['image_url']; ?>" class="card-img-top" alt="Product" style="height: 200px; object-fit: cover;">         
     <div class="card-body d-flex flex-column">
<h5 class="card-title"><?php echo $product['product_name']; ?></h5>
 <p class="card-text text-muted flex-grow-1"><?php echo $product['description']; ?></p>           
 <div class="mb-3">
 <?php if (!empty($product['old_price'])): ?>
           <span class="text-muted text-decoration-line-through me-2"><?php echo $product['old_price']; ?> EGP</span>
   <?php endif; ?>
   <span class="fw-bold text-success"><?php echo $product['price']; ?> EGP</span>
 </div>
                            
 <div class="d-flex justify-content-between">
   <a href="#" class="card-link btn btn-sm btn-outline-dark">View</a>
       <a href="#" class="card-link btn btn-sm btn-dark">Add to Cart</a>
             </div>
        </div>
   </div>
</div>
 <?php endforeach; ?>
<?php else: ?>
    <p class="text-center">No products found.</p>
  <?php endif; ?>
    </div>
</div>

<footer style="background-color: #000000; color: white;" class="text-center py-3 mt-5">
    <p class="mb-0">copyright 2026, made by eman</p>
</footer>

<?php include 'inc/footer.php'; ?>