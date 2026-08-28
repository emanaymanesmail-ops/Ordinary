<?php 
session_start();

   // if(isset($_SESSION['auth'])){
     //   header("location:login.php");
     //   die();
  //  }
 ?>
 <?php include 'inc/header.php'; ?>
<?php include 'inc/nav.php'; ?>
<div class="container mt-5">
    <div class="row justify-content-center">
     <div class="col-md-6">
    <h2 class="text-center mb-4">Login</h2>
    <form action="handlers/handelLogin.php" method="POST">
      <div class="mb-3">
     <label for="email" class="form-label">Your Email</label>
  <input type="email" name="email" id="email" class="form-control" />
    </div>
     <div class="mb-3">
     <label for="password" class="form-label">Password</label>
    <input type="password" name="password" id="password" class="form-control" />
         </div>
        <div class="d-grid gap-2">
         <button type="submit" class="btn btn-primary btn-lg">LOGIN</button>
     </div>
    </form>
        </div>
    </div>
</div>

<?php include 'inc/footer.php'; ?>