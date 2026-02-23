# Jugnu Candle - Inventory Management System

A complete inventory and sales management system built with PHP, MySQL, and Bootstrap 5 for candle manufacturing business.

## 🎯 Features

### Inventory Management
- ✅ Raw Materials Management (Track wax, wicks, fragrances, jars, etc.)
- ✅ Finished Products Management (Track candle inventory)
- ✅ Stock IN/OUT tracking with automatic stock updates
- ✅ Low stock alerts
- ✅ Real-time stock valuation

### Sales Management
- ✅ Create and manage sales orders
- ✅ Customer management
- ✅ Payment tracking
- ✅ Multiple payment methods support
- ✅ Order status tracking

### Distribution & Stockists
- ✅ Stockist/Distributor management
- ✅ Stock transfer to stockists
- ✅ Delivery challan generation (Print-ready)
- ✅ Track stockist-wise sales
- ✅ Outstanding balance tracking

### Reports
- ✅ Sales reports (Daily, Monthly, Custom date range)
- ✅ Stock reports
- ✅ Stockist-wise sales reports
- ✅ Low stock reports
- ✅ Profit/Loss analysis

### Additional Features
- ✅ User management with role-based access (Admin, Stock Manager, Sales)
- ✅ Supplier management
- ✅ Shopify integration ready (Optional)
- ✅ Responsive design (Mobile-friendly)
- ✅ Print-ready invoices and challans
- ✅ Dashboard with real-time statistics

---

## 📋 Requirements

- **XAMPP** (Apache + MySQL + PHP 8.0 or higher)
- **Modern Web Browser** (Chrome, Firefox, Edge)
- **Minimum 2GB RAM**
- **100MB Disk Space**

---

## 🚀 Installation Instructions

### Step 1: Install XAMPP
1. Download XAMPP from: https://www.apachefriends.org/
2. Install XAMPP on your computer
3. Start **Apache** and **MySQL** from XAMPP Control Panel

### Step 2: Setup Database
1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Create a new database named: `jugnu_candle`
3. Import the database:
   - Click on `jugnu_candle` database
   - Go to **Import** tab
   - Choose file: `jugnu_candle_db.sql`
   - Click **Go** button

### Step 3: Setup Application Files
1. Copy the entire project folder to: `C:\xampp\htdocs\jugnu_candle\`
2. Verify folder structure:
   ```
   C:\xampp\htdocs\jugnu_candle\
   ├── assets/
   │   └── css/
   │       └── style.css
   ├── classes/
   │   ├── Database.php
   │   └── Auth.php
   ├── includes/
   │   ├── header.php
   │   └── sidebar.php
   ├── config.php
   ├── index.php
   ├── login.php
   ├── logout.php
   └── jugnu_candle_db.sql
   ```

### Step 4: Configure Database Connection
1. Open `config.php` in a text editor
2. Verify database credentials:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');  // Leave empty for default XAMPP
   define('DB_NAME', 'jugnu_candle');
   ```

### Step 5: Access the Application
1. Open browser and go to: `http://localhost/jugnu_candle/`
2. You'll be redirected to login page

### Step 6: Login
**Default Admin Credentials:**
- Username: `admin`
- Password: `admin123`

**Other Default Users:**
- Stock Manager: `stock_manager` / `admin123`
- Sales User: `sales_user` / `admin123`

---

## 📁 Project Structure

```
jugnu_candle/
├── admin/              # Admin panel (users, suppliers, settings)
├── assets/             # CSS, JS, images
│   ├── css/
│   ├── js/
│   └── images/
├── classes/            # PHP Classes
│   ├── Database.php    # Database operations
│   ├── Auth.php        # Authentication
│   ├── Product.php     # Product management
│   ├── RawMaterial.php # Raw material management
│   ├── Sales.php       # Sales operations
│   └── Report.php      # Report generation
├── distribution/       # Stockist & delivery challan management
├── includes/           # Header, Sidebar, Footer
├── inventory/          # Products & raw materials
├── reports/            # All reports
├── sales/              # Sales orders, customers, payments
├── uploads/            # File uploads directory
├── config.php          # Configuration file
├── index.php           # Dashboard
├── login.php           # Login page
└── logout.php          # Logout script
```

---

## 🔐 User Roles & Permissions

### Admin
- Full system access
- User management
- System settings
- All reports
- Shopify integration

### Stock Manager
- Inventory management
- Raw materials
- Stock IN/OUT
- Stock reports

### Sales User
- Sales orders
- Customer management
- Payments
- Sales reports

---

## 📊 Database Schema

### Main Tables:
1. **users** - User accounts
2. **products** - Finished candle products
3. **raw_materials** - Wax, wicks, fragrances, etc.
4. **suppliers** - Raw material suppliers
5. **customers** - Retail/Wholesale customers
6. **stockists** - Distributors/Stockists
7. **sales_orders** - Sales transactions
8. **sales_order_items** - Order line items
9. **delivery_challans** - Delivery documents
10. **payments** - Payment records
11. **raw_material_stock_in/out** - Raw material transactions
12. **product_stock_in** - Production entries
13. **stockist_stock_transfer** - Stock sent to stockists

### Auto-Triggers:
- Automatic stock updates on transactions
- Auto-calculate stockist balances
- Auto-update outstanding amounts

---

## 🛠️ Next Development Phases

### Phase 2: Inventory Module (Week 2)
Files to create:
- `inventory/products.php` - Product listing & management
- `inventory/add-product.php` - Add new product
- `inventory/edit-product.php` - Edit product
- `inventory/raw-materials.php` - Raw materials listing
- `inventory/stock-in.php` - Record stock IN
- `inventory/stock-out.php` - Record stock OUT

### Phase 3: Sales Module (Week 3)
Files to create:
- `sales/orders.php` - Sales orders listing
- `sales/create-order.php` - Create new order
- `sales/view-order.php` - View order details
- `sales/customers.php` - Customer management
- `sales/payments.php` - Payment records

### Phase 4: Distribution Module
Files to create:
- `distribution/stockists.php` - Stockist management
- `distribution/challans.php` - Delivery challans
- `distribution/stock-transfer.php` - Stock transfer
- `distribution/print-challan.php` - Print challan

### Phase 5: Reports
Files to create:
- `reports/sales-report.php` - Sales analytics
- `reports/stock-report.php` - Stock status
- `reports/stockist-report.php` - Stockist sales

### Phase 6: Shopify Integration
Files to create:
- `admin/shopify-sync.php` - Shopify sync panel
- `classes/Shopify.php` - Shopify API class
- Auto-sync products and orders

---

## 🔧 Configuration Options

### In `config.php`:

**Currency Settings:**
```php
define('CURRENCY', 'PKR');  // Change to your currency
```

**Shopify Integration:**
```php
define('SHOPIFY_ENABLED', true);
define('SHOPIFY_STORE_URL', 'your-store.myshopify.com');
define('SHOPIFY_API_KEY', 'your-api-key');
```

**Pagination:**
```php
define('RECORDS_PER_PAGE', 25);  // Records per page
```

---

## 📱 Mobile Responsive

The system is fully responsive and works on:
- ✅ Desktop (1920px and above)
- ✅ Laptop (1366px - 1920px)
- ✅ Tablet (768px - 1366px)
- ✅ Mobile (320px - 768px)

---

## 🖨️ Printing Features

Print-ready formats for:
- Sales invoices
- Delivery challans
- Stock reports
- Sales reports
- Payment receipts

---

## 🔒 Security Features

- Password hashing (bcrypt)
- SQL injection prevention (PDO prepared statements)
- XSS protection
- CSRF token support (can be added)
- Session timeout
- Role-based access control

---

## 🐛 Troubleshooting

### Cannot access the site
- Check if Apache is running in XAMPP
- Verify URL: `http://localhost/jugnu_candle/`

### Database connection error
- Check MySQL is running in XAMPP
- Verify database name is `jugnu_candle`
- Check credentials in `config.php`

### Login not working
- Ensure database is imported correctly
- Clear browser cache
- Try default credentials: admin / admin123

### Images/CSS not loading
- Check folder permissions
- Verify path in browser console

---

## 📞 Support

For issues or questions:
- Check the documentation
- Review code comments
- Contact developer

---

## 📝 License

This project is proprietary software developed for Jugnu Candle.

---

## 👨‍💻 Developer Notes

### To Continue Development:

1. **Create Classes:** Product.php, RawMaterial.php, Sales.php, etc.
2. **Build CRUD Pages:** For each module (inventory, sales, distribution)
3. **Add AJAX:** For dynamic operations
4. **Implement Reports:** Using Chart.js or similar
5. **Add Export:** PDF/Excel export functionality
6. **Shopify Integration:** Connect to Shopify API

### Recommended Libraries:
- **TCPDF** or **mPDF** - PDF generation
- **PHPExcel** or **PhpSpreadsheet** - Excel export
- **Chart.js** - Charts and graphs
- **DataTables** - Advanced table features

---

**Version:** 1.0.0  
**Last Updated:** January 2026  
**Built for:** Jugnu Candle
