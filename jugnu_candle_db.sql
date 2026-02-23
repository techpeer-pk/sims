-- =====================================================
-- JUGNU CANDLE - Inventory Management System Database
-- =====================================================

-- Drop database if exists and create fresh
DROP DATABASE IF EXISTS datoqycl_jugnu_candle;
CREATE DATABASE datoqycl_jugnu_candle CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE datoqycl_jugnu_candle;

-- =====================================================
-- 1. USERS & AUTHENTICATION
-- =====================================================

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role ENUM('admin', 'stock_manager', 'sales') DEFAULT 'sales',
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_username (username),
    INDEX idx_email (email)
) ENGINE=InnoDB;

-- =====================================================
-- 2. RAW MATERIALS MANAGEMENT
-- =====================================================

CREATE TABLE raw_materials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    material_code VARCHAR(50) UNIQUE NOT NULL,
    material_name VARCHAR(200) NOT NULL,
    description TEXT,
    unit ENUM('kg', 'gram', 'liter', 'ml', 'piece', 'meter') NOT NULL,
    min_stock_level DECIMAL(10,2) DEFAULT 0,
    current_stock DECIMAL(10,2) DEFAULT 0,
    unit_price DECIMAL(10,2) DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_material_code (material_code)
) ENGINE=InnoDB;

-- =====================================================
-- 3. SUPPLIERS
-- =====================================================

CREATE TABLE suppliers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    supplier_code VARCHAR(50) UNIQUE NOT NULL,
    supplier_name VARCHAR(200) NOT NULL,
    contact_person VARCHAR(100),
    phone VARCHAR(20),
    email VARCHAR(100),
    address TEXT,
    city VARCHAR(100),
    state VARCHAR(100),
    pincode VARCHAR(10),
    gstin VARCHAR(15),
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_supplier_code (supplier_code)
) ENGINE=InnoDB;

-- =====================================================
-- 4. RAW MATERIAL STOCK IN (PURCHASES)
-- =====================================================

CREATE TABLE raw_material_stock_in (
    id INT AUTO_INCREMENT PRIMARY KEY,
    transaction_code VARCHAR(50) UNIQUE NOT NULL,
    supplier_id INT,
    material_id INT NOT NULL,
    quantity DECIMAL(10,2) NOT NULL,
    unit_price DECIMAL(10,2) NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    invoice_number VARCHAR(100),
    invoice_date DATE,
    notes TEXT,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (supplier_id) REFERENCES suppliers(id) ON DELETE SET NULL,
    FOREIGN KEY (material_id) REFERENCES raw_materials(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_transaction_code (transaction_code),
    INDEX idx_invoice_date (invoice_date)
) ENGINE=InnoDB;

-- =====================================================
-- 5. RAW MATERIAL STOCK OUT (PRODUCTION USE)
-- =====================================================

CREATE TABLE raw_material_stock_out (
    id INT AUTO_INCREMENT PRIMARY KEY,
    transaction_code VARCHAR(50) UNIQUE NOT NULL,
    material_id INT NOT NULL,
    quantity DECIMAL(10,2) NOT NULL,
    purpose VARCHAR(255) DEFAULT 'Production',
    production_batch_code VARCHAR(50),
    notes TEXT,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (material_id) REFERENCES raw_materials(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_transaction_code (transaction_code),
    INDEX idx_batch_code (production_batch_code)
) ENGINE=InnoDB;

-- =====================================================
-- 6. FINISHED PRODUCTS (CANDLES)
-- =====================================================

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_code VARCHAR(50) UNIQUE NOT NULL,
    product_name VARCHAR(200) NOT NULL,
    description TEXT,
    category VARCHAR(100),
    size VARCHAR(50),
    fragrance VARCHAR(100),
    color VARCHAR(50),
    unit_price DECIMAL(10,2) NOT NULL,
    wholesale_price DECIMAL(10,2),
    min_stock_level INT DEFAULT 0,
    current_stock INT DEFAULT 0,
    shopify_product_id VARCHAR(100),
    shopify_variant_id VARCHAR(100),
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_product_code (product_code),
    INDEX idx_shopify_product (shopify_product_id)
) ENGINE=InnoDB;

-- =====================================================
-- 7. FINISHED PRODUCT STOCK IN (PRODUCTION)
-- =====================================================

CREATE TABLE product_stock_in (
    id INT AUTO_INCREMENT PRIMARY KEY,
    transaction_code VARCHAR(50) UNIQUE NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    production_batch_code VARCHAR(50),
    production_date DATE,
    production_cost DECIMAL(10,2),
    notes TEXT,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_transaction_code (transaction_code),
    INDEX idx_batch_code (production_batch_code)
) ENGINE=InnoDB;

-- =====================================================
-- 8. STOCKISTS / DISTRIBUTORS
-- =====================================================

CREATE TABLE stockists (
    id INT AUTO_INCREMENT PRIMARY KEY,
    stockist_code VARCHAR(50) UNIQUE NOT NULL,
    stockist_name VARCHAR(200) NOT NULL,
    contact_person VARCHAR(100),
    phone VARCHAR(20),
    email VARCHAR(100),
    address TEXT,
    city VARCHAR(100),
    state VARCHAR(100),
    pincode VARCHAR(10),
    gstin VARCHAR(15),
    credit_limit DECIMAL(10,2) DEFAULT 0,
    outstanding_balance DECIMAL(10,2) DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_stockist_code (stockist_code)
) ENGINE=InnoDB;

-- =====================================================
-- 9. CUSTOMERS
-- =====================================================

CREATE TABLE customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_code VARCHAR(50) UNIQUE NOT NULL,
    customer_name VARCHAR(200) NOT NULL,
    phone VARCHAR(20),
    email VARCHAR(100),
    address TEXT,
    city VARCHAR(100),
    state VARCHAR(100),
    pincode VARCHAR(10),
    gstin VARCHAR(15),
    customer_type ENUM('retail', 'wholesale', 'online') DEFAULT 'retail',
    shopify_customer_id VARCHAR(100),
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_customer_code (customer_code),
    INDEX idx_shopify_customer (shopify_customer_id)
) ENGINE=InnoDB;

-- =====================================================
-- 10. SALES ORDERS
-- =====================================================

CREATE TABLE sales_orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_number VARCHAR(50) UNIQUE NOT NULL,
    order_date DATE NOT NULL,
    customer_id INT,
    stockist_id INT,
    order_type ENUM('direct', 'stockist', 'online') NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    discount DECIMAL(10,2) DEFAULT 0,
    tax_amount DECIMAL(10,2) DEFAULT 0,
    shipping_charges DECIMAL(10,2) DEFAULT 0,
    total_amount DECIMAL(10,2) NOT NULL,
    payment_status ENUM('pending', 'partial', 'paid') DEFAULT 'pending',
    payment_method VARCHAR(50),
    order_status ENUM('pending', 'processing', 'packed', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    shopify_order_id VARCHAR(100),
    notes TEXT,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE SET NULL,
    FOREIGN KEY (stockist_id) REFERENCES stockists(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_order_number (order_number),
    INDEX idx_order_date (order_date),
    INDEX idx_shopify_order (shopify_order_id)
) ENGINE=InnoDB;

-- =====================================================
-- 11. SALES ORDER ITEMS
-- =====================================================

CREATE TABLE sales_order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    unit_price DECIMAL(10,2) NOT NULL,
    discount DECIMAL(10,2) DEFAULT 0,
    tax_rate DECIMAL(5,2) DEFAULT 0,
    total_price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES sales_orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    INDEX idx_order_id (order_id)
) ENGINE=InnoDB;

-- =====================================================
-- 12. DELIVERY CHALLANS
-- =====================================================

CREATE TABLE delivery_challans (
    id INT AUTO_INCREMENT PRIMARY KEY,
    challan_number VARCHAR(50) UNIQUE NOT NULL,
    challan_date DATE NOT NULL,
    order_id INT,
    stockist_id INT,
    customer_id INT,
    delivery_address TEXT,
    transport_mode VARCHAR(100),
    vehicle_number VARCHAR(50),
    lr_number VARCHAR(100),
    challan_status ENUM('pending', 'in_transit', 'delivered', 'returned') DEFAULT 'pending',
    delivered_date DATE,
    received_by VARCHAR(100),
    notes TEXT,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES sales_orders(id) ON DELETE SET NULL,
    FOREIGN KEY (stockist_id) REFERENCES stockists(id) ON DELETE SET NULL,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_challan_number (challan_number),
    INDEX idx_challan_date (challan_date)
) ENGINE=InnoDB;

-- =====================================================
-- 13. DELIVERY CHALLAN ITEMS
-- =====================================================

CREATE TABLE delivery_challan_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    challan_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    FOREIGN KEY (challan_id) REFERENCES delivery_challans(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    INDEX idx_challan_id (challan_id)
) ENGINE=InnoDB;

-- =====================================================
-- 14. PAYMENTS
-- =====================================================

CREATE TABLE payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    payment_number VARCHAR(50) UNIQUE NOT NULL,
    payment_date DATE NOT NULL,
    order_id INT,
    customer_id INT,
    stockist_id INT,
    amount DECIMAL(10,2) NOT NULL,
    payment_method ENUM('cash', 'card', 'upi', 'bank_transfer', 'cheque') NOT NULL,
    transaction_reference VARCHAR(100),
    notes TEXT,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES sales_orders(id) ON DELETE SET NULL,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE SET NULL,
    FOREIGN KEY (stockist_id) REFERENCES stockists(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_payment_number (payment_number),
    INDEX idx_payment_date (payment_date)
) ENGINE=InnoDB;

-- =====================================================
-- 15. STOCK TRANSFER TO STOCKISTS
-- =====================================================

CREATE TABLE stockist_stock_transfer (
    id INT AUTO_INCREMENT PRIMARY KEY,
    transfer_number VARCHAR(50) UNIQUE NOT NULL,
    transfer_date DATE NOT NULL,
    stockist_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    challan_id INT,
    notes TEXT,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (stockist_id) REFERENCES stockists(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (challan_id) REFERENCES delivery_challans(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_transfer_number (transfer_number),
    INDEX idx_stockist_id (stockist_id)
) ENGINE=InnoDB;

-- =====================================================
-- 16. SHOPIFY SYNC LOG
-- =====================================================

CREATE TABLE shopify_sync_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sync_type ENUM('products', 'orders', 'customers', 'inventory') NOT NULL,
    sync_status ENUM('success', 'failed', 'partial') NOT NULL,
    records_processed INT DEFAULT 0,
    error_message TEXT,
    sync_data JSON,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_sync_type (sync_type),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB;

-- =====================================================
-- 17. SYSTEM SETTINGS
-- =====================================================

CREATE TABLE system_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT,
    setting_type ENUM('text', 'number', 'boolean', 'json') DEFAULT 'text',
    description VARCHAR(255),
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================
-- INSERT DEFAULT DATA
-- =====================================================

-- Default Admin User (Password: admin123)
INSERT INTO users (username, email, password, full_name, role) VALUES
('admin', 'admin@jugnucandle.com', '$2y$10$dBvzj6l6.skZ8q3Xf8Zj.OCRD.yWEdtMNdoKLIQAvVl4/uQh3ow/O', 'Admin User', 'admin'),
('stock_manager', 'stock@jugnucandle.com', '$2y$10$dBvzj6l6.skZ8q3Xf8Zj.OCRD.yWEdtMNdoKLIQAvVl4/uQh3ow/O', 'Stock Manager', 'stock_manager'),
('sales_user', 'sales@jugnucandle.com', '$2y$10$dBvzj6l6.skZ8q3Xf8Zj.OCRD.yWEdtMNdoKLIQAvVl4/uQh3ow/O', 'Sales User', 'sales');

-- Sample Raw Materials
INSERT INTO raw_materials (material_code, material_name, unit, min_stock_level, current_stock, unit_price) VALUES
('RM001', 'Paraffin Wax', 'kg', 50, 100, 150),
('RM002', 'Soy Wax', 'kg', 30, 75, 250),
('RM003', 'Beeswax', 'kg', 20, 40, 450),
('RM004', 'Cotton Wick - Small', 'meter', 500, 1000, 2),
('RM005', 'Cotton Wick - Medium', 'meter', 500, 1000, 3),
('RM006', 'Lavender Fragrance Oil', 'ml', 2000, 5000, 0.80),
('RM007', 'Vanilla Fragrance Oil', 'ml', 2000, 5000, 0.75),
('RM008', 'Rose Fragrance Oil', 'ml', 2000, 5000, 0.90),
('RM009', 'Glass Jar - 200g', 'piece', 100, 250, 25),
('RM010', 'Metal Tin - 100g', 'piece', 100, 200, 15);

-- Sample Suppliers
INSERT INTO suppliers (supplier_code, supplier_name, contact_person, phone, city, state) VALUES
('SUP001', 'Wax Suppliers India', 'Rajesh Kumar', '9876543210', 'Mumbai', 'Maharashtra'),
('SUP002', 'Fragrance World', 'Priya Sharma', '9876543211', 'Delhi', 'Delhi'),
('SUP003', 'Packaging Solutions', 'Amit Patel', '9876543212', 'Ahmedabad', 'Gujarat');

-- Sample Products
INSERT INTO products (product_code, product_name, category, size, fragrance, unit_price, wholesale_price, min_stock_level, current_stock) VALUES
('PROD001', 'Lavender Bliss Candle', 'Scented', '200g', 'Lavender', 350, 280, 20, 50),
('PROD002', 'Vanilla Dreams Candle', 'Scented', '200g', 'Vanilla', 350, 280, 20, 45),
('PROD003', 'Rose Garden Candle', 'Scented', '200g', 'Rose', 400, 320, 15, 30),
('PROD004', 'Lavender Mini Tin', 'Scented', '100g', 'Lavender', 180, 140, 30, 60),
('PROD005', 'Unscented Pillar Candle', 'Pillar', '500g', 'Unscented', 250, 200, 25, 40);

-- Sample Stockists
INSERT INTO stockists (stockist_code, stockist_name, contact_person, phone, city, state, credit_limit) VALUES
('STK001', 'Delhi Home Decor', 'Vikram Singh', '9123456789', 'Delhi', 'Delhi', 50000),
('STK002', 'Mumbai Gift Shop', 'Neha Verma', '9123456790', 'Mumbai', 'Maharashtra', 75000),
('STK003', 'Bangalore Lifestyle', 'Arjun Reddy', '9123456791', 'Bangalore', 'Karnataka', 60000);

-- Sample Customers
INSERT INTO customers (customer_code, customer_name, phone, city, customer_type) VALUES
('CUST001', 'Aarti Mehta', '9988776655', 'Mumbai', 'retail'),
('CUST002', 'Rohit Shah', '9988776656', 'Delhi', 'retail'),
('CUST003', 'Wedding Planners Co.', '9988776657', 'Bangalore', 'wholesale');

-- System Settings
INSERT INTO system_settings (setting_key, setting_value, setting_type, description) VALUES
('company_name', 'Jugnu Candle', 'text', 'Company Name'),
('company_address', 'Karachi, Sindh, Pakistan', 'text', 'Company Address'),
('gst_number', '', 'text', 'GST Number'),
('currency', 'PKR', 'text', 'Currency Symbol'),
('tax_rate', '18', 'number', 'Default Tax Rate (%)'),
('low_stock_alert', '1', 'boolean', 'Enable Low Stock Alerts'),
('shopify_enabled', '0', 'boolean', 'Shopify Integration Enabled'),
('shopify_api_key', '', 'text', 'Shopify API Key'),
('shopify_store_url', '', 'text', 'Shopify Store URL');

-- =====================================================
-- VIEWS FOR REPORTING
-- =====================================================

-- Current Stock Summary View
CREATE VIEW v_current_stock_summary AS
SELECT 
    p.id,
    p.product_code,
    p.product_name,
    p.category,
    p.current_stock,
    p.min_stock_level,
    CASE 
        WHEN p.current_stock <= p.min_stock_level THEN 'Low Stock'
        WHEN p.current_stock <= (p.min_stock_level * 1.5) THEN 'Medium Stock'
        ELSE 'Good Stock'
    END as stock_status,
    p.unit_price,
    (p.current_stock * p.unit_price) as stock_value
FROM products p
WHERE p.is_active = 1;

-- Raw Materials Stock Summary
CREATE VIEW v_raw_materials_stock AS
SELECT 
    rm.id,
    rm.material_code,
    rm.material_name,
    rm.unit,
    rm.current_stock,
    rm.min_stock_level,
    CASE 
        WHEN rm.current_stock <= rm.min_stock_level THEN 'Low Stock'
        WHEN rm.current_stock <= (rm.min_stock_level * 1.5) THEN 'Medium Stock'
        ELSE 'Good Stock'
    END as stock_status,
    rm.unit_price,
    (rm.current_stock * rm.unit_price) as stock_value
FROM raw_materials rm
WHERE rm.is_active = 1;

-- Sales Summary View
CREATE VIEW v_sales_summary AS
SELECT 
    DATE(so.order_date) as sale_date,
    COUNT(so.id) as total_orders,
    SUM(so.total_amount) as total_sales,
    SUM(so.discount) as total_discount,
    AVG(so.total_amount) as average_order_value
FROM sales_orders so
GROUP BY DATE(so.order_date);

-- =====================================================
-- TRIGGERS FOR AUTO STOCK UPDATES
-- =====================================================

DELIMITER //

-- Trigger: Update raw material stock on STOCK IN
CREATE TRIGGER trg_raw_material_stock_in
AFTER INSERT ON raw_material_stock_in
FOR EACH ROW
BEGIN
    UPDATE raw_materials 
    SET current_stock = current_stock + NEW.quantity,
        unit_price = NEW.unit_price
    WHERE id = NEW.material_id;
END//

-- Trigger: Update raw material stock on STOCK OUT
CREATE TRIGGER trg_raw_material_stock_out
AFTER INSERT ON raw_material_stock_out
FOR EACH ROW
BEGIN
    UPDATE raw_materials 
    SET current_stock = current_stock - NEW.quantity
    WHERE id = NEW.material_id;
END//

-- Trigger: Update product stock on STOCK IN
CREATE TRIGGER trg_product_stock_in
AFTER INSERT ON product_stock_in
FOR EACH ROW
BEGIN
    UPDATE products 
    SET current_stock = current_stock + NEW.quantity
    WHERE id = NEW.product_id;
END//

-- Trigger: Update product stock on SALES
CREATE TRIGGER trg_sales_order_stock_out
AFTER INSERT ON sales_order_items
FOR EACH ROW
BEGIN
    UPDATE products 
    SET current_stock = current_stock - NEW.quantity
    WHERE id = NEW.product_id;
END//

-- Trigger: Update stockist outstanding balance
CREATE TRIGGER trg_update_stockist_balance
AFTER INSERT ON sales_orders
FOR EACH ROW
BEGIN
    IF NEW.stockist_id IS NOT NULL THEN
        UPDATE stockists 
        SET outstanding_balance = outstanding_balance + NEW.total_amount
        WHERE id = NEW.stockist_id;
    END IF;
END//

-- Trigger: Reduce stockist balance on payment
CREATE TRIGGER trg_reduce_stockist_balance
AFTER INSERT ON payments
FOR EACH ROW
BEGIN
    IF NEW.stockist_id IS NOT NULL THEN
        UPDATE stockists 
        SET outstanding_balance = outstanding_balance - NEW.amount
        WHERE id = NEW.stockist_id;
    END IF;
END//

DELIMITER ;

-- =====================================================
-- END OF DATABASE SCHEMA
-- =====================================================
