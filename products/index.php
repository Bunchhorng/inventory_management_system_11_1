
<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/connection.php';
require_once __DIR__ . '/../includes/functions.php';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$products = [];
$error = '';

try {
    $conn = getDatabase();

    $sql = "SELECT
                p.pro_id,
                p.category_id,
                p.pro_name,
                p.image,
                p.decription,
                p.price,
                p.quantity,
                p.STATUS,
                p.created_at,
                p.updated_at,
                c.category_name
            FROM products p
            LEFT JOIN categories c
                ON c.category_id = p.category_id
            ORDER BY p.pro_id DESC";

    $result = mysqli_query($conn, $sql);

    $products = mysqli_fetch_all($result, MYSQLI_ASSOC);

    mysqli_free_result($result);
    mysqli_close($conn);

} catch (mysqli_sql_exception $e) {
    error_log($e->getMessage());
    $error = 'Unable to load products. Please try again.';
}
?>

<?php include __DIR__ . '/../includes/header.php'; ?>
<?php include __DIR__ . '/../includes/navbar.php'; ?>

<style>
    .product-card {
        border: none;
        border-radius: 12px;
        overflow: hidden;
        transition: all 0.25s ease;
        height: 100%;
    }

    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.10) !important;
    }

    .product-image-wrapper {
        height: 210px;
        background: #f8f9fa;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        position: relative;
    }

    .product-image {
        width: 100%;
        height: 100%;
        object-fit: contain;
        padding: 12px;
        transition: transform 0.3s ease;
    }

    .product-card:hover .product-image {
        transform: scale(1.05);
    }

    .no-image {
        color: #adb5bd;
        font-size: 55px;
    }

    .product-name {
        font-size: 18px;
        font-weight: 700;
        color: #212529;
        margin-bottom: 8px;
    }

    .product-description {
        color: #6c757d;
        font-size: 14px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        min-height: 40px;
    }

    .product-price {
        font-size: 21px;
        font-weight: 700;
        color: #0d6efd;
    }

    .product-info {
        font-size: 13px;
        color: #6c757d;
    }

    .product-card .card-footer {
        background: white;
        border-top: 1px solid #f1f1f1;
        padding: 15px;
    }

    .product-category {
        font-size: 12px;
        font-weight: 600;
    }
</style>

<div class="d-flex">

    <?php include __DIR__ . '/../includes/sidebar.php'; ?>

    <main class="flex-grow-1 p-4">

        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>
                <h2 class="fw-bold mb-1">Product List</h2>
                <p class="text-muted mb-0">
                    Manage and view all your products.
                </p>
            </div>

            <a href="/inventory_management/products/create.php"
               class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i>
                Add New Product
            </a>

        </div>

        <!-- Messages -->
        <?php if (isset($_GET['created'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                Product created successfully.
                <button type="button" class="btn-close"
                        data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['updated'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                Product updated successfully.
                <button type="button" class="btn-close"
                        data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['deleted'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                Product deleted successfully.
                <button type="button" class="btn-close"
                        data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if ($error !== ''): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <!-- Product Count -->
        <div class="mb-3">
            <span class="text-muted">
                Total Products:
                <strong><?= count($products) ?></strong>
            </span>
        </div>

        <!-- Product Cards -->
        <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4">

            <?php if (empty($products) && $error === ''): ?>

                <div class="col-12">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center py-5">

                            <i class="bi bi-box-seam display-3 text-muted"></i>

                            <h5 class="mt-3">No Products Found</h5>

                            <p class="text-muted">
                                Start by adding your first product.
                            </p>

                            <a href="/inventory_management/products/create.php"
                               class="btn btn-primary">
                                Add New Product
                            </a>

                        </div>
                    </div>
                </div>

            <?php endif; ?>

            <?php foreach ($products as $product): ?>

                <?php
                    $status = strtolower($product['STATUS'] ?? '');
                    $image = $product['image'] ?? '';
                ?>

                <div class="col">

                    <div class="card product-card shadow-sm">

                        <!-- Product Image -->
                        <div class="product-image-wrapper">

                            <?php if (!empty($image)): ?>

                                <img
                                    src="/inventory_management/uploads/products/<?= rawurlencode($image) ?>"
                                    alt="<?= htmlspecialchars($product['pro_name'], ENT_QUOTES, 'UTF-8') ?>"
                                    class="product-image"
                                >

                            <?php else: ?>

                                <i class="bi bi-image no-image"></i>

                            <?php endif; ?>

                            <!-- Status Badge -->
                            <span class="badge <?= $status === 'active' ? 'bg-success' : 'bg-secondary' ?> position-absolute top-0 end-0 m-3">
                                <?= htmlspecialchars(ucfirst($status), ENT_QUOTES, 'UTF-8') ?>
                            </span>

                        </div>

                        <!-- Card Body -->
                        <div class="card-body p-3">

                            <!-- Category -->
                            <div class="mb-2">
                                <span class="badge bg-primary-subtle text-primary product-category">
                                    <?= htmlspecialchars(
                                        $product['category_name'] ?: 'Uncategorized',
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>
                                </span>
                            </div>

                            <!-- Product Name -->
                            <h5 class="product-name">
                                <?= htmlspecialchars(
                                    $product['pro_name'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>
                            </h5>

                            <!-- Description -->
                            <p class="product-description">
                                <?= htmlspecialchars(
                                    $product['decription'] ?? 'No description available.',
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>
                            </p>

                            <hr>

                            <!-- Price and Quantity -->
                            <div class="d-flex justify-content-between align-items-center">

                                <div>
                                    <small class="product-info d-block">
                                        Price
                                    </small>

                                    <div class="product-price">
                                        $<?= number_format((float) $product['price'], 2) ?>
                                    </div>
                                </div>

                                <div class="text-end">
                                    <small class="product-info d-block">
                                        Quantity
                                    </small>

                                    <h5 class="fw-bold mb-0">
                                        <?= (int) $product['quantity'] ?>
                                        <small class="text-muted fs-6">pcs</small>
                                    </h5>
                                </div>

                            </div>

                            <hr>

                            <!-- Product Dates -->
                            <div class="product-info">

                                <div class="d-flex justify-content-between mb-1">
                                    <span>Product ID</span>
                                    <strong>
                                        #<?= (int) $product['pro_id'] ?>
                                    </strong>
                                </div>

                                <div class="d-flex justify-content-between">
                                    <span>Created</span>
                                    <span>
                                        <?= htmlspecialchars(
                                            $product['created_at'] ?? '-',
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>
                                    </span>
                                </div>

                            </div>

                        </div>

                        <!-- Card Footer -->
                        <div class="card-footer">

                            <a
                                href="/inventory_management/products/update.php?pro_id=<?= (int) $product['pro_id'] ?>"
                                class="btn btn-warning w-100"
                            >
                                <i class="bi bi-pencil-square me-1"></i>
                                Edit Product
                            </a>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    </main>

</div>
