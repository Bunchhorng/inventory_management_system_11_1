
<!-- Modern Footer -->
<footer class="bg-white border-top mt-auto">

    <div class="container-fluid px-4 px-lg-5">

        <!-- Main Footer -->
        <div class="row align-items-center gy-4 py-4">

            <!-- Brand -->
            <div class="col-md-4">

                <div class="d-flex align-items-center gap-3">

                    <div class="bg-primary text-white rounded-3 p-3">
                        <i class="bi bi-box-seam-fill fs-5"></i>
                    </div>

                    <div>
                        <h6 class="fw-bold text-dark mb-1">
                            StockFlow
                        </h6>

                        <p class="text-secondary small mb-0">
                            Inventory Management System
                        </p>
                    </div>

                </div>

            </div>

            <!-- Quick Links -->
            <div class="col-md-4">

                <div class="d-flex flex-wrap align-items-center justify-content-md-center gap-4">

                    <a href="/inventory-management/index.php"
                       class="text-secondary text-decoration-none small">
                        Home
                    </a>

                    <a href="/inventory-management/dashboard.php"
                       class="text-secondary text-decoration-none small">
                        Dashboard
                    </a>

                    <a href="/inventory-management/products/index.php"
                       class="text-secondary text-decoration-none small">
                        Products
                    </a>

                </div>

            </div>

            <!-- System Information -->
            <div class="col-md-4">

                <div class="d-flex align-items-center justify-content-md-end gap-2">

                    <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-3 py-2">
                        <i class="bi bi-check-circle-fill me-1"></i>
                        Inventory System
                    </span>

                </div>

            </div>

        </div>


        <!-- Bottom Footer -->
        <div class="border-top py-3">

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">

                <small class="text-secondary">
                    &copy; <?= date('Y') ?>
                    <span class="fw-semibold text-dark">StockFlow</span>.
                    All rights reserved.
                </small>

                <small class="text-secondary">
                    Built with
                    <i class="bi bi-heart-fill text-danger mx-1"></i>
                    using PHP, MySQL & Bootstrap 5
                </small>

            </div>

        </div>

    </div>

</footer>

<!-- Bootstrap JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Custom JavaScript -->
<script src="/inventory-management/assets/js/script.js"></script>

</body>
</html>
