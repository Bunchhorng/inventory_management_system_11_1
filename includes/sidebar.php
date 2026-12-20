<?php
$current_uri = $_SERVER['REQUEST_URI'] ?? '';

$menu_items = [
    [
        'label' => 'Dashboard',
        'icon'  => 'bi-grid-1x2',
        'href'  => '/inventory_management/dashboard.php',
        'match' => '/dashboard.php',
    ],
    [
        'label' => 'Users',
        'icon'  => 'bi-people',
        'href'  => '/inventory_management/users/index.php',
        'match' => '/users/',
    ],
    [
        'label' => 'Categories',
        'icon'  => 'bi-folder2-open',
        'href'  => '/inventory_management/categories/index.php',
        'match' => '/categories/',
    ],
    [
        'label' => 'Products',
        'icon'  => 'bi-box-seam',
        'href'  => '/inventory_management/products/index.php',
        'match' => '/products/',
    ],
    [
        'label' => 'Inventory',
        'icon'  => 'bi-boxes',
        'href'  => '/inventory_management/inventory/index.php',
        'match' => '/inventory/',
    ],
];

$sidebar_user_name = $_SESSION['user_name'] ?? 'Inventory System';
$sidebar_user_role = !empty($_SESSION['role'])
    ? ucfirst($_SESSION['role'])
    : 'Management Panel';
$sidebar_initial = strtoupper(substr($sidebar_user_name, 0, 1));
?>

<style>
    .sf-sidebar {
        width: 260px;
        background: #10223c;
        color: #ffffff;
        position: sticky;
        top: 0;
        height: 100vh;
        overflow-y: auto;
        border-right: 1px solid rgba(255, 255, 255, 0.06);
    }

    .sf-sidebar-brand-icon {
        width: 40px;
        height: 40px;
        background: #2563eb;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.35);
    }

    .sf-sidebar-section-label {
        font-size: 0.7rem;
        letter-spacing: 0.08em;
        color: #7c93b2;
    }

    .sf-sidebar-link {
        color: #cbd5e1;
        font-size: 0.92rem;
        font-weight: 500;
        border-radius: 10px;
        padding: 10px 14px;
        transition: background 0.18s ease, color 0.18s ease, transform 0.18s ease;
    }

    .sf-sidebar-link:hover {
        color: #ffffff;
        background: rgba(255, 255, 255, 0.08);
    }

    .sf-sidebar-link.active {
        color: #ffffff;
        background: #2563eb;
        font-weight: 600;
        box-shadow: 0 4px 14px rgba(37, 99, 235, 0.3);
    }

    .sf-sidebar-link i {
        font-size: 1.1rem;
        width: 20px;
        text-align: center;
    }

    .sf-sidebar-profile {
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 12px;
        padding: 10px 12px;
    }

    .sf-sidebar-avatar {
        width: 38px;
        height: 38px;
        background: rgba(59, 130, 246, 0.25);
        color: #93c5fd;
        border: 1px solid rgba(147, 197, 253, 0.25);
        font-size: 0.95rem;
    }
</style>

<aside class="sf-sidebar d-flex flex-column flex-shrink-0 p-3">

    <!-- Brand -->
    <a href="/inventory_management/dashboard.php"
       class="d-flex align-items-center gap-3 px-2 py-2 mb-3 text-decoration-none text-white border-bottom border-white border-opacity-10 pb-3">
        <div class="sf-sidebar-brand-icon flex-shrink-0">
            <i class="bi bi-box-seam-fill fs-5 text-white"></i>
        </div>
        <div class="overflow-hidden">
            <h5 class="fw-bold mb-0 lh-sm">StockFlow</h5>
            <small class="text-white-50" style="font-size: 0.75rem;">Inventory System</small>
        </div>
    </a>

    <!-- Menu -->
    <div class="flex-grow-1">
        <div class="sf-sidebar-section-label text-uppercase fw-semibold px-3 mb-2">
            Main Menu
        </div>

        <ul class="nav flex-column gap-1">
            <?php foreach ($menu_items as $item): ?>
                <?php $is_active = str_contains($current_uri, $item['match']); ?>
                <li class="nav-item">
                    <a href="<?= htmlspecialchars($item['href']) ?>"
                       class="nav-link sf-sidebar-link d-flex align-items-center gap-3 <?= $is_active ? 'active' : '' ?>"
                       <?= $is_active ? 'aria-current="page"' : '' ?>>
                        <i class="bi <?= htmlspecialchars($item['icon']) ?>"></i>
                        <span><?= htmlspecialchars($item['label']) ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>

    <!-- Footer Profile -->
    <div class="pt-3 mt-3 border-top border-white border-opacity-10">
        <div class="sf-sidebar-profile d-flex align-items-center gap-3">
            <div class="sf-sidebar-avatar rounded-circle d-flex align-items-center justify-content-center fw-bold flex-shrink-0">
                <?= htmlspecialchars($sidebar_initial) ?>
            </div>
            <div class="overflow-hidden">
                <div class="fw-semibold text-white text-truncate" style="font-size: 0.88rem;">
                    <?= htmlspecialchars($sidebar_user_name) ?>
                </div>
                <small class="text-white-50 d-block text-truncate" style="font-size: 0.74rem;">
                    <?= htmlspecialchars($sidebar_user_role) ?>
                </small>
            </div>
        </div>
    </div>

</aside>