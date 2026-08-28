<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'inc/header.php'; 
include 'inc/nav.php'; 

$orders = [];
$file_path = 'database/orders.json';
if (file_exists($file_path)) {
    $json_data = file_get_contents($file_path);
    $orders = json_decode($json_data, true);
}
?>

<div class="container my-5">
    <div class="text-center mb-4">
        <h2 class="border p-2 my-2">متابعة طلباتي (My Orders)</h2>
        <p class="text-muted">هنا يمكنك متابعة حالة طلبات منتجات The Ordinary والوقت المتوقع لوصولها إليك.</p>
    </div>

    <div class="row">
        <div class="col-10 mx-auto">
            <div class="table-responsive">
                <table class="table table-bordered table-striped text-center">
                    <thead class="table-dark">
                        <tr>
                            <th>رقم الطلب</th>
                            <th>المنتج</th>
                            <th>السعر</th>
                            <th>حالة الطلب</th>
                            <th>موعد الوصول المتوقع</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($orders)): ?>
                            <?php foreach ($orders as $order): ?>
                                <tr>
                                    <td>#<?= $order['order_id']; ?></td>
                                    <td><?= $order['product_name']; ?></td>
                                    <td><?= $order['price']; ?></td>
                                    <td>
                                        <span class="badge <?= $order['status'] == 'جاري التجهيز' ? 'bg-warning text-dark' : 'bg-success'; ?>">
                                            <?= $order['status']; ?>
                                        </span>
                                    </td>
                                    <td><?= $order['delivery_time']; ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-muted">لا توجد طلبات حالياً.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'inc/footer.php'; ?>