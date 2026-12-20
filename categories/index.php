
<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/connection.php';
require_once __DIR__ . '/../includes/functions.php';

$conn = getDatabase();

$sql = "SELECT * FROM categories ORDER BY category_id DESC";
$categories = mysqli_query($conn, $sql);

?>

<?php include __DIR__ . '/../includes/header.php'; ?>

<?php include __DIR__ . '/../includes/navbar.php'; ?>

<div class="d-flex">

    <?php include __DIR__ . '/../includes/sidebar.php'; ?>

    <main class="flex-grow-1 p-4">

        <div class="d-flex justify-content-between">
            <h1 class="fw-bold">Category List</h1>
            <a href="/../inventory_management/categories/create.php" class="btn btn-primary align-content-center">+Add New Category</a>
        </div>
        
        <table class="table table-bordered text-center mt-3 align-middle">
            <tr>
                <th>#</th>
                <th>Category_name</th>
                <th>Action</th>
            </tr>
            <?php $i = 1; ?>
            <?php while ($cagegory = mysqli_fetch_assoc($categories)):?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td><?= htmlspecialchars($cagegory['category_name']) ?></td>
                    <td>
                        <a href="update.php?id=<?= $cagegory['category_id'] ?>" 
                            class="btn btn-warning">
                                Edit
                        </a>
                        <form action="delete.php" method="POST" class="d-inline"
                            onsubmit="return confirm('Are you sure you want to delete this category?')">

                            <input type="hidden" name="id"
                                value="<?= $cagegory['category_id'] ?>">

                            <button type="submit" class="btn btn-danger">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endwhile;?>
            </table>
    </main>
</div>


