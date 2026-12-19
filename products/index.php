<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/connection.php';
require_once __DIR__ . '/../includes/functions.php';

$products = [];
$dbError = "";
$conn = null;

try {
    $conn = getDatabase();
    $sql = "SELECT pro_id, category_id, pro_name, decription, price, quantity, STATUS, created_at, updated_at
            FROM products
            ORDER BY pro_id ASC";
    $result = mysqli_query($conn, $sql);
    if ($result) {
        while ($r = mysqli_fetch_assoc($result)) {
            $products[] = $r;
        }
        mysqli_free_result($result);
    }
} catch (Throwable $e) {
    error_log($e->getMessage());
    $dbError = "Could not load products from the database.";
} finally {
    if ($conn instanceof mysqli) {
        mysqli_close($conn);
    }
}
?>

<?php include __DIR__ . '/../includes/header.php'; ?>

<?php include __DIR__ . '/../includes/navbar.php'; ?>

<div class="d-flex">

    <?php include __DIR__ . '/../includes/sidebar.php'; ?>

    <main class="flex-grow-1 p-4">

    <div class="d-flex justify-content-between align-items-center">
        <h1 class="fw-bold">Product List</h1>

        <a href="/inventory_management/products/create.php"
           class="btn btn-primary">
            + Add New Product
        </a>
    </div>

    <?php if (isset($_GET['updated']) && $_GET['updated'] === '1'): ?>
        <div class="alert alert-success mt-3" role="alert">
            Product updated successfully.
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['deleted']) && $_GET['deleted'] === '1'): ?>
        <div class="alert alert-success mt-3" role="alert">
            Product deleted successfully.
        </div>
    <?php endif; ?>

    <?php if (!empty($dbError)): ?>
        <div class="alert alert-danger mt-3" role="alert">
            <?php echo htmlspecialchars($dbError, ENT_QUOTES, 'UTF-8'); ?>
        </div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-bordered text-center mt-3 align-middle">

            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Product Name</th>
                    <th>Category ID</th>
                    <th>Description</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Status</th>
                    <th>Created At</th>
                    <th>Updated At</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                <?php if (empty($products)): ?>
                    <tr>
                        <td colspan="10" class="text-muted py-4">
                            No products found.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($products as $index => $product): ?>
                        <?php
                            $proId       = (int) ($product['pro_id'] ?? 0);
                            $statusRaw   = (string) ($product['STATUS'] ?? $product['status'] ?? '');
                            $isActive    = strtolower($statusRaw) === 'active';
                            $createdAt   = !empty($product['created_at']) ? date('d M Y', strtotime((string) $product['created_at'])) : '-';
                            $updatedAt   = !empty($product['updated_at']) ? date('d M Y', strtotime((string) $product['updated_at'])) : '-';
                        ?>
                        <tr>
                            <td><?php echo $index + 1; ?></td>
                            <td><?php echo htmlspecialchars((string) ($product['pro_name'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo htmlspecialchars((string) ($product['category_id'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo htmlspecialchars((string) ($product['decription'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
                            <td>$<?php echo number_format((float) ($product['price'] ?? 0), 2); ?></td>
                            <td><?php echo (int) ($product['quantity'] ?? 0); ?></td>
                            <td>
                                <span class="badge <?php echo $isActive ? 'bg-success' : 'bg-secondary'; ?>">
                                    <?php echo htmlspecialchars($statusRaw !== '' ? $statusRaw : 'Unknown', ENT_QUOTES, 'UTF-8'); ?>
                                </span>
                            </td>
                            <td><?php echo htmlspecialchars($createdAt, ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo htmlspecialchars($updatedAt, ENT_QUOTES, 'UTF-8'); ?></td>
                            <td>
                                <a href="/inventory_management/products/update.php?pro_id=<?php echo $proId; ?>"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <form action="/inventory_management/products/delete.php"
                                      method="post"
                                      class="d-inline"
                                      onsubmit="return confirm('Delete this product?');">
                                    <input type="hidden" name="pro_id" value="<?php echo $proId; ?>">
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>

        </table>
    </div>

</main>
</div>