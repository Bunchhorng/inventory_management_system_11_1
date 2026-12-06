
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
            <div class="d-flex align-items-center gap-2">

                <div class="bg-primary bg-opacity-10 text-primary rounded-circle px-3 py-2">
                    <i class="bi bi-person-fill fs-5"></i>
                </div>

                <div class="d-none d-md-block">
                    <div class="fw-semibold text-dark small">
                        My Account
                    </div>
                    <small class="text-secondary">
                        Inventory System
                    </small>
                </div>

            </div>

            <!-- Logout -->
            <a href="/inventory-management/auth/logout.php"
               class="btn btn-outline-danger btn-sm d-flex align-items-center gap-2">
                <i class="bi bi-box-arrow-right"></i>
                <span class="d-none d-sm-inline">Logout</span>
            </a>

        </div>

    </div>

</nav>
