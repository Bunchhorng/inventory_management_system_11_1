
<?php

require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/connection.php';
require_once __DIR__ . '/../includes/functions.php';

$conn = getDatabase();
$id = (int) $_GET['id'];

$sql = "SELECT * FROM categories WHERE category_id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$category = mysqli_fetch_assoc($result);

if (!$category) {
    die("Category not found!");
}


if ($_SERVER['REQUEST_METHOD']==="POST") {
    $categoyName = trim($_POST['category_name']);

    $sql = "UPDATE categories SET category_name = ? WHERE category_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "si", $categoyName, $id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: index.php");
        exit;
    }
}

?>

<?php include __DIR__ . '/../includes/header.php'; ?>

<?php include __DIR__ . '/../includes/navbar.php'; ?>

<div class="d-flex">

    <?php include __DIR__ . '/../includes/sidebar.php'; ?>

    <main class="flex-grow-1 p-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold">Update Category</h1>
        <a href="/inventory_management/category/index.php" class="btn btn-secondary">
            Back to Category List
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-4">

            <form method="POST">

                <!-- User Name -->
                <div class="mb-3">
                    <label for="user_name" class="form-label">
                        Category Name
                    </label>
                    <input
                        type="text"
                        class="form-control"
                        name="category_name"
                        placeholder="Enter category name"
                        value="<?= $category['category_name']?>"
                        required
                    >
                </div>
                <!-- Buttons -->
                <div class="d-flex justify-content-end gap-2">
                    <a href="/../inventory_management/categories/index.php" class="btn btn-secondary">
                        Cancel
                    </a>
                    <button type="submit" class="btn btn-primary">
                        Update Category
                    </button>
                </div>

            </form>

        </div>
    </div>

</main>
</div>





