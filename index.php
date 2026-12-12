
<?php
    include __DIR__ . '/includes/header.php';
?>

<style>
    /* ========================================
       STOCKFLOW - CLEAN LANDING PAGE
    ======================================== */

    .sf-landing {
        --sf-ink: #172235;
        --sf-muted: #64748b;
        --sf-blue: #2563eb;
        --sf-border: #e2e8f0;
        --sf-soft: #f8fafc;

        color: var(--sf-ink);
        background: #ffffff;
        font-family: system-ui, -apple-system,
                     "Segoe UI", Roboto, sans-serif;
    }

    .sf-landing a {
        text-decoration: none;
    }

    .sf-landing .sf-muted {
        color: var(--sf-muted);
    }

    /* ========================================
       NAVBAR
    ======================================== */

    .sf-header {
        position: sticky;
        top: 0;
        z-index: 1020;
        background: rgba(255, 255, 255, .97);
        border-bottom: 1px solid var(--sf-border);
    }

    .sf-nav {
        min-height: 76px;
        gap: 16px;
    }

    .sf-brand {
        display: inline-flex;
        align-items: center;
        gap: 11px;
        font-size: 1.28rem;
        font-weight: 750;
        letter-spacing: -.04em;
        color: var(--sf-ink);
        white-space: nowrap;
    }

    .sf-brand:hover {
        color: var(--sf-ink);
    }

    .sf-logo {
        width: 39px;
        height: 39px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: var(--sf-blue);
        border-radius: 11px;
        color: white;
        font-size: 1.2rem;
    }

    .sf-nav-actions {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    /* ========================================
       BUTTONS
    ======================================== */

    .sf-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        padding: 12px 19px;
        border: 1px solid transparent;
        border-radius: 10px;
        font-size: .94rem;
        font-weight: 650;
        line-height: 1.3;
        transition:
            background .2s,
            border-color .2s,
            transform .2s;
    }

    .sf-btn:hover {
        transform: translateY(-1px);
    }

    .sf-btn:focus-visible,
    .sf-brand:focus-visible {
        outline: 3px solid #93c5fd;
        outline-offset: 3px;
    }

    .sf-btn-primary {
        background: var(--sf-blue);
        color: #ffffff;
    }

    .sf-btn-primary:hover {
        background: #1d4ed8;
        color: #ffffff;
    }

    .sf-btn-outline {
        background: #ffffff;
        color: var(--sf-ink);
        border-color: var(--sf-border);
    }

    .sf-btn-outline:hover {
        background: var(--sf-soft);
        color: var(--sf-ink);
        border-color: #cbd5e1;
    }

    .sf-btn-text {
        color: #475569;
        padding-inline: 12px;
    }

    .sf-btn-text:hover {
        background: var(--sf-soft);
        color: var(--sf-ink);
    }

    /* ========================================
       HERO SECTION
    ======================================== */

    .sf-hero {
        padding: 91px 0 86px;
        background: var(--sf-soft);
    }

    .sf-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #1d4ed8;
        background: #eff6ff;
        border: 1px solid #dbeafe;
        border-radius: 100px;
        padding: 8px 13px;
        font-size: .78rem;
        font-weight: 750;
        letter-spacing: .02em;
    }

    .sf-eyebrow-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: var(--sf-blue);
    }

    .sf-hero h1 {
        font-size: clamp(2.45rem, 4.6vw, 4.35rem);
        font-weight: 780;
        line-height: 1.12;
        letter-spacing: -.055em;
        margin: 23px 0;
    }

    .sf-hero h1 span {
        color: var(--sf-blue);
    }

    .sf-lead {
        color: var(--sf-muted);
        max-width: 500px;
        font-size: 1.07rem;
        line-height: 1.85;
    }

    .sf-hero-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin: 29px 0 25px;
    }

    .sf-highlights {
        display: flex;
        flex-wrap: wrap;
        gap: 10px 21px;
        color: #475569;
        font-size: .85rem;
    }

    .sf-highlights i {
        color: #16a34a;
        margin-right: 5px;
    }

    /* ========================================
       DASHBOARD PREVIEW
    ======================================== */

    .sf-dashboard {
        overflow: hidden;
        border: 1px solid #dbe3ef;
        border-radius: 18px;
        background: white;
        box-shadow: 0 22px 60px rgba(15, 23, 42, .08);
    }

    .sf-dashboard-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 17px 21px;
        border-bottom: 1px solid var(--sf-border);
    }

    .sf-dashboard-title {
        display: flex;
        align-items: center;
        gap: 9px;
        font-size: .91rem;
        font-weight: 750;
    }

    .sf-dashboard-title i {
        color: var(--sf-blue);
        font-size: 1.05rem;
    }

    .sf-demo-label {
        color: #64748b;
        background: #f1f5f9;
        border-radius: 100px;
        padding: 5px 10px;
        font-size: .72rem;
        font-weight: 650;
        white-space: nowrap;
    }

    .sf-dashboard-body {
        padding: 22px;
    }

    .sf-preview-heading {
        display: flex;
        align-items: start;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 17px;
    }

    .sf-preview-heading h2 {
        font-size: 1.02rem;
        font-weight: 750;
        margin: 0 0 4px;
    }

    .sf-preview-heading p {
        color: var(--sf-muted);
        font-size: .78rem;
        margin: 0;
    }

    /* Dashboard Statistics */

    .sf-metrics {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 10px;
        margin-bottom: 20px;
    }

    .sf-metric {
        min-width: 0;
        padding: 15px 13px;
        border: 1px solid var(--sf-border);
        border-radius: 11px;
    }

    .sf-metric-icon {
        display: block;
        margin-bottom: 9px;
        color: var(--sf-blue);
        font-size: 1.05rem;
    }

    .sf-metric:nth-child(2) .sf-metric-icon {
        color: #d97706;
    }

    .sf-metric:nth-child(3) .sf-metric-icon {
        color: #16a34a;
    }

    .sf-metric-value {
        font-size: 1.42rem;
        font-weight: 800;
        line-height: 1.2;
        letter-spacing: -.04em;
    }

    .sf-metric-label {
        color: var(--sf-muted);
        font-size: .73rem;
        margin-top: 5px;
    }

    /* Product Table */

    .sf-panel {
        border: 1px solid var(--sf-border);
        border-radius: 11px;
        overflow: hidden;
    }

    .sf-panel-heading {
        padding: 13px 16px;
        font-size: .85rem;
        font-weight: 750;
        border-bottom: 1px solid var(--sf-border);
    }

    .sf-table {
        width: 100%;
        border-collapse: collapse;
        font-size: .8rem;
    }

    .sf-table th {
        text-align: left;
        padding: 11px 16px;
        color: var(--sf-muted);
        font-size: .72rem;
        font-weight: 650;
        background: #f8fafc;
    }

    .sf-table td {
        padding: 12px 16px;
        border-top: 1px solid #f1f5f9;
    }

    .sf-table th:nth-child(2),
    .sf-table td:nth-child(2) {
        text-align: center;
    }

    .sf-table th:last-child,
    .sf-table td:last-child {
        text-align: right;
    }

    /* Stock Status */

    .sf-status {
        display: inline-block;
        padding: 4px 9px;
        border-radius: 100px;
        font-size: .69rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .sf-status-good {
        color: #15803d;
        background: #dcfce7;
    }

    .sf-status-low {
        color: #a16207;
        background: #fef3c7;
    }

    /* Stock Health */

    .sf-stock-overview {
        margin-top: 18px;
    }

    .sf-stock-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        margin-bottom: 10px;
        font-size: .78rem;
    }

    .sf-stock-header strong {
        font-weight: 750;
    }

    .sf-stock-header span {
        color: var(--sf-muted);
    }

    .sf-stock-track {
        display: flex;
        overflow: hidden;
        height: 9px;
        border-radius: 100px;
        background: #e2e8f0;
    }

    .sf-stock-track span:nth-child(1) {
        width: 80%;
        background: #22c55e;
    }

    .sf-stock-track span:nth-child(2) {
        width: 15%;
        background: #f59e0b;
    }

    .sf-stock-track span:nth-child(3) {
        width: 5%;
        background: #ef4444;
    }

    .sf-preview-note {
        text-align: center;
        color: #94a3b8;
        font-size: .75rem;
        margin: 12px 0 0;
    }

    /* ========================================
       FEATURE SECTION
    ======================================== */

    .sf-section {
        padding: 90px 0;
    }

    .sf-section-kicker {
        color: var(--sf-blue);
        text-transform: uppercase;
        letter-spacing: .12em;
        font-size: .74rem;
        font-weight: 800;
        margin-bottom: 12px;
    }

    .sf-section-title {
        font-size: clamp(1.8rem, 3vw, 2.45rem);
        font-weight: 790;
        letter-spacing: -.045em;
        margin-bottom: 13px;
    }

    .sf-section-desc {
        color: var(--sf-muted);
        max-width: 560px;
        margin: 0 auto;
        line-height: 1.75;
    }

    .sf-feature {
        height: 100%;
        padding: 29px 25px;
        border: 1px solid var(--sf-border);
        border-radius: 14px;
        background: #ffffff;
        transition: border-color .2s, transform .2s;
    }

    .sf-feature:hover {
        border-color: #bfdbfe;
        transform: translateY(-3px);
    }

    .sf-feature-icon {
        width: 45px;
        height: 45px;
        display: grid;
        place-items: center;
        background: #eff6ff;
        color: var(--sf-blue);
        border-radius: 11px;
        font-size: 1.3rem;
        margin-bottom: 22px;
    }

    .sf-feature h3 {
        font-size: 1.04rem;
        font-weight: 750;
        margin-bottom: 10px;
    }

    .sf-feature p {
        color: var(--sf-muted);
        font-size: .9rem;
        line-height: 1.75;
        margin: 0;
    }

    /* ========================================
       HOW IT WORKS
    ======================================== */

    .sf-steps {
        background: var(--sf-soft);
    }

    .sf-step {
        padding: 13px 7px;
    }

    .sf-step-number {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 41px;
        height: 41px;
        border: 1px solid #bfdbfe;
        background: #eff6ff;
        border-radius: 50%;
        color: #1d4ed8;
        font-size: .87rem;
        font-weight: 800;
        margin-bottom: 21px;
    }

    .sf-step h3 {
        font-size: 1.07rem;
        font-weight: 750;
        margin-bottom: 9px;
    }

    .sf-step p {
        color: var(--sf-muted);
        font-size: .9rem;
        line-height: 1.75;
        margin: 0;
    }

    /* ========================================
       FINAL CTA
    ======================================== */

    .sf-cta-section {
        padding: 80px 0;
    }

    .sf-cta {
        padding: 58px 25px;
        background: #eff6ff;
        border: 1px solid #dbeafe;
        border-radius: 18px;
        text-align: center;
    }

    .sf-cta h2 {
        font-size: clamp(1.75rem, 3vw, 2.4rem);
        font-weight: 790;
        letter-spacing: -.045em;
        margin-bottom: 12px;
    }

    .sf-cta p {
        color: var(--sf-muted);
        margin: 0 auto 25px;
        max-width: 490px;
        line-height: 1.7;
    }

    /* ========================================
       RESPONSIVE DESIGN
    ======================================== */

    @media (max-width: 991.98px) {

        .sf-hero {
            padding: 65px 0;
        }

        .sf-hero-copy {
            text-align: center;
        }

        .sf-lead {
            margin-inline: auto;
        }

        .sf-hero-actions,
        .sf-highlights {
            justify-content: center;
        }

        .sf-dashboard {
            max-width: 640px;
            margin-inline: auto;
        }

        .sf-section {
            padding: 70px 0;
        }
    }

    @media (max-width: 575.98px) {

        .sf-nav {
            min-height: 66px;
        }

        .sf-nav-actions {
            gap: 3px;
        }

        .sf-nav-actions .sf-btn {
            padding: 10px 12px;
            font-size: .83rem;
        }

        .sf-brand {
            font-size: 1.12rem;
            gap: 8px;
        }

        .sf-logo {
            width: 34px;
            height: 34px;
        }

        .sf-hero {
            padding: 54px 0;
        }

        .sf-hero h1 {
            font-size: 2.45rem;
        }

        .sf-hero-actions .sf-btn {
            flex: 1 1 100%;
        }

        .sf-dashboard-body {
            padding: 14px;
        }

        .sf-metric {
            padding: 12px 9px;
        }

        .sf-metric-value {
            font-size: 1.18rem;
        }

        .sf-metric-label {
            font-size: .67rem;
        }

        .sf-table th,
        .sf-table td {
            padding: 11px 9px;
            font-size: .73rem;
        }

        .sf-section {
            padding: 59px 0;
        }

        .sf-cta-section {
            padding: 56px 0;
        }

        .sf-cta {
            padding: 42px 20px;
        }
    }
</style>


<div class="sf-landing min-vh-100">

    <!-- =====================================
         NAVBAR
    ====================================== -->

    <header class="sf-header">

        <nav class="container sf-nav d-flex
                    align-items-center justify-content-between"
             aria-label="Main navigation">

            <!-- Logo -->
            <a href="/inventory_management/index.php"
               class="sf-brand">

                <span class="sf-logo">
                    <i class="bi bi-box-seam"
                       aria-hidden="true"></i>
                </span>

                <span>StockFlow</span>

            </a>

            <!-- Navigation Buttons -->
            <div class="sf-nav-actions">

                <a href="/inventory_management/auth/login.php"
                   class="sf-btn sf-btn-text">
                    Sign In
                </a>

                <a href="/inventory_management/auth/register.php"
                   class="sf-btn sf-btn-primary">
                    Get Started
                </a>

            </div>

        </nav>
    </header>


    <main>

        <!-- =====================================
             HERO SECTION
        ====================================== -->

        <section class="sf-hero">

            <div class="container">

                <div class="row align-items-center g-5">

                    <!-- Left Hero Content -->
                    <div class="col-lg-6 sf-hero-copy">

                        <div class="sf-eyebrow">

                            <span class="sf-eyebrow-dot"></span>

                            SIMPLE INVENTORY MANAGEMENT

                        </div>

                        <h1>
                            Keep your inventory
                            <span>under control.</span>
                        </h1>

                        <p class="sf-lead">
                            Manage products, organize categories,
                            and track stock levels in one clear,
                            easy-to-use workspace. Less paperwork,
                            more time for your business.
                        </p>

                        <!-- Hero Buttons -->
                        <div class="sf-hero-actions">

                            <a href="/inventory_management/auth/register.php"
                               class="sf-btn sf-btn-primary">

                                Get Started

                                <i class="bi bi-arrow-right"
                                   aria-hidden="true"></i>

                            </a>

                            <a href="#features"
                               class="sf-btn sf-btn-outline">

                                Explore Features

                                <i class="bi bi-arrow-down"
                                   aria-hidden="true"></i>

                            </a>

                        </div>

                        <!-- Highlights -->
                        <div class="sf-highlights">

                            <span>
                                <i class="bi bi-check-circle-fill"
                                   aria-hidden="true"></i>
                                Easy to use
                            </span>

                            <span>
                                <i class="bi bi-check-circle-fill"
                                   aria-hidden="true"></i>
                                Clear stock tracking
                            </span>

                            <span>
                                <i class="bi bi-check-circle-fill"
                                   aria-hidden="true"></i>
                                Team access
                            </span>

                        </div>

                    </div>


                    <!-- Right Dashboard Preview -->
                    <div class="col-lg-6">

                        <div class="sf-dashboard"
                             aria-label="Example inventory dashboard">

                            <!-- Dashboard Header -->
                            <div class="sf-dashboard-top">

                                <div class="sf-dashboard-title">

                                    <i class="bi bi-grid-1x2"
                                       aria-hidden="true"></i>

                                    Inventory Dashboard

                                </div>

                                <span class="sf-demo-label">
                                    Sample Preview
                                </span>

                            </div>


                            <!-- Dashboard Body -->
                            <div class="sf-dashboard-body">

                                <div class="sf-preview-heading">

                                    <div>

                                        <h2>Overview</h2>

                                        <p>
                                            Your inventory at a glance
                                        </p>

                                    </div>

                                    <i class="bi bi-three-dots sf-muted"
                                       aria-hidden="true"></i>

                                </div>


                                <!-- Statistics -->
                                <div class="sf-metrics">

                                    <!-- Products -->
                                    <div class="sf-metric">

                                        <i class="bi bi-box-seam sf-metric-icon"
                                           aria-hidden="true"></i>

                                        <div class="sf-metric-value">
                                            1,248
                                        </div>

                                        <div class="sf-metric-label">
                                            Products
                                        </div>

                                    </div>


                                    <!-- Low Stock -->
                                    <div class="sf-metric">

                                        <i class="bi bi-exclamation-triangle sf-metric-icon"
                                           aria-hidden="true"></i>

                                        <div class="sf-metric-value">
                                            18
                                        </div>

                                        <div class="sf-metric-label">
                                            Low Stock
                                        </div>

                                    </div>


                                    <!-- Categories -->
                                    <div class="sf-metric">

                                        <i class="bi bi-folder2-open sf-metric-icon"
                                           aria-hidden="true"></i>

                                        <div class="sf-metric-value">
                                            24
                                        </div>

                                        <div class="sf-metric-label">
                                            Categories
                                        </div>

                                    </div>

                                </div>


                                <!-- Recent Products -->
                                <div class="sf-panel">

                                    <div class="sf-panel-heading">
                                        Recent Products
                                    </div>

                                    <div class="table-responsive">

                                        <table class="sf-table">

                                            <thead>
                                                <tr>
                                                    <th scope="col">
                                                        Product
                                                    </th>

                                                    <th scope="col">
                                                        Qty.
                                                    </th>

                                                    <th scope="col">
                                                        Status
                                                    </th>
                                                </tr>
                                            </thead>

                                            <tbody>

                                                <tr>

                                                    <td>
                                                        Wireless Mouse
                                                    </td>

                                                    <td>145</td>

                                                    <td>
                                                        <span class="sf-status sf-status-good">
                                                            In Stock
                                                        </span>
                                                    </td>

                                                </tr>


                                                <tr>

                                                    <td>
                                                        Mechanical Keyboard
                                                    </td>

                                                    <td>8</td>

                                                    <td>
                                                        <span class="sf-status sf-status-low">
                                                            Low Stock
                                                        </span>
                                                    </td>

                                                </tr>


                                                <tr>

                                                    <td>
                                                        LED Monitor
                                                    </td>

                                                    <td>62</td>

                                                    <td>
                                                        <span class="sf-status sf-status-good">
                                                            In Stock
                                                        </span>
                                                    </td>

                                                </tr>

                                            </tbody>

                                        </table>

                                    </div>

                                </div>


                                <!-- Stock Health -->
                                <div class="sf-stock-overview">

                                    <div class="sf-stock-header">

                                        <strong>
                                            Stock Health
                                        </strong>

                                        <span>
                                            80% healthy stock
                                        </span>

                                    </div>

                                    <div class="sf-stock-track"
                                         role="img"
                                         aria-label="Stock health: 80 percent healthy, 15 percent low stock, 5 percent out of stock">

                                        <span></span>
                                        <span></span>
                                        <span></span>

                                    </div>

                                </div>

                            </div>

                        </div>


                        <p class="sf-preview-note">
                            Illustrative dashboard —
                            not live inventory data
                        </p>

                    </div>

                </div>

            </div>

        </section>


        <!-- =====================================
             FEATURES SECTION
        ====================================== -->

        <section id="features" class="sf-section">

            <div class="container">

                <!-- Section Header -->
                <div class="text-center mb-5">

                    <div class="sf-section-kicker">
                        Features
                    </div>

                    <h2 class="sf-section-title">
                        Everything you need, nothing extra.
                    </h2>

                    <p class="sf-section-desc">
                        The essentials for keeping your inventory
                        organized and your day-to-day operations simple.
                    </p>

                </div>


                <div class="row g-4">

                    <!-- Feature 1 -->
                    <div class="col-sm-6 col-lg-3">

                        <article class="sf-feature">

                            <div class="sf-feature-icon">
                                <i class="bi bi-box-seam"
                                   aria-hidden="true"></i>
                            </div>

                            <h3>Products</h3>

                            <p>
                                Keep product details, prices,
                                SKUs, and images in one place.
                            </p>

                        </article>

                    </div>


                    <!-- Feature 2 -->
                    <div class="col-sm-6 col-lg-3">

                        <article class="sf-feature">

                            <div class="sf-feature-icon">
                                <i class="bi bi-folder2-open"
                                   aria-hidden="true"></i>
                            </div>

                            <h3>Categories</h3>

                            <p>
                                Group products logically so
                                everything is easy to find.
                            </p>

                        </article>

                    </div>


                    <!-- Feature 3 -->
                    <div class="col-sm-6 col-lg-3">

                        <article class="sf-feature">

                            <div class="sf-feature-icon">
                                <i class="bi bi-bar-chart-line"
                                   aria-hidden="true"></i>
                            </div>

                            <h3>Stock Tracking</h3>

                            <p>
                                Monitor quantities and spot
                                products running low.
                            </p>

                        </article>

                    </div>


                    <!-- Feature 4 -->
                    <div class="col-sm-6 col-lg-3">

                        <article class="sf-feature">

                            <div class="sf-feature-icon">
                                <i class="bi bi-people"
                                   aria-hidden="true"></i>
                            </div>

                            <h3>Team Access</h3>

                            <p>
                                Manage user accounts and
                                administrative access.
                            </p>

                        </article>

                    </div>

                </div>

            </div>

        </section>


        <!-- =====================================
             HOW IT WORKS
        ====================================== -->

        <section class="sf-section sf-steps">

            <div class="container">

                <!-- Section Header -->
                <div class="text-center mb-5">

                    <div class="sf-section-kicker">
                        How it works
                    </div>

                    <h2 class="sf-section-title">
                        Get started in three steps.
                    </h2>

                    <p class="sf-section-desc">
                        Set up your workspace and start
                        organizing inventory right away.
                    </p>

                </div>


                <div class="row g-4 text-center">

                    <!-- Step 1 -->
                    <div class="col-md-4">

                        <div class="sf-step">

                            <span class="sf-step-number">
                                01
                            </span>

                            <h3>
                                Create an Account
                            </h3>

                            <p>
                                Sign up and access your
                                inventory workspace.
                            </p>

                        </div>

                    </div>


                    <!-- Step 2 -->
                    <div class="col-md-4">

                        <div class="sf-step">

                            <span class="sf-step-number">
                                02
                            </span>

                            <h3>
                                Add Your Products
                            </h3>

                            <p>
                                Create categories and add
                                your product information.
                            </p>

                        </div>

                    </div>


                    <!-- Step 3 -->
                    <div class="col-md-4">

                        <div class="sf-step">

                            <span class="sf-step-number">
                                03
                            </span>

                            <h3>
                                Track Your Stock
                            </h3>

                            <p>
                                See what's available and
                                what needs attention.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </section>


        <!-- =====================================
             FINAL CALL TO ACTION
        ====================================== -->

        <section class="sf-cta-section">

            <div class="container">

                <div class="sf-cta">

                    <h2>
                        Ready to simplify your inventory?
                    </h2>

                    <p>
                        Bring your products, categories,
                        and stock tracking into one
                        organized place.
                    </p>

                    <a href="/inventory_management/auth/register.php"
                       class="sf-btn sf-btn-primary">

                        Create Your Account

                        <i class="bi bi-arrow-right"
                           aria-hidden="true"></i>

                    </a>

                </div>

            </div>

        </section>

    </main>

</div>


<?php
    
?>
