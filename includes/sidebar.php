
<?php
$currentPage = basename($_SERVER['PHP_SELF']);
$currentSection = basename(dirname($_SERVER['PHP_SELF']));
?>

<div class="bg-dark text-white d-flex flex-column flex-shrink-0 p-3 min-vh-100"
    style="width: 260px;">

    <!-- Brand -->
    <div class="d-flex align-items-center gap-3 px-2 py-3 mb-3 border-bottom border-secondary">

        <div class="bg-primary rounded-3 p-3">
            <i class="bi bi-box-seam-fill fs-4 text-white"></i>
        </div>

        <div>
            <h5 class="fw-bold mb-0">StockFlow</h5>
            <small class="text-white-50">Inventory System</small>
        </div>

    </div>

    <!-- Menu -->
    <div class="flex-grow-1">

        <small class="text-uppercase text-white-50 fw-semibold px-3 d-block mb-3">
            Main Menu
        </small>

        <ul class="nav nav-pills flex-column gap-2">

            <li class="nav-item">
                <a href="/inventory_management/dashboard.php"
                   class="nav-link <?= $currentPage === 'dashboard.php' ? 'active' : 'text-white' ?> d-flex align-items-center gap-3 py-3 px-3">
                    <i class="bi bi-grid-1x2 fs-5"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="/inventory_management/users/index.php"
                   class="nav-link <?= $currentSection === 'users' ? 'active' : 'text-white' ?> d-flex align-items-center gap-3 py-3 px-3">
                    <i class="bi bi-people fs-5"></i>
                    <span>Users</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="/inventory_management/categories/index.php"
                   class="nav-link <?= $currentSection === 'categories' ? 'active' : 'text-white' ?> d-flex align-items-center gap-3 py-3 px-3">
                    <i class="bi bi-folder2-open fs-5"></i>
                    <span>Categories</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="/inventory_management/products/index.php"
                   class="nav-link <?= $currentSection === 'products' ? 'active' : 'text-white' ?> d-flex align-items-center gap-3 py-3 px-3">
                    <i class="bi bi-box-seam fs-5"></i>
                    <span>Products</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="/inventory_management/inventory/index.php"
                   class="nav-link <?= $currentSection === 'inventory' ? 'active' : 'text-white' ?> d-flex align-items-center gap-3 py-3 px-3">
                    <i class="bi bi-boxes fs-5"></i>
                    <span>Inventory</span>
                </a>
            </li>

        </ul>
    </div>

    <!-- Footer -->
    <div class="border-top border-secondary border-opacity-25 pt-3 mt-4">
        <div class="d-flex align-items-center gap-3 p-2 rounded-3 bg-white bg-opacity-10">
            <div class="bg-secondary bg-opacity-50 rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                style="width: 40px; height: 40px;">
                <i class="bi bi-person-fill fs-5 text-white"></i>
            </div>
            <div class="overflow-hidden">
                <div class="fw-semibold text-truncate" style="font-size: 0.9rem;">Inventory System</div>
                <small class="text-white-50 d-block text-truncate" style="font-size: 0.75rem;">Management Panel</small>
            </div>
        </div>
    </div>

</div>