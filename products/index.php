<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/connection.php';
require_once __DIR__ . '/../includes/functions.php';
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$products = []; $error = '';
try {
    $conn = getDatabase();
    $result = mysqli_query($conn, 'SELECT p.pro_id, p.category_id, p.pro_name, p.decription, p.price, p.quantity, p.STATUS, p.created_at, p.updated_at, c.category_name FROM products p LEFT JOIN categories c ON c.category_id = p.category_id ORDER BY p.pro_id DESC');
    $products = mysqli_fetch_all($result, MYSQLI_ASSOC); mysqli_free_result($result); mysqli_close($conn);
} catch (mysqli_sql_exception $e) { error_log($e->getMessage()); $error = 'Unable to load products. Please try again.'; }
?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<?php include __DIR__ . '/../includes/navbar.php'; ?>
<div class="d-flex"><?php include __DIR__ . '/../includes/sidebar.php'; ?><main class="flex-grow-1 p-4">
<div class="d-flex justify-content-between align-items-center"><h1 class="fw-bold">Product List</h1><a href="/inventory_management/products/create.php" class="btn btn-primary">+ Add New Product</a></div>
<?php if (isset($_GET['created'])): ?><div class="alert alert-success mt-3">Product created successfully.</div><?php endif; ?>
<?php if ($error !== ''): ?><div class="alert alert-danger mt-3"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
<div class="table-responsive"><table class="table table-bordered text-center mt-3 align-middle"><thead class="table-light"><tr><th>#</th><th>Product Name</th><th>Category</th><th>Description</th><th>Price</th><th>Quantity</th><th>Status</th><th>Created At</th><th>Updated At</th><th>Action</th></tr></thead><tbody>
<?php if (empty($products) && $error === ''): ?><tr><td colspan="10">No products found.</td></tr><?php endif; ?>
<?php foreach ($products as $index => $product): ?><tr><td><?= $index + 1 ?></td><td><?= htmlspecialchars($product['pro_name'], ENT_QUOTES, 'UTF-8') ?></td><td><?= htmlspecialchars($product['category_name'] ?: ('#' . $product['category_id']), ENT_QUOTES, 'UTF-8') ?></td><td><?= htmlspecialchars($product['decription'] ?? '', ENT_QUOTES, 'UTF-8') ?></td><td><?= number_format((float) $product['price'], 2) ?></td><td><?= (int) $product['quantity'] ?></td><td><span class="badge <?= strtolower($product['STATUS']) === 'active' ? 'bg-success' : 'bg-secondary' ?>"><?= htmlspecialchars(ucfirst($product['STATUS']), ENT_QUOTES, 'UTF-8') ?></span></td><td><?= htmlspecialchars($product['created_at'] ?? '', ENT_QUOTES, 'UTF-8') ?></td><td><?= htmlspecialchars($product['updated_at'] ?? '', ENT_QUOTES, 'UTF-8') ?></td><td><a href="/inventory_management/products/update.php?pro_id=<?= (int) $product['pro_id'] ?>" class="btn btn-warning btn-sm">Edit</a></td></tr><?php endforeach; ?>
</tbody></table></div></main></div>
