<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow">
    <div class="container-fluid">
        <!-- Brand -->
        <a class="navbar-brand" href="/">
            <i class="bi bi-fire"></i> Jugnu Candle
        </a>
        
        <!-- Toggler for mobile -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <!-- Navbar Content -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <!-- Dashboard -->
                <li class="nav-item">
                    <a class="nav-link active" href="index.php">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                </li>
                
                <!-- Inventory Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="inventoryDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-box-seam"></i> Inventory
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="inventoryDropdown">
                        <li><a class="dropdown-item" href="inventory/products.php"><i class="bi bi-box-seam"></i> Products</a></li>
                        <li><a class="dropdown-item" href="inventory/raw-materials.php"><i class="bi bi-basket2"></i> Raw Materials</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="inventory/stock-in.php"><i class="bi bi-arrow-down-circle"></i> Stock IN</a></li>
                        <li><a class="dropdown-item" href="inventory/stock-out.php"><i class="bi bi-arrow-up-circle"></i> Stock OUT</a></li>
                    </ul>
                </li>
                
                <!-- Sales Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="salesDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-cart"></i> Sales
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="salesDropdown">
                        <li><a class="dropdown-item" href="sales/orders.php"><i class="bi bi-cart"></i> Sales Orders</a></li>
                        <li><a class="dropdown-item" href="sales/customers.php"><i class="bi bi-people"></i> Customers</a></li>
                        <li><a class="dropdown-item" href="sales/payments.php"><i class="bi bi-credit-card"></i> Payments</a></li>
                    </ul>
                </li>
                
                <!-- Distribution Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="distributionDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-truck"></i> Distribution
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="distributionDropdown">
                        <li><a class="dropdown-item" href="distribution/stockists.php"><i class="bi bi-shop"></i> Stockists</a></li>
                        <li><a class="dropdown-item" href="distribution/challans.php"><i class="bi bi-receipt"></i> Delivery Challans</a></li>
                        <li><a class="dropdown-item" href="distribution/stock-transfer.php"><i class="bi bi-truck"></i> Stock Transfer</a></li>
                    </ul>
                </li>
                
                <!-- Reports Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="reportsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-graph-up"></i> Reports
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="reportsDropdown">
                        <li><a class="dropdown-item" href="reports/sales-report.php"><i class="bi bi-graph-up"></i> Sales Report</a></li>
                        <li><a class="dropdown-item" href="reports/stock-report.php"><i class="bi bi-bar-chart"></i> Stock Report</a></li>
                        <li><a class="dropdown-item" href="reports/stockist-report.php"><i class="bi bi-file-earmark-text"></i> Stockist Report</a></li>
                    </ul>
                </li>
                
                <!-- Admin Dropdown (Conditional) -->
                <?php if ($auth->hasRole('admin')): ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="adminDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-gear"></i> Admin
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="adminDropdown">
                        <li><a class="dropdown-item" href="admin/users.php"><i class="bi bi-person-badge"></i> Users</a></li>
                        <li><a class="dropdown-item" href="admin/suppliers.php"><i class="bi bi-building"></i> Suppliers</a></li>
                        <li><a class="dropdown-item" href="admin/settings.php"><i class="bi bi-gear"></i> Settings</a></li>
                        <?php if (SHOPIFY_ENABLED): ?>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="admin/shopify-sync.php"><i class="bi bi-arrow-repeat"></i> Shopify Sync</a></li>
                        <?php endif; ?>
                    </ul>
                </li>
                <?php endif; ?>
            </ul>
            
            <!-- User Profile Dropdown (Right side) -->
            <ul class="navbar-nav">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-person-circle"></i> <?php echo $user['full_name']; ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                        <li><a class="dropdown-item" href="profile.php"><i class="bi bi-person"></i> Profile</a></li>
                        <li><a class="dropdown-item" href="settings.php"><i class="bi bi-gear"></i> Settings</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="/logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>


<!--<nav class="navbar navbar-dark sticky-top bg-dark flex-md-nowrap p-0 shadow">-->
<!--    <a class="navbar-brand col-md-12 col-lg-2 me-0 px-3" href="index.php">-->
<!--        <i class="bi bi-fire"></i> Jugnu Candle-->
<!--    </a>-->
<!--    <button class="navbar-toggler position-absolute d-md-none collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu">-->
<!--        <span class="navbar-toggler-icon"></span>-->
<!--    </button>-->
<!--    <div class="navbar-nav">-->
<!--        <div class="nav-item text-nowrap">-->
<!--            <div class="dropdown">-->
<!--                <a class="nav-link px-3 dropdown-toggle text-white" href="#" role="button" data-bs-toggle="dropdown">-->
<!--                    <i class="bi bi-person-circle"></i> <?php echo $user['full_name']; ?>-->
<!--                </a>-->
<!--                <ul class="dropdown-menu dropdown-menu-end">-->
<!--                    <li><a class="dropdown-item" href="profile.php"><i class="bi bi-person"></i> Profile</a></li>-->
<!--                    <li><a class="dropdown-item" href="settings.php"><i class="bi bi-gear"></i> Settings</a></li>-->
<!--                    <li><hr class="dropdown-divider"></li>-->
<!--                    <li><a class="dropdown-item" href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>-->
<!--                </ul>-->
<!--            </div>-->
<!--        </div>-->
<!--    </div>-->
<!--</nav>-->
<!--<!DOCTYPE html>-->
<!--<html lang="en">-->
<!--<head>-->
<!--    <meta charset="UTF-8">-->
<!--    <meta name="viewport" content="width=device-width, initial-scale=1.0">-->
<!--    <meta http-equiv="X-UA-Compatible" content="IE=edge">-->
<!--    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' : ''; ?>Jugnu Candle SIMS</title>-->
    
    <!-- Bootstrap 5 CSS -->
<!--    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">-->
    
    <!-- Bootstrap Icons -->
<!--    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">-->
    
    <!-- Google Fonts -->
<!--    <link rel="preconnect" href="https://fonts.googleapis.com">-->
<!--    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>-->
<!--    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">-->
    
    <!-- Custom Navbar Styles -->
<!--    <link rel="stylesheet" href="assets/css/navbar-complete-styles.css">-->
    
    <!-- Additional Custom Styles (if any) -->
<!--    <?php if(isset($additionalCSS)): ?>-->
<!--        <?php foreach($additionalCSS as $css): ?>-->
<!--            <link rel="stylesheet" href="<?php echo $css; ?>">-->
<!--        <?php endforeach; ?>-->
<!--    <?php endif; ?>-->
<!--</head>-->
<!--<body>-->

<!-- Main Navigation Bar -->
<!--<nav class="navbar navbar-dark sticky-top bg-dark flex-md-nowrap p-0 shadow">-->
    <!-- Brand/Logo Section -->
<!--    <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3" href="index.php">-->
<!--        <i class="bi bi-fire"></i>-->
<!--        <span>Jugnu Candle</span>-->
<!--    </a>-->
    
    <!-- Mobile Menu Toggle Button -->
<!--    <button class="navbar-toggler position-absolute d-md-none collapsed" -->
<!--            type="button" -->
<!--            data-bs-toggle="collapse" -->
<!--            data-bs-target="#sidebarMenu" -->
<!--            aria-controls="sidebarMenu" -->
<!--            aria-expanded="false" -->
<!--            aria-label="Toggle navigation">-->
<!--        <span class="navbar-toggler-icon"></span>-->
<!--    </button>-->
    
    <!-- User Section (Right Side) -->
<!--    <div class="navbar-nav">-->
<!--        <div class="nav-item text-nowrap">-->
<!--            <div class="dropdown">-->
<!--                <a class="nav-link px-3 dropdown-toggle text-white" -->
<!--                   href="#" -->
<!--                   role="button" -->
<!--                   id="userDropdown"-->
<!--                   data-bs-toggle="dropdown" -->
<!--                   aria-expanded="false">-->
<!--                    <i class="bi bi-person-circle"></i>-->
<!--                    <span><?php echo htmlspecialchars($user['full_name'] ?? 'Admin User', ENT_QUOTES, 'UTF-8'); ?></span>-->
<!--                </a>-->
<!--                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">-->
<!--                    <li>-->
<!--                        <a class="dropdown-item" href="profile.php">-->
<!--                            <i class="bi bi-person"></i> Profile-->
<!--                        </a>-->
<!--                    </li>-->
<!--                    <li>-->
<!--                        <a class="dropdown-item" href="settings.php">-->
<!--                            <i class="bi bi-gear"></i> Settings-->
<!--                        </a>-->
<!--                    </li>-->
<!--                    <li><hr class="dropdown-divider"></li>-->
<!--                    <li>-->
<!--                        <a class="dropdown-item" href="logout.php">-->
<!--                            <i class="bi bi-box-arrow-right"></i> Logout-->
<!--                        </a>-->
<!--                    </li>-->
<!--                </ul>-->
<!--            </div>-->
<!--        </div>-->
<!--    </div>-->
<!--</nav>-->

<!-- Optional: Scroll Detection Script -->
<!--<script>-->
<!--// Add 'scrolled' class to navbar on scroll-->
<!--window.addEventListener('scroll', function() {-->
<!--    const navbar = document.querySelector('.navbar');-->
<!--    if (window.scrollY > 50) {-->
<!--        navbar.classList.add('scrolled');-->
<!--    } else {-->
<!--        navbar.classList.remove('scrolled');-->
<!--    }-->
<!--});-->
<!--</script>-->