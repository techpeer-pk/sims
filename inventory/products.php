<?php
require_once '../config.php';
require_once '../classes/Database.php';
require_once '../classes/Auth.php';

$db = new Database();
$auth = new Auth($db);
$auth->requireLogin();
$user = $auth->getUser();

// Fetch all products
$products = $db->fetchAll("SELECT * FROM products");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Management - <?php echo APP_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="/assets/css/style.css" rel="stylesheet">
    <style>
        /* Table improvements */
        #productsTable {
            font-size: 14px;
        }
        #productsTable thead th {
            background-color: #f8f9fa;
            font-weight: 600;
            white-space: nowrap;
            vertical-align: middle;
        }
        #productsTable tbody td {
            vertical-align: middle;
        }
        .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        /* Card header improvements */
        .card-header h6 {
            margin-bottom: 0;
        }
        /* Stats cards */
        .text-xs {
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
        }
        /* Button group spacing */
        .btn-group .btn {
            margin: 0 2px;
        }
        /* Badge improvements */
        .badge {
            font-size: 0.75rem;
            padding: 0.35em 0.65em;
        }
        /* DataTable search box */
        .dataTables_filter input {
            margin-left: 0.5rem;
        }
        /* Responsive fixes */
        @media (max-width: 768px) {
            #productsTable {
                font-size: 12px;
            }
            .btn-sm {
                padding: 0.2rem 0.4rem;
                font-size: 0.75rem;
            }
        }
    </style>
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <div class="container-fluid">
        <div class="row">
            <?php include '../includes/sidebar.php'; ?>
            
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2"><i class="bi bi-box-seam"></i> Product Management</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addProductModal">
                            <i class="bi bi-plus-circle"></i> Add New Product
                        </button>
                    </div>
                </div>
                
                <!-- Quick Stats -->
                <div class="row mb-4">
                    <div class="col-md-3 mb-3">
                        <div class="card border-left-primary shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                            Total Products
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo count($products); ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="bi bi-box-seam text-primary" style="font-size: 2rem;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-3 mb-3">
                        <div class="card border-left-success shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                            In Stock
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            <?php 
                                            $inStock = 0;
                                            foreach($products as $p) {
                                                if($p['current_stock'] > $p['min_stock_level']) $inStock++;
                                            }
                                            echo $inStock;
                                            ?>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="bi bi-check-circle text-success" style="font-size: 2rem;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-3 mb-3">
                        <div class="card border-left-warning shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                            Low Stock
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            <?php 
                                            $lowStock = 0;
                                            foreach($products as $p) {
                                                if($p['current_stock'] <= $p['min_stock_level']) $lowStock++;
                                            }
                                            echo $lowStock;
                                            ?>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="bi bi-exclamation-triangle text-warning" style="font-size: 2rem;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-3 mb-3">
                        <div class="card border-left-info shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                            Stock Value
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            <?php 
                                            $totalValue = 0;
                                            foreach($products as $p) {
                                                $totalValue += ($p['current_stock'] * $p['unit_price']);
                                            }
                                            echo CURRENCY . ' ' . number_format($totalValue, 2);
                                            ?>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="bi bi-currency-dollar text-info" style="font-size: 2rem;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Products Table -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3 d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold text-primary">
                            <i class="bi bi-table"></i> All Products
                        </h6>
                        <span class="badge bg-primary"><?php echo count($products); ?> Products</span>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover table-striped" id="productsTable" style="width:100%">
                                <thead class="table-light">
                                    <tr>
                                        <th style="min-width: 100px;">Code</th>
                                        <th style="min-width: 150px;">Product Name</th>
                                        <th style="min-width: 100px;">Category</th>
                                        <th>Size</th>
                                        <th>Fragrance</th>
                                        <th style="min-width: 100px;">Price</th>
                                        <th style="min-width: 80px;">Stock</th>
                                        <th style="min-width: 80px;">Min</th>
                                        <th style="min-width: 100px;">Status</th>
                                        <th style="min-width: 150px;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($products as $product): ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($product['product_code']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($product['product_name']); ?></td>
                                        <td><span class="badge bg-info"><?php echo htmlspecialchars($product['category']); ?></span></td>
                                        <td><?php echo htmlspecialchars($product['size']); ?></td>
                                        <td><?php echo htmlspecialchars($product['fragrance']); ?></td>
                                        <td><strong><?php echo CURRENCY . ' ' . number_format($product['unit_price'], 2); ?></strong></td>
                                        <td class="text-center">
                                            <strong class="<?php echo $product['current_stock'] <= $product['min_stock_level'] ? 'text-danger' : 'text-success'; ?>">
                                                <?php echo $product['current_stock']; ?>
                                            </strong>
                                        </td>
                                        <td class="text-center"><?php echo $product['min_stock_level']; ?></td>
                                        <td class="text-center">
                                            <?php if ($product['current_stock'] <= $product['min_stock_level']): ?>
                                                <span class="badge bg-danger">Low Stock</span>
                                            <?php elseif ($product['current_stock'] <= $product['min_stock_level'] * 1.5): ?>
                                                <span class="badge bg-warning text-dark">Medium</span>
                                            <?php else: ?>
                                                <span class="badge bg-success">Good</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group" role="group">
                                                <button class="btn btn-sm btn-primary" title="Edit" onclick="alert('Phase 2 Feature - Coming Soon!')">
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                                <button class="btn btn-sm btn-info" title="View Details" onclick="alert('Phase 2 Feature - Coming Soon!')">
                                                    <i class="bi bi-eye"></i>
                                                </button>
                                                <button class="btn btn-sm btn-success" title="Add Stock" onclick="alert('Phase 2 Feature - Coming Soon!')">
                                                    <i class="bi bi-plus"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
                <!-- Coming Soon Notice -->
                <div class="alert alert-info mt-4">
                    <h5><i class="bi bi-info-circle"></i> Phase 2 Features Coming Soon:</h5>
                    <ul class="mb-0">
                        <li>✨ Add/Edit/Delete products with image upload</li>
                        <li>✨ Barcode generation and scanning</li>
                        <li>✨ Bulk import from CSV/Excel</li>
                        <li>✨ Product variants (colors, sizes)</li>
                        <li>✨ Cost tracking and profit margins</li>
                        <li>✨ Advanced filtering and search</li>
                    </ul>
                </div>
                
            </main>
        </div>
    </div>
    
    <!-- Add Product Modal -->
    <div class="modal fade" id="addProductModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-plus-circle"></i> Add New Product</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-warning">
                        <i class="bi bi-tools"></i> <strong>Phase 2 Feature</strong><br>
                        This functionality will be available in the next phase of development (Week 2).
                    </div>
                    <form>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Product Code</label>
                                <input type="text" class="form-control" placeholder="PROD001" disabled>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Product Name</label>
                                <input type="text" class="form-control" placeholder="Lavender Candle" disabled>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Category</label>
                                <select class="form-select" disabled>
                                    <option>Scented</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Size</label>
                                <input type="text" class="form-control" placeholder="200g" disabled>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-success" disabled>
                        <i class="bi bi-save"></i> Save Product
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#productsTable').DataTable({
                pageLength: 10,
                order: [[0, 'asc']],
                responsive: true,
                autoWidth: false,
                language: {
                    search: "Search products:",
                    lengthMenu: "Show _MENU_ products",
                    info: "Showing _START_ to _END_ of _TOTAL_ products",
                    infoEmpty: "No products found",
                    infoFiltered: "(filtered from _MAX_ total products)",
                    paginate: {
                        first: "First",
                        last: "Last",
                        next: "Next",
                        previous: "Previous"
                    }
                },
                columnDefs: [
                    { className: "text-center", targets: [6, 7, 8, 9] }
                ],
                dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rt<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p">>'
            });
        });
    </script>
</body>
</html>