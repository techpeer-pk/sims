<nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse">
    <div class="position-sticky pt-3">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link active" href="index.php">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
            </li>
            
            <li class="nav-item">
                <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted">
                    <span>INVENTORY</span>
                </h6>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="inventory/products.php">
                    <i class="bi bi-box-seam"></i> Products
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="inventory/raw-materials.php">
                    <i class="bi bi-basket2"></i> Raw Materials
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="inventory/stock-in.php">
                    <i class="bi bi-arrow-down-circle"></i> Stock IN
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="inventory/stock-out.php">
                    <i class="bi bi-arrow-up-circle"></i> Stock OUT
                </a>
            </li>
            
            <li class="nav-item">
                <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted">
                    <span>SALES</span>
                </h6>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="sales/orders.php">
                    <i class="bi bi-cart"></i> Sales Orders
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="sales/customers.php">
                    <i class="bi bi-people"></i> Customers
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="sales/payments.php">
                    <i class="bi bi-credit-card"></i> Payments
                </a>
            </li>
            
            <li class="nav-item">
                <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted">
                    <span>DISTRIBUTION</span>
                </h6>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="distribution/stockists.php">
                    <i class="bi bi-shop"></i> Stockists
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="distribution/challans.php">
                    <i class="bi bi-receipt"></i> Delivery Challans
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="distribution/stock-transfer.php">
                    <i class="bi bi-truck"></i> Stock Transfer
                </a>
            </li>
            
            <li class="nav-item">
                <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted">
                    <span>REPORTS</span>
                </h6>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="reports/sales-report.php">
                    <i class="bi bi-graph-up"></i> Sales Report
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="reports/stock-report.php">
                    <i class="bi bi-bar-chart"></i> Stock Report
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="reports/stockist-report.php">
                    <i class="bi bi-file-earmark-text"></i> Stockist Report
                </a>
            </li>
            
            <?php if ($auth->hasRole('admin')): ?>
            <li class="nav-item">
                <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted">
                    <span>ADMIN</span>
                </h6>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="admin/users.php">
                    <i class="bi bi-person-badge"></i> Users
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="admin/suppliers.php">
                    <i class="bi bi-building"></i> Suppliers
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="admin/settings.php">
                    <i class="bi bi-gear"></i> Settings
                </a>
            </li>
            <?php if (SHOPIFY_ENABLED): ?>
            <li class="nav-item">
                <a class="nav-link" href="admin/shopify-sync.php">
                    <i class="bi bi-arrow-repeat"></i> Shopify Sync
                </a>
            </li>
            <?php endif; ?>
            <?php endif; ?>
        </ul>
    </div>
</nav>
