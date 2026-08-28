<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include('inc/header.php');
include('inc/nav.php');
if(isset($_GET['action']) && $_GET['action'] == 'delete'){
    $index = $_GET['id'];
    if(isset($_SESSION['cart'][$index])){
        unset($_SESSION['cart'][$index]);
        $_SESSION['cart'] = array_values($_SESSION['cart']);
    }
    header('Location: cart.php');
    exit();
}
?>

<div class="container my-5">
<h2 class="mb-4 fw-bold">Shopping Cart</h2>

<?php if (!empty($_SESSION['cart'])): ?>
 <div class="table-responsive">
    <table class="table table-bordered align-middle text-center">
      <thead class="table-dark">
       <tr>
    <th>Image</th>
     <th>Product Name</th>
     <th>Price</th>
     <th>Delete</th>
  </tr>
    </thead>
        <tbody>
       <?php 
      $total = 0;
     foreach ($_SESSION['cart'] as $index => $item): 
    $total += $item['price']; ?>
       <tr>
   <td><img src="<?php echo $item['image_url']; ?>" style="width: 60px; height: 60px; object-fit: cover;" class="rounded"></td>
  <td><?php echo $item['product_name']; ?></td>
     <td><?php echo $item['price']; ?> EGP</td>
     <td><a href="cart.php?action=delete&id=<?php echo $index; ?>" class="btn btn-danger btn-sm">Delete</a></td>
    </tr>
     <?php endforeach; ?>
    </tbody>
     </table>
     </div>   
     <div class="d-flex justify-content-between align-items-center mt-4">
    <h4>Total: <span class="text-success fw-bold"><?php echo $total; ?> EGP</span></h4>
     <a href="product.php" class="btn btn-outline-secondary">Continue Shopping</a>
     <div class="card p-4 mt-4 shadow-sm">
    <h4 class="mb-3">Checkout Details</h4>
    <form action="checkout.php" method="POST">
        <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" name="name" class="form-label form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Phone Number</label>
            <input type="text" name="phone" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Address</label>
            <textarea name="address" class="form-control" rows="2" required></textarea>
        </div>
        <input type="hidden" name="total" value="<?php echo $total; ?>">
        <button type="submit" class="btn btn-success w-100 py-2"> Checkout</button>
    </form>
</div>
        </div>
    <?php else: ?>
 <div class="alert alert-warning text-center">
 <a href="product.php" class="alert-link">Go back to products</a>
        </div>
    <?php endif; ?>
</div>
<?php include('inc/footer.php'); ?>