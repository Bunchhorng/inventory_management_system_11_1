<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/connection.php';
require_once __DIR__ . '/../includes/functions.php';

$error = "";
$pro_id = filter_input(INPUT_GET, 'pro_id', FILTER_VALIDATE_INT);

if (!$pro_id) {
    $pro_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
}

if (!$pro_id && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $pro_id = filter_input(INPUT_POST, 'pro_id', FILTER_VALIDATE_INT);
}

if (!$pro_id) {
    header("Location: index.php");
    exit;
}

$category_id = "";
$pro_name = "";
$decription = "";
$price = "";
$quantity = "";
$pro_status = "";
$categories = [];

try {
    $conn = getDatabase();

    // Load categories for the dropdown
    $catResult = mysqli_query($conn, "SELECT category_id, category_name FROM categories ORDER BY category_name ASC");
    if ($catResult) {
        while ($catRow = mysqli_fetch_assoc($catResult)) {
            $categories[] = $catRow;
        }
        mysqli_free_result($catResult);
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $category_id = filter_input(INPUT_POST, 'category_id', FILTER_VALIDATE_INT);
        $pro_name = trim($_POST['pro_name'] ?? '');
        $decription = trim($_POST['decription'] ?? '');
        $price = trim($_POST['price'] ?? '');
        $quantity = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT);
        $pro_status = strtolower(trim($_POST['pro_status'] ?? ''));

        $allowed_statuses = ['active', 'inactive'];

        if ($pro_name === '' || $price === '' || $quantity === false || $quantity === null) {
            $error = "Please fill in all required product fields.";
        } elseif (!is_numeric($price) || (float)$price < 0) {
            $error = "Price must be a valid non-negative number.";
        } elseif ($quantity < 0) {
            $error = "Quantity cannot be negative.";
        } elseif (!in_array($pro_status, $allowed_statuses, true)) {
            $error = "Please select a valid product status.";
        } else {
            $priceVal = number_format((float)$price, 2, '.', '');
            $catVal = ($category_id && $category_id > 0) ? (int)$category_id : null;
            $qtyVal = (int)$quantity;
            $pidVal = (int)$pro_id;

            $updateQuery = "UPDATE products
                            SET category_id = ?,
                                pro_name = ?,
                                decription = ?,
                                price = ?,
                                quantity = ?,
                                pro_status = ?,
                                updated_at = NOW()
                            WHERE pro_id = ?
                            LIMIT 1";

            $stmt = mysqli_prepare($conn, $updateQuery);
            if (!$stmt) {
                throw new Exception("Prepare failed: " . mysqli_error($conn));
            }

            mysqli_stmt_bind_param(
                $stmt,
                "isssisi",
                $catVal,
                $pro_name,
                $decription,
                $priceVal,
                $qtyVal,
                $pro_status,
                $pidVal
            );

            if (!mysqli_stmt_execute($stmt)) {
                throw new Exception("Execute failed: " . mysqli_stmt_error($stmt));
            }

            mysqli_stmt_close($stmt);
            mysqli_close($conn);

            header("Location: index.php?updated=1");
            exit;
        }
    } else {
        $selectQuery = "SELECT pro_id, category_id, pro_name, decription, price, quantity, pro_status
                        FROM products
                        WHERE pro_id = ?
                        LIMIT 1";
        $stmt = mysqli_prepare($conn, $selectQuery);
        if (!$stmt) {
            throw new Exception("Prepare failed: " . mysqli_error($conn));
        }

        mysqli_stmt_bind_param($stmt, "i", $pro_id);
        if (!mysqli_stmt_execute($stmt)) {
            throw new Exception("Execute failed: " . mysqli_stmt_error($stmt));
        }

        $result = mysqli_stmt_get_result($stmt);
        $product = $result ? mysqli_fetch_assoc($result) : null;
        mysqli_stmt_close($stmt);

        if (!$product) {
            mysqli_close($conn);
            header("Location: index.php");
            exit;
        }

        $category_id = $product['category_id'] ?? '';
        $pro_name = $product['pro_name'] ?? '';
        $decription = $product['decription'] ?? '';
        $price = $product['price'] ?? '';
        $quantity = $product['quantity'] ?? 0;
        $pro_status = strtolower($product['pro_status'] ?? '');
    }

    if (isset($conn) && $conn instanceof mysqli) {
        mysqli_close($conn);
    }
} catch (Throwable $e) {
    error_log($e->getMessage());
    $error = "Could not load or update product. Please check your table columns.";
}
?>

<?php include __DIR__ . '/../includes/header.php'; ?>

<?php include __DIR__ . '/../includes/navbar.php'; ?>

<div class="d-flex">

    <?php include __DIR__ . '/../includes/sidebar.php'; ?>

    <main class="flex-grow-1 p-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="fw-bold">Update Product</h1>
            <a href="index.php" class="btn btn-secondary">
                Back to Product List
            </a>
        </div>

        <div class="card shadow-sm">
            <div class="card-body p-4">

                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger" role="alert">
                        <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
                    </div>
                <?php endif; ?>

                <form action="" method="POST">
                    <input type="hidden" name="pro_id" value="<?php echo (int)$pro_id; ?>">

                    <!-- Product Name -->
                    <div class="mb-3">
                        <label for="pro_name" class="form-label">
                            Product Name
                        </label>
                        <input
                            type="text"
                            class="form-control"
                            id="pro_name"
                            name="pro_name"
                            value="<?php echo htmlspecialchars((string)$pro_name, ENT_QUOTES, 'UTF-8'); ?>"
                            placeholder="Enter product name"
                            required
                        >
                    </div>

                    <!-- Category -->
                    <div class="mb-3">
                        <label for="category_id" class="form-label">
                            Category
                        </label>
                        <select
                            class="form-select"
                            id="category_id"
                            name="category_id"
                        >
                            <option value="">No category</option>
                            <?php foreach ($categories as $cat): ?>
                                <option
                                    value="<?php echo (int)$cat['category_id']; ?>"
                                    <?php echo ((string)$category_id === (string)$cat['category_id']) ? 'selected' : ''; ?>
                                >
                                    <?php echo htmlspecialchars($cat['category_name'], ENT_QUOTES, 'UTF-8'); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Description -->
                    <div class="mb-3">
                        <label for="decription" class="form-label">
                            Description
                        </label>
                        <textarea
                            class="form-control"
                            id="decription"
                            name="decription"
                            rows="3"
                            placeholder="Enter product description"
                        ><?php echo htmlspecialchars((string)$decription, ENT_QUOTES, 'UTF-8'); ?></textarea>
                    </div>

                    <!-- Price -->
                    <div class="mb-3">
                        <label for="price" class="form-label">
                            Price
                        </label>
                        <input
                            type="number"
                            step="0.01"
                            min="0"
                            class="form-control"
                            id="price"
                            name="price"
                            value="<?php echo htmlspecialchars((string)$price, ENT_QUOTES, 'UTF-8'); ?>"
                            placeholder="0.00"
                            required
                        >
                    </div>

                    <!-- Quantity -->
                    <div class="mb-3">
                        <label for="quantity" class="form-label">
                            Quantity
                        </label>
                        <input
                            type="number"
                            min="0"
                            class="form-control"
                            id="quantity"
                            name="quantity"
                            value="<?php echo htmlspecialchars((string)$quantity, ENT_QUOTES, 'UTF-8'); ?>"
                            placeholder="0"
                            required
                        >
                    </div>

                    <!-- Status -->
                    <div class="mb-4">
                        <label for="pro_status" class="form-label">
                            Status
                        </label>
                        <select
                            class="form-select"
                            id="pro_status"
                            name="pro_status"
                            required
                        >
                            <option value="" <?php echo $pro_status === '' ? 'selected' : ''; ?> disabled>Select status</option>
                            <option value="active" <?php echo $pro_status === 'active' ? 'selected' : ''; ?>>Active</option>
                            <option value="inactive" <?php echo $pro_status === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                        </select>
                    </div>

                    <!-- Buttons -->
                    <div class="d-flex justify-content-end gap-2">
                        <a href="index.php" class="btn btn-secondary">
                            Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            Update Product
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </main>
</div>