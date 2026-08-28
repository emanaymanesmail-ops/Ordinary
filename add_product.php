<?php
session_start();

$success_msg = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = isset($_POST['title']) ? $_POST['title'] : '';
    $price = isset($_POST['price']) ? $_POST['price'] : '';
    $description = isset($_POST['description']) ? $_POST['description'] : '';
    $image_url = isset($_POST['image']) ? $_POST['image'] : '';

    $data_path = "./database/products.json";

    $products = array();
    if (file_exists($data_path)) {
        $json_data = file_get_contents($data_path);
        $decoded = json_decode($json_data, true);
        if (is_array($decoded)) {
            $products = $decoded;
        }
    }

    $new_product = array(
        "product_name" => $title,
        "price" => $price,
        "description" => $description,
        "image_url" => $image_url,
        "is_sale" => false,
        "old_price" => ""
    );

    $products[] = $new_product;

    file_put_contents($data_path, json_encode($products, JSON_PRETTY_PRINT));

    $success_msg = "Product added successfully!";
}

include('inc/header.php');
include('inc/nav.php');
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow p-4">
                <h3 class="mb-4 text-center fw-bold">Add New Product</h3>
                <?php if (!empty($success_msg)): ?>
                    <div class="alert alert-success"><?php echo $success_msg; ?></div>
                <?php endif; ?>
                <form action="" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Product Title</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Price (EGP)</label>
                        <input type="number" name="price" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Product Image URL</label>
                        <input type="text" name="image" class="form-control" placeholder="paste image link here">
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-2">Add Product</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
include('inc/footer.php');
?>