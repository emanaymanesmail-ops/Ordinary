<?php include 'inc/header.php'; ?>
<?php
if (isset($_SESSION['auth'])) {
  header("location:login.php");
  die();
}
?>
<?php include 'inc/nav.php'; ?>

<section class="vh-100" style="background-color: #eee;">
  <div class="container h-100">
    <div class="row d-flex justify-content-center align-items-center h-100">
      <div class="col-lg-12 col-xl-11">
        <div class="card text-black" style="border-radius: 25px;">
          <div class="card-body p-md-5">
            <div class="row justify-content-center">
              <div class="col-md-10 col-lg-6 col-xl-6">
                <p class="text-center h1 fw-bold mb-5 mx-1 mx-md-4 mt-4">Sign up</p>
                <?php
                if (isset($_SESSION['errors'])): ?>
                  <?php foreach ($_SESSION['errors'] as $error):  ?>
                    <div class="alert alert-danger text-center">
                      <?php echo $error;    ?>
                    </div>
                <?php
                  endforeach;
                  unset($_SESSION['errors']);
                endif;

                ?>
                <form action="handlers/handelRegister.php" method="POST" class="mx-1 mx-md-4">
                  <div class="d-flex flex-row align-items-center mb-4">
                    <label class="form-label" for="form3Example1c">Your Name</label>
                    <i class="fas fa-user fa-lg me-3 fa-fw"></i>
                    <div data-mdb-input-init class="form-outline flex-fill mb-0">
                      <input type="text" name="name" id="form3Example1c" class="form-control" />
                    </div>
                  </div>
                  <div class="d-flex flex-row align-items-center mb-4">
                    <label class="form-label" for="form3Example3c">Your Email</label>
                    <i class="fas fa-envelope fa-lg me-3 fa-fw"></i>
                    <div data-mdb-input-init class="form-outline flex-fill mb-0">
                      <input type="email" name="email" id="form3Example3c" class="form-control" />
                    </div>
                  </div>
                  <div class="d-flex flex-row align-items-center mb-4">
                    <label class="form-label" for="form3Example3c">Password</label>
                    <i class="fas fa-lock fa-lg me-3 fa-fw"></i>
                    <div data-mdb-input-init class="form-outline flex-fill mb-0">
                      <input type="password" name="password" id="form3Example4c" class="form-control" />
                    </div>
                  </div>

                  <div class="d-flex flex-row align-items-center mb-4">
                    <label class="form-label" for="form3Example4cd">Repeat Password</label>
                    <i class="fas fa-key fa-lg me-3 fa-fw"></i>
                    <div data-mdb-input-init class="form-outline flex-fill mb-0">
                      <input type="password" name="confirm_password" id="form3Example4cd" class="form-control" />
                    </div>
                  </div>
                  <div class="form-check d-flex justify-content-center mb-4">
                    <input class="form-check-input me-2" type="checkbox" name="remember" id="remember" />
                    <label class="form-check-label" for="remember">
                    </label> Remember Me

                  </div>

                  <div class="d-flex justify-content-center mx-4 mb-3 mb-lg-4">
                    <button type="submit" class="btn btn-primary btn-lg">Register</button>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include 'inc/footer.php'; ?>