<?php
require_once 'config.php';
require_once 'classes/Database.php';
require_once 'classes/Auth.php';

$db = new Database();
$auth = new Auth($db);

// Require login
$auth->requireLogin();
$user = $auth->getUser();

// Fetch dashboard statistics
$stats = [
    'total_products' => $db->fetchOne("SELECT COUNT(*) as count FROM products WHERE is_active = 1")['count'],
    'low_stock_products' => $db->fetchOne("SELECT COUNT(*) as count FROM products WHERE current_stock <= min_stock_level AND is_active = 1")['count'],
    'total_raw_materials' => $db->fetchOne("SELECT COUNT(*) as count FROM raw_materials WHERE is_active = 1")['count'],
    'low_stock_materials' => $db->fetchOne("SELECT COUNT(*) as count FROM raw_materials WHERE current_stock <= min_stock_level AND is_active = 1")['count'],
    'pending_orders' => $db->fetchOne("SELECT COUNT(*) as count FROM sales_orders WHERE order_status IN ('pending', 'processing')")['count'],
    'total_stockists' => $db->fetchOne("SELECT COUNT(*) as count FROM stockists WHERE is_active = 1")['count'],
];

// Today's sales
$today_sales = $db->fetchOne("SELECT COALESCE(SUM(total_amount), 0) as total FROM sales_orders WHERE DATE(order_date) = CURDATE()")['total'];

// This month's sales
$month_sales = $db->fetchOne("SELECT COALESCE(SUM(total_amount), 0) as total FROM sales_orders WHERE MONTH(order_date) = MONTH(CURDATE()) AND YEAR(order_date) = YEAR(CURDATE())")['total'];

// Recent orders
$recent_orders = $db->fetchAll("SELECT so.*, 
    COALESCE(c.customer_name, s.stockist_name) as buyer_name
    FROM sales_orders so
    LEFT JOIN customers c ON so.customer_id = c.id
    LEFT JOIN stockists s ON so.stockist_id = s.id
    ORDER BY so.created_at DESC LIMIT 5");

// Low stock products
$low_stock = $db->fetchAll("SELECT * FROM products WHERE current_stock <= min_stock_level AND is_active = 1 LIMIT 5");

// Low stock raw materials
$low_stock_materials = $db->fetchAll("SELECT * FROM raw_materials WHERE current_stock <= min_stock_level AND is_active = 1 LIMIT 5");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?php echo APP_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="container-fluid">
        <div class="row">
            <?php include 'includes/sidebar.php'; ?>
            
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2"><i class="bi bi-speedometer2"></i> Dashboard</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="btn-group me-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-calendar"></i> Today
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Statistics Cards -->
                <div class="row mb-4">
                    <div class="col-xl-3 col-md-6 mb-3">
                        <div class="card border-left-primary shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                            Total Products
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $stats['total_products']; ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="bi bi-box-seam text-primary" style="font-size: 2rem;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-xl-3 col-md-6 mb-3">
                        <div class="card border-left-warning shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                            Low Stock Alert
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $stats['low_stock_products']; ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="bi bi-exclamation-triangle text-warning" style="font-size: 2rem;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-xl-3 col-md-6 mb-3">
                        <div class="card border-left-success shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                            Today's Sales
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo CURRENCY . ' ' . number_format($today_sales, 2); ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="bi bi-currency-dollar text-success" style="font-size: 2rem;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-xl-3 col-md-6 mb-3">
                        <div class="card border-left-info shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                            Pending Orders
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $stats['pending_orders']; ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="bi bi-clipboard-check text-info" style="font-size: 2rem;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Second Row Stats -->
                <div class="row mb-4">
                    <div class="col-xl-3 col-md-6 mb-3">
                        <div class="card bg-gradient-primary text-white shadow">
                            <div class="card-body">
                                <i class="bi bi-basket2"></i> Raw Materials
                                <div class="h5 mt-2"><?php echo $stats['total_raw_materials']; ?></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-3">
                        <div class="card bg-gradient-warning text-white shadow">
                            <div class="card-body">
                                <i class="bi bi-exclamation-circle"></i> Low Raw Materials
                                <div class="h5 mt-2"><?php echo $stats['low_stock_materials']; ?></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-3">
                        <div class="card bg-gradient-success text-white shadow">
                            <div class="card-body">
                                <i class="bi bi-graph-up"></i> This Month Sales
                                <div class="h5 mt-2"><?php echo CURRENCY . ' ' . number_format($month_sales, 2); ?></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-3">
                        <div class="card bg-gradient-info text-white shadow">
                            <div class="card-body">
                                <i class="bi bi-people"></i> Total Stockists
                                <div class="h5 mt-2"><?php echo $stats['total_stockists']; ?></div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Tables Row -->
                <div class="row">
                    <!-- Recent Orders -->
                    <div class="col-lg-6 mb-4">
                        <div class="card shadow">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">
                                    <i class="bi bi-cart"></i> Recent Orders
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>Order #</th>
                                                <th>Buyer</th>
                                                <th>Amount</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($recent_orders as $order): ?>
                                            <tr>
                                                <td><?php echo $order['order_number']; ?></td>
                                                <td><?php echo $order['buyer_name']; ?></td>
                                                <td><?php echo CURRENCY . ' ' . number_format($order['total_amount'], 2); ?></td>
                                                <td><span class="badge bg-<?php echo $order['order_status'] == 'pending' ? 'warning' : 'success'; ?>"><?php echo ucfirst($order['order_status']); ?></span></td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                                <a href="sales/orders.php" class="btn btn-sm btn-primary mt-2">View All Orders</a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Low Stock Products -->
                    <div class="col-lg-6 mb-4">
                        <div class="card shadow">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-warning">
                                    <i class="bi bi-exclamation-triangle"></i> Low Stock Products
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>Product</th>
                                                <th>Current</th>
                                                <th>Min Level</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($low_stock as $product): ?>
                                            <tr>
                                                <td><?php echo $product['product_name']; ?></td>
                                                <td><span class="badge bg-danger"><?php echo $product['current_stock']; ?></span></td>
                                                <td><?php echo $product['min_stock_level']; ?></td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                                <a href="inventory/products.php" class="btn btn-sm btn-warning mt-2">View All Products</a>
                            </div>
                        </div>
                    </div>
                </div>
                
            </main>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</body>
</html>
