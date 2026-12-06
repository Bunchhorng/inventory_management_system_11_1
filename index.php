
<?php
    include __DIR__ . '/includes/header.php';
?>

<div class="bg-white min-vh-100">

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark border-bottom border-secondary sticky-top py-3">
        <div class="container">

            <a href="/inventory_management/index.php"
               class="navbar-brand d-flex align-items-center gap-2 fw-bold">

                <span class="bg-primary rounded-3 px-3 py-2">
                    <i class="bi bi-boxes text-white"></i>
                </span>

                <span>StockFlow</span>
            </a>

            <div class="d-flex align-items-center gap-2">

                <a href="/inventory_management/auth/login.php"
                   class="btn btn-outline-light border-0">
                    Sign In
                </a>

                <a href="/inventory_management/auth/register.php"
                   class="btn btn-primary rounded-3 px-3">
                    Get Started
                    <i class="bi bi-arrow-up-right ms-1"></i>
                </a>

            </div>
        </div>
    </nav>


    <!-- HERO SECTION -->
    <section class="bg-dark text-white py-5">

        <div class="container py-5">

            <div class="row justify-content-center text-center">

                <div class="col-lg-9">

                    <span class="badge rounded-pill bg-primary bg-opacity-25 text-info border border-primary border-opacity-25 px-4 py-2 mb-4">
                        <i class="bi bi-stars me-2"></i>
                        THE SMARTER WAY TO MANAGE INVENTORY
                    </span>

                    <h1 class="display-3 fw-bold lh-sm mb-4">
                        Inventory Management,
                        <span class="text-info">
                            Made Simple.
                        </span>
                    </h1>

                    <p class="lead text-white-50 mx-auto mb-4 col-lg-9">
                        Stop juggling spreadsheets. Manage products,
                        organize categories, monitor stock levels,
                        and keep your business running smoothly
                        from one simple platform.
                    </p>

                    <div class="d-flex justify-content-center flex-wrap gap-3 mb-4">

                        <a href="/inventory_management/auth/register.php"
                           class="btn btn-primary btn-lg rounded-3 px-5 py-3 fw-semibold">
                            Start Managing Inventory
                            <i class="bi bi-arrow-right ms-2"></i>
                        </a>

                        <a href="/inventory_management/auth/login.php"
                           class="btn btn-outline-light btn-lg rounded-3 px-5 py-3">
                            Sign In
                            <i class="bi bi-box-arrow-in-right ms-2"></i>
                        </a>

                    </div>

                    <div class="d-flex justify-content-center flex-wrap gap-4 text-white-50 small">

                        <span>
                            <i class="bi bi-check-circle-fill text-success me-2"></i>
                            Easy to Use
                        </span>

                        <span>
                            <i class="bi bi-check-circle-fill text-success me-2"></i>
                            Organized Inventory
                        </span>

                        <span>
                            <i class="bi bi-check-circle-fill text-success me-2"></i>
                            User Management
                        </span>

                    </div>

                </div>
            </div>


            <!-- DASHBOARD MOCKUP -->
            <div class="row justify-content-center mt-5 pt-4">

                <div class="col-xl-10">

                    <div class="card border-0 shadow-lg rounded-4 overflow-hidden">

                        <!-- Window Header -->
                        <div class="card-header bg-white border-bottom px-4 py-3">

                            <div class="d-flex align-items-center justify-content-between gap-2">

                                <div class="d-flex align-items-center gap-2">
                                    <i class="bi bi-grid-1x2-fill text-primary"></i>
                                    <span class="fw-bold text-dark">
                                        Dashboard Overview
                                    </span>
                                </div>

                                <span class="badge rounded-pill bg-success-subtle text-success px-3 py-2">
                                    <i class="bi bi-circle-fill me-1"></i>
                                    Demo
                                </span>

                            </div>
                        </div>


                        <!-- Dashboard Content -->
                        <div class="card-body bg-light p-3 p-md-4">

                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">

                                <div>
                                    <h5 class="fw-bold text-dark mb-1">
                                        Inventory Overview
                                    </h5>
                                    <p class="text-secondary small mb-0">
                                        A quick look at your inventory performance.
                                    </p>
                                </div>

                                <span class="badge bg-white text-secondary border px-3 py-2">
                                    <i class="bi bi-calendar3 me-2"></i>
                                    Sample Data
                                </span>

                            </div>


                            <!-- Statistics -->
                            <div class="row g-3 mb-4">

                                <div class="col-6 col-lg-3">
                                    <div class="card border-0 shadow-sm rounded-3 h-100">
                                        <div class="card-body p-3 p-md-4">

                                            <div class="bg-primary-subtle text-primary rounded-3 d-inline-flex p-2 mb-3">
                                                <i class="bi bi-box-seam fs-4"></i>
                                            </div>

                                            <h3 class="fw-bold text-dark mb-1">
                                                1,248
                                            </h3>

                                            <p class="text-secondary small mb-0">
                                                Total Products
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-6 col-lg-3">
                                    <div class="card border-0 shadow-sm rounded-3 h-100">
                                        <div class="card-body p-3 p-md-4">

                                            <div class="bg-success-subtle text-success rounded-3 d-inline-flex p-2 mb-3">
                                                <i class="bi bi-folder2-open fs-4"></i>
                                            </div>

                                            <h3 class="fw-bold text-dark mb-1">
                                                24
                                            </h3>

                                            <p class="text-secondary small mb-0">
                                                Categories
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-6 col-lg-3">
                                    <div class="card border-0 shadow-sm rounded-3 h-100">
                                        <div class="card-body p-3 p-md-4">

                                            <div class="bg-warning-subtle text-warning-emphasis rounded-3 d-inline-flex p-2 mb-3">
                                                <i class="bi bi-exclamation-triangle fs-4"></i>
                                            </div>

                                            <h3 class="fw-bold text-dark mb-1">
                                                18
                                            </h3>

                                            <p class="text-secondary small mb-0">
                                                Low Stock Alerts
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-6 col-lg-3">
                                    <div class="card border-0 shadow-sm rounded-3 h-100">
                                        <div class="card-body p-3 p-md-4">

                                            <div class="bg-info-subtle text-info rounded-3 d-inline-flex p-2 mb-3">
                                                <i class="bi bi-people fs-4"></i>
                                            </div>

                                            <h3 class="fw-bold text-dark mb-1">
                                                8
                                            </h3>

                                            <p class="text-secondary small mb-0">
                                                Team Members
                                            </p>
                                        </div>
                                    </div>
                                </div>

                            </div>


                            <!-- Recent Products & Stock Health -->
                            <div class="row g-3">

                                <div class="col-lg-8">
                                    <div class="card border-0 shadow-sm rounded-3 h-100">

                                        <div class="card-header bg-white border-0 p-3 p-md-4 pb-0">
                                            <h6 class="fw-bold text-dark mb-0">
                                                Recent Products
                                            </h6>
                                        </div>

                                        <div class="card-body">

                                            <div class="table-responsive">
                                                <table class="table align-middle mb-0">

                                                    <thead class="table-light">
                                                        <tr>
                                                            <th class="small text-secondary">Product</th>
                                                            <th class="small text-secondary">Quantity</th>
                                                            <th class="small text-secondary">Status</th>
                                                        </tr>
                                                    </thead>

                                                    <tbody>
                                                        <tr>
                                                            <td class="fw-medium">Wireless Mouse</td>
                                                            <td>145</td>
                                                            <td>
                                                                <span class="badge bg-success-subtle text-success">
                                                                    In Stock
                                                                </span>
                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <td class="fw-medium">Mechanical Keyboard</td>
                                                            <td>8</td>
                                                            <td>
                                                                <span class="badge bg-warning-subtle text-warning-emphasis">
                                                                    Low Stock
                                                                </span>
                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <td class="fw-medium">LED Monitor</td>
                                                            <td>62</td>
                                                            <td>
                                                                <span class="badge bg-success-subtle text-success">
                                                                    In Stock
                                                                </span>
                                                            </td>
                                                        </tr>
                                                    </tbody>

                                                </table>
                                            </div>
                                        </div>

                                    </div>
                                </div>


                                <div class="col-lg-4">
                                    <div class="card border-0 shadow-sm rounded-3 h-100">

                                        <div class="card-body p-4">

                                            <h6 class="fw-bold text-dark mb-2">
                                                Stock Health
                                            </h6>

                                            <p class="text-secondary small mb-4">
                                                Inventory status breakdown
                                            </p>

                                            <div class="progress mb-4" style="height: 12px;">
                                                <div class="progress-bar bg-success" style="width: 80%"></div>
                                                <div class="progress-bar bg-warning" style="width: 15%"></div>
                                                <div class="progress-bar bg-danger" style="width: 5%"></div>
                                            </div>

                                            <div class="d-flex justify-content-between small mb-3">
                                                <span class="text-secondary">
                                                    <i class="bi bi-circle-fill text-success me-2"></i>
                                                    Healthy Stock
                                                </span>
                                                <strong>80%</strong>
                                            </div>

                                            <div class="d-flex justify-content-between small mb-3">
                                                <span class="text-secondary">
                                                    <i class="bi bi-circle-fill text-warning me-2"></i>
                                                    Low Stock
                                                </span>
                                                <strong>15%</strong>
                                            </div>

                                            <div class="d-flex justify-content-between small">
                                                <span class="text-secondary">
                                                    <i class="bi bi-circle-fill text-danger me-2"></i>
                                                    Out of Stock
                                                </span>
                                                <strong>5%</strong>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                            </div>

                        </div>
                    </div>

                    <p class="text-center text-white-50 small mt-3 mb-0">
                        <i class="bi bi-info-circle me-1"></i>
                        Illustrative dashboard preview — not live inventory data
                    </p>

                </div>
            </div>

        </div>
    </section>


    <!-- FEATURES -->
    <section class="py-5 bg-white">

        <div class="container py-5">

            <div class="text-center mb-5">

                <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 mb-3">
                    POWERFUL FEATURES
                </span>

                <h2 class="display-6 fw-bold text-dark mb-3">
                    Everything You Need.
                    <span class="text-primary">Nothing You Don't.</span>
                </h2>

                <p class="text-secondary mx-auto col-lg-7">
                    Essential inventory tools designed to help you stay
                    organized and manage daily operations with confidence.
                </p>

            </div>


            <div class="row g-4">

                <div class="col-md-6 col-lg-3">
                    <div class="card h-100 border rounded-4">
                        <div class="card-body p-4">

                            <div class="bg-primary-subtle text-primary rounded-3 d-inline-flex p-3 mb-4">
                                <i class="bi bi-box-seam fs-3"></i>
                            </div>

                            <h5 class="fw-bold mb-3">Product Management</h5>

                            <p class="text-secondary small mb-0">
                                Keep your product catalog organized with
                                product details, prices, images and SKUs.
                            </p>

                        </div>
                    </div>
                </div>


                <div class="col-md-6 col-lg-3">
                    <div class="card h-100 border rounded-4">
                        <div class="card-body p-4">

                            <div class="bg-success-subtle text-success rounded-3 d-inline-flex p-3 mb-4">
                                <i class="bi bi-folder2-open fs-3"></i>
                            </div>

                            <h5 class="fw-bold mb-3">Smart Categories</h5>

                            <p class="text-secondary small mb-0">
                                Group and manage your products using
                                clearly organized categories.
                            </p>

                        </div>
                    </div>
                </div>


                <div class="col-md-6 col-lg-3">
                    <div class="card h-100 border rounded-4">
                        <div class="card-body p-4">

                            <div class="bg-warning-subtle text-warning-emphasis rounded-3 d-inline-flex p-3 mb-4">
                                <i class="bi bi-bar-chart-line fs-3"></i>
                            </div>

                            <h5 class="fw-bold mb-3">Stock Monitoring</h5>

                            <p class="text-secondary small mb-0">
                                Track product quantities and identify
                                items that are running low.
                            </p>

                        </div>
                    </div>
                </div>


                <div class="col-md-6 col-lg-3">
                    <div class="card h-100 border rounded-4">
                        <div class="card-body p-4">

                            <div class="bg-info-subtle text-info rounded-3 d-inline-flex p-3 mb-4">
                                <i class="bi bi-shield-lock fs-3"></i>
                            </div>

                            <h5 class="fw-bold mb-3">User Management</h5>

                            <p class="text-secondary small mb-0">
                                Organize team accounts and manage
                                administrative access to your system.
                            </p>

                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section>


    <!-- HOW IT WORKS -->
    <section class="bg-light py-5">

        <div class="container py-5">

            <div class="text-center mb-5">
                <h2 class="fw-bold text-dark">
                    Get Started in 3 Simple Steps
                </h2>

                <p class="text-secondary">
                    A simple workflow for your inventory management.
                </p>
            </div>

            <div class="row g-4 text-center">

                <div class="col-md-4">
                    <div class="p-4">

                        <span class="badge rounded-circle bg-primary fs-5 p-3 mb-4">
                            01
                        </span>

                        <h5 class="fw-bold">Create Your Account</h5>

                        <p class="text-secondary small">
                            Register and sign in to access
                            your inventory workspace.
                        </p>

                    </div>
                </div>

                <div class="col-md-4">
                    <div class="p-4">

                        <span class="badge rounded-circle bg-primary fs-5 p-3 mb-4">
                            02
                        </span>

                        <h5 class="fw-bold">Add Your Products</h5>

                        <p class="text-secondary small">
                            Organize your catalog using
                            products and categories.
                        </p>

                    </div>
                </div>

                <div class="col-md-4">
                    <div class="p-4">

                        <span class="badge rounded-circle bg-primary fs-5 p-3 mb-4">
                            03
                        </span>

                        <h5 class="fw-bold">Track Your Inventory</h5>

                        <p class="text-secondary small">
                            Monitor stock levels and manage
                            your inventory operations.
                        </p>

                    </div>
                </div>

            </div>

        </div>
    </section>


    <!-- FINAL CTA -->
    <section class="bg-white py-5">
        <div class="container py-4">

            <div class="bg-dark text-white rounded-4 p-4 p-md-5 text-center shadow">

                <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center p-3 mb-4">
                    <i class="bi bi-rocket-takeoff fs-2 text-white"></i>
                </div>

                <h2 class="display-6 fw-bold mb-3">
                    Ready to Take Control of Your Inventory?
                </h2>

                <p class="text-white-50 mb-4">
                    Keep your products organized and simplify inventory management.
                </p>

                <a href="/inventory-management/auth/register.php"
                   class="btn btn-primary btn-lg rounded-3 px-5 py-3 fw-semibold">
                    Create Your Account
                    <i class="bi bi-arrow-right ms-2"></i>
                </a>

            </div>

        </div>
    </section>

</div>

<?php
    include __DIR__ . '/includes/footer.php';
?>
