<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/connection.php';
require_once __DIR__ . '/../includes/functions.php';
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$error = ''; $categories = [];
try {
    $conn = getDatabase();
    $result = mysqli_query($conn, "SELECT category_id, category_name FROM categories WHERE STATUS = 'active' ORDER BY category_name");
    $categories = mysqli_fetch_all($result, MYSQLI_ASSOC); mysqli_free_result($result);
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $categoryId = filter_input(INPUT_POST, 'category_id', FILTER_VALIDATE_INT);
        $name = trim($_POST['pro_name'] ?? ''); $description = trim($_POST['description'] ?? '');
        $price = filter_input(INPUT_POST, 'price', FILTER_VALIDATE_FLOAT);
        $quantity = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT);
        $status = strtolower(trim($_POST['STATUS'] ?? ''));
        if (!$categoryId || $name === '' || $price === false || $price < 0 || $quantity === false || $quantity < 0 || !in_array($status, ['active', 'inactive'], true)) {
            $error = 'Please provide valid product details.';
        } else {
            $stmt = mysqli_prepare($conn, 'INSERT INTO products (category_id, pro_name, decription, price, quantity, STATUS) VALUES (?, ?, ?, ?, ?, ?)');
            mysqli_stmt_bind_param($stmt, 'issdis', $categoryId, $name, $description, $price, $quantity, $status);
            mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt); mysqli_close($conn);
            header('Location: /inventory_management/products/index.php?created=1'); exit;
        }
    }
    mysqli_close($conn);
} catch (mysqli_sql_exception $e) { error_log($e->getMessage()); $error = 'Unable to create product. Please try again.'; }
?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<?php include __DIR__ . '/../includes/navbar.php'; ?>
<div class="d-flex"><?php include __DIR__ . '/../includes/sidebar.php'; ?><main class="flex-grow-1 p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="fw-bold">Create New Product</h1><a href="/inventory_management/products/index.php"
                class="btn btn-secondary">Back to Product List</a>
        </div>
        <?php if ($error !== ''): ?><div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </div><?php endif; ?>
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <form method="POST">
                    <div class="mb-3"><label class="form-label" for="category_id">Category</label><select
                            class="form-select" id="category_id" name="category_id" required>
                            <option value="" disabled <?= empty($_POST['category_id']) ? 'selected' : '' ?>>Select
                                category</option><?php foreach ($categories as $category): ?><option
                                value="<?= (int) $category['category_id'] ?>"
                                <?= (string) ($_POST['category_id'] ?? '') === (string) $category['category_id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($category['category_name'], ENT_QUOTES, 'UTF-8') ?></option>
                            <?php endforeach; ?>
                        </select></div>
                    <div class="mb-3"><label class="form-label" for="pro_name">Product Name</label><input
                            class="form-control" id="pro_name" name="pro_name" required
                            value="<?= htmlspecialchars($_POST['pro_name'] ?? '', ENT_QUOTES, 'UTF-8') ?>"></div>
                    <div class="mb-3"><label class="form-label" for="description">Description</label><textarea
                            class="form-control" id="description" name="description"
                            rows="3"><?= htmlspecialchars($_POST['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                    </div>
                    <div class="mb-3"><label class="form-label" for="price">Price</label><input type="number" min="0"
                            step="0.01" class="form-control" id="price" name="price" required
                            value="<?= htmlspecialchars($_POST['price'] ?? '', ENT_QUOTES, 'UTF-8') ?>"></div>
                    <div class="mb-3"><label class="form-label" for="quantity">Quantity</label><input type="number"
                            min="0" class="form-control" id="quantity" name="quantity" required
                            value="<?= htmlspecialchars($_POST['quantity'] ?? '', ENT_QUOTES, 'UTF-8') ?>"></div>
                    <div class="mb-4"><label class="form-label" for="STATUS">Status</label><select class="form-select"
                            id="STATUS" name="STATUS" required>
                            <option value="active" <?= ($_POST['STATUS'] ?? 'active') === 'active' ? 'selected' : '' ?>>
                                Active</option>
                            <option value="inactive" <?= ($_POST['STATUS'] ?? '') === 'inactive' ? 'selected' : '' ?>>
                                Inactive</option>
                        </select></div>
                    <div class="d-flex justify-content-end gap-2"><a href="/inventory_management/products/index.php"
                            class="btn btn-secondary">Cancel</a><button class="btn btn-primary">Create Product</button>
                    </div>
                </form>
            </div>
        </div>
    </main>
</div>