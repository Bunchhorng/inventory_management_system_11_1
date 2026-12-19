<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/connection.php';
require_once __DIR__ . '/../includes/functions.php';

$error = "";
$proIdInput = "";
$categoryIdInput = "";
$proName = "";
$description = "";
$priceInput = "";
$qtyInput = "";
$statusPro = "";
$createdIdInput = "";
$updatedAtInput = "";

function parseOptionalDateTime(string $value): string|false|null
{
    if ($value === '') {
        return null;
    }

    foreach (['Y-m-d\TH:i', 'Y-m-d\TH:i:s', 'Y-m-d H:i', 'Y-m-d H:i:s'] as $format) {
        $dt = DateTimeImmutable::createFromFormat($format, $value);
        if ($dt !== false && $dt->format($format) === $value) {
            return $dt->format('Y-m-d H:i:s');
        }
    }

    return false;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $proIdInput      = trim($_POST['pro_id'] ?? '');
    $categoryIdInput = trim($_POST['category_id'] ?? '');
    $proName         = trim($_POST['pro_name'] ?? '');
    $description     = trim($_POST['description'] ?? '');
    $priceInput      = trim($_POST['price'] ?? '');
    $qtyInput        = trim($_POST['qty'] ?? '');
    $statusPro       = strtolower(trim($_POST['status_pro'] ?? ''));
    $createdIdInput  = trim($_POST['created_id'] ?? '');
    $updatedAtInput  = trim($_POST['updated_at'] ?? '');

    $parsedUpdatedAt = parseOptionalDateTime($updatedAtInput);
    $priceFloat = is_numeric($priceInput) ? (float) $priceInput : NAN;

    $fieldErrors = [];

    if ($proIdInput !== '' && !ctype_digit($proIdInput)) {
        $fieldErrors[] = "Product ID must be digits only (or blank).";
    }
    if ($categoryIdInput !== '' && !ctype_digit($categoryIdInput)) {
        $fieldErrors[] = "Category ID must be digits only (or blank).";
    }
    if ($createdIdInput !== '' && !ctype_digit($createdIdInput)) {
        $fieldErrors[] = "Created By must be digits only (or blank).";
    }
    if ($proName === '' || mb_strlen($proName, 'UTF-8') > 150) {
        $fieldErrors[] = "Product Name is required (max 150 characters).";
    }
    if ($priceInput === '' || !is_finite($priceFloat) || $priceFloat < 0) {
        $fieldErrors[] = "Price must be a number 0 or higher.";
    }
    if ($qtyInput === '' || filter_var($qtyInput, FILTER_VALIDATE_INT) === false || (int) $qtyInput < 0) {
        $fieldErrors[] = "Quantity must be a whole number 0 or higher.";
    }
    if (!in_array($statusPro, ['active', 'inactive'], true)) {
        $fieldErrors[] = "Status must be Active or Inactive.";
    }
    if ($updatedAtInput !== '' && $parsedUpdatedAt === false) {
        $fieldErrors[] = "Updated At has an invalid date/time format.";
    }

    if (!empty($fieldErrors)) {
        $error = implode(' ', $fieldErrors);
    } else {
        $conn = null;
        $stmt = null;

        try {
            $conn = getDatabase();
            if (!($conn instanceof mysqli)) {
                throw new RuntimeException("Database connection is invalid.");
            }

            $columns = [];
            $placeholders = [];
            $types = "";
            $params = [];

            if ($proIdInput !== '') {
                $columns[] = "`pro_id`";
                $placeholders[] = "?";
                $types .= "i";
                $params[] = (int) $proIdInput;
            }

            $columns[] = "`category_id`";
            if ($categoryIdInput !== '') {
                $placeholders[] = "?";
                $types .= "i";
                $params[] = (int) $categoryIdInput;
            } else {
                $placeholders[] = "NULL";
            }

            $columns[] = "`pro_name`";
            $placeholders[] = "?";
            $types .= "s";
            $params[] = $proName;

            // Matches your phpMyAdmin column spelling
            $columns[] = "`decription`";
            $placeholders[] = "?";
            $types .= "s";
            $params[] = $description;

            $columns[] = "`price`";
            $placeholders[] = "?";
            $types .= "d";
            $params[] = $priceFloat;

            $columns[] = "`quantity`";
            $placeholders[] = "?";
            $types .= "i";
            $params[] = (int) $qtyInput;

            // Matches your phpMyAdmin column casing
            $columns[] = "`STATUS`";
            $placeholders[] = "?";
            $types .= "s";
            $params[] = $statusPro;

            $columns[] = "`created_at`";
            $placeholders[] = "NOW()";

            $columns[] = "`updated_at`";
            if ($parsedUpdatedAt !== null) {
                $placeholders[] = "?";
                $types .= "s";
                $params[] = $parsedUpdatedAt;
            } else {
                $placeholders[] = "NOW()";
            }

            $sql = "INSERT INTO `products` (" . implode(", ", $columns) . ")
                    VALUES (" . implode(", ", $placeholders) . ")";

            $stmt = mysqli_prepare($conn, $sql);
            if ($stmt === false) {
                throw new RuntimeException("Prepare failed: " . mysqli_error($conn));
            }

            if (!empty($params)) {
                mysqli_stmt_bind_param($stmt, $types, ...$params);
            }

            if (!mysqli_stmt_execute($stmt)) {
                throw new mysqli_sql_exception(mysqli_stmt_error($stmt), mysqli_errno($conn));
            }

            header("Location: /inventory_management/products/index.php?created=1");
            exit;
        } catch (mysqli_sql_exception $e) {
            error_log("Create product SQL error ({$e->getCode()}): " . $e->getMessage());
            if ($e->getCode() === 1062) {
                $error = "A product with that ID already exists.";
            } elseif ($e->getCode() === 1452) {
                $error = "Selected category does not exist.";
            } else {
                $error = "Unable to create product right now.";
            }
        } catch (Throwable $e) {
            error_log("Create product error: " . $e->getMessage());
            $error = "Unable to create product right now.";
        } finally {
            if ($stmt instanceof mysqli_stmt) {
                mysqli_stmt_close($stmt);
            }
            if ($conn instanceof mysqli) {
                mysqli_close($conn);
            }
        }
    }
}
?>

<?php include __DIR__ . '/../includes/header.php'; ?>
<?php include __DIR__ . '/../includes/navbar.php'; ?>
<div class="d-flex">
    <?php include __DIR__ . '/../includes/sidebar.php'; ?>
    <main class="flex-grow-1 p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="fw-bold">Create New Product</h1>
            <a href="/inventory_management/products/index.php" class="btn btn-secondary">
                Back to Product List
            </a>
        </div>

        <?php if ($error !== ''): ?>
            <div class="alert alert-danger" role="alert">
                <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
            </div>
        <?php endif; ?>

        <div class="card shadow-sm">
            <div class="card-body p-4">
                <form action="" method="POST">
                    <div class="mb-3">
                        <label for="pro_id" class="form-label">Product ID</label>
                        <input type="text" class="form-control" id="pro_id" name="pro_id"
                               value="<?php echo htmlspecialchars($proIdInput, ENT_QUOTES, 'UTF-8'); ?>"
                               placeholder="Leave blank if auto-increment">
                    </div>
                    <div class="mb-3">
                        <label for="category_id" class="form-label">Category ID</label>
                        <input type="text" class="form-control" id="category_id" name="category_id"
                               value="<?php echo htmlspecialchars($categoryIdInput, ENT_QUOTES, 'UTF-8'); ?>"
                               placeholder="Enter category ID">
                    </div>
                    <div class="mb-3">
                        <label for="pro_name" class="form-label">Product Name</label>
                        <input type="text" class="form-control" id="pro_name" name="pro_name"
                               value="<?php echo htmlspecialchars($proName, ENT_QUOTES, 'UTF-8'); ?>"
                               placeholder="Enter product name" required>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3"
                                  placeholder="Enter description"><?php echo htmlspecialchars($description, ENT_QUOTES, 'UTF-8'); ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="price" class="form-label">Price</label>
                        <input type="number" step="0.01" min="0" class="form-control" id="price" name="price"
                               value="<?php echo htmlspecialchars($priceInput, ENT_QUOTES, 'UTF-8'); ?>"
                               placeholder="Enter price" required>
                    </div>
                    <div class="mb-3">
                        <label for="qty" class="form-label">Quantity</label>
                        <input type="number" min="0" class="form-control" id="qty" name="qty"
                               value="<?php echo htmlspecialchars($qtyInput, ENT_QUOTES, 'UTF-8'); ?>"
                               placeholder="Enter quantity" required>
                    </div>
                    <div class="mb-3">
                        <label for="status_pro" class="form-label">Status</label>
                        <select class="form-select" id="status_pro" name="status_pro" required>
                            <option value="" <?php echo $statusPro === '' ? 'selected' : ''; ?> disabled>Select status</option>
                            <option value="active" <?php echo $statusPro === 'active' ? 'selected' : ''; ?>>Active</option>
                            <option value="inactive" <?php echo $statusPro === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="created_id" class="form-label">Created By</label>
                        <input type="text" class="form-control" id="created_id" name="created_id"
                               value="<?php echo htmlspecialchars($createdIdInput, ENT_QUOTES, 'UTF-8'); ?>"
                               placeholder="Enter created by ID (defaults to logged-in user)">
                    </div>
                    <div class="mb-4">
                        <label for="updated_at" class="form-label">Updated At</label>
                        <input type="datetime-local" class="form-control" id="updated_at" name="updated_at"
                               value="<?php echo htmlspecialchars($updatedAtInput, ENT_QUOTES, 'UTF-8'); ?>">
                    </div>
                    <div class="d-flex justify-content-end gap-2">
                        <a href="/inventory_management/products/index.php" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Create Product</button>
                    </div>
                </form>
            </div>
        </div>
    </main>
</div>

