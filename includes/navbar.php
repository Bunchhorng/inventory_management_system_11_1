<nav class="navbar navbar-expand-lg bg-white border-bottom shadow-sm px-4 py-3 sticky-top z-3">

    <div class="container-fluid px-0">

        <!-- Left: Page Title -->
        <div class="d-flex align-items-center gap-3">

            <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-2">
                <i class="bi bi-grid-1x2-fill fs-5"></i>
            </div>

            <div>
                <h5 class="fw-bold text-dark mb-0">
                    Dashboard
                </h5>
                <small class="text-secondary">
                    Inventory Management System
                </small>
            </div>

        </div>

        <!-- Right: Actions -->
        <div class="ms-auto d-flex align-items-center gap-3">

            <!-- Notification Icon (visual only) -->
            <span class="text-secondary d-none d-sm-inline-flex">
                <i class="bi bi-bell fs-5"></i>
            </span>

            <!-- Separator -->
            <div class="vr d-none d-sm-block"></div>

            <!-- Profile -->
            <div class="d-flex align-items-center gap-3">
                <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                    style="width: 44px; height: 44px;">
                    <i class="bi bi-person-fill fs-5"></i>
                </div>
                <div class="overflow-hidden">
                    <h6 class="fw-bold text-dark mb-0 text-truncate">My Account</h6>
                    <small class="text-muted d-block text-truncate" style="font-size: 0.8rem;">Inventory System</small>
                </div>
            </div>

            <!-- Logout -->
            <a href="/inventory_management/auth/logout.php"
                class="btn btn-outline-danger btn-sm d-flex align-items-center gap-2">
                <i class="bi bi-box-arrow-right"></i>
                <span class="d-none d-sm-inline">Logout</span>
            </a>

        </div>

    </div>

</nav>