<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/connection.php';
require_once __DIR__ . '/../includes/functions.php';

$products = [];
$dbError = "";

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
    if ($conn instanceof mysqli) {
        mysqli_close($conn);
    }
} catch (Throwable $e) {
    error_log($e->getMessage());
    $dbError = "Could not load products from the database.";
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
                <tr>
                    <td>1</td>
                    <td>iPhone 15 Pro</td>
                    <td>1</td>
                    <td>Apple Smartphone</td>
                    <td>$999.00</td>
                    <td>20</td>
                    <td>
                        <span class="badge bg-success">
                            Active
                        </span>
                    </td>
                    <td>09 Dec 2026</td>
                    <td>09 Dec 2026</td>
                    <td>
                        <a href="/inventory_management/products/update.php?pro_id=1"
                           class="btn btn-warning btn-sm">
                            Edit
                        </a>

                                <button type="button"
                                        class="btn btn-danger btn-sm">
                                    Delete
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>

        </table>
    </div>

</main>
</div>