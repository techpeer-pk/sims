# 📺 INSTALLATION TUTORIAL - Jugnu Candle Inventory System

## 🎬 Complete Step-by-Step Video Script

---

### PART 1: XAMPP Installation (5 minutes)

**Step 1: Download XAMPP**
1. Open your browser
2. Go to: `https://www.apachefriends.org/`
3. Click "Download" button
4. Choose "XAMPP for Windows" (or Mac/Linux)
5. Download the installer (approx 150MB)

**Step 2: Install XAMPP**
1. Run the downloaded installer
2. Click "Next" on welcome screen
3. Select components: 
   - ✅ Apache
   - ✅ MySQL
   - ✅ PHP
   - ✅ phpMyAdmin
4. Choose installation folder: `C:\xampp` (recommended)
5. Click "Next" → "Next" → "Install"
6. Wait for installation (2-3 minutes)
7. Uncheck "Launch XAMPP" option
8. Click "Finish"

**Step 3: Start XAMPP**
1. Open XAMPP Control Panel
2. Click "Start" button next to Apache
3. Wait for green "Running" status
4. Click "Start" button next to MySQL
5. Wait for green "Running" status
6. Both services should show green status

---

### PART 2: Project Setup (3 minutes)

**Step 1: Extract Project Files**
1. Locate downloaded `jugnu_candle.zip`
2. Right-click → Extract All
3. Extract to: `C:\xampp\htdocs\`
4. You should now have: `C:\xampp\htdocs\jugnu_candle\`

**Step 2: Verify Files**
Open the folder and you should see:
```
jugnu_candle/
├── admin/
├── assets/
├── classes/
├── distribution/
├── includes/
├── inventory/
├── reports/
├── sales/
├── config.php
├── index.php
├── login.php
├── logout.php
├── jugnu_candle_db.sql
├── README.md
├── QUICK_START.md
└── PROJECT_PLAN.md
```

---

### PART 3: Database Setup (5 minutes)

**Step 1: Open phpMyAdmin**
1. Open browser
2. Type in address bar: `http://localhost/phpmyadmin`
3. Press Enter
4. You should see phpMyAdmin dashboard

**Step 2: Create Database**
1. Click "New" in left sidebar
2. In "Database name" field, type: `jugnu_candle`
3. In "Collation" dropdown, select: `utf8mb4_unicode_ci`
4. Click "Create" button
5. Database created successfully!

**Step 3: Import Database Schema**
1. Click on `jugnu_candle` database (left sidebar)
2. Click "Import" tab at the top
3. Click "Choose File" button
4. Navigate to: `C:\xampp\htdocs\jugnu_candle\`
5. Select file: `jugnu_candle_db.sql`
6. Click "Open"
7. Scroll down and click "Go" button
8. Wait for import (5-10 seconds)
9. Success message: "Import has been successfully finished"

**Step 4: Verify Tables**
1. Click "Structure" tab
2. You should see 17 tables:
   - users
   - products
   - raw_materials
   - suppliers
   - customers
   - stockists
   - sales_orders
   - sales_order_items
   - delivery_challans
   - delivery_challan_items
   - payments
   - product_stock_in
   - raw_material_stock_in
   - raw_material_stock_out
   - stockist_stock_transfer
   - shopify_sync_log
   - system_settings

---

### PART 4: First Login (2 minutes)

**Step 1: Access Application**
1. Open new browser tab
2. Type in address bar: `http://localhost/jugnu_candle/`
3. Press Enter
4. You should see login page with Jugnu Candle logo

**Step 2: Login**
1. Username field: Type `admin`
2. Password field: Type `admin123`
3. Click "Login" button
4. You're now on the Dashboard!

---

### PART 5: Dashboard Tour (3 minutes)

**What You See on Dashboard:**

**Top Statistics Cards:**
- Total Products: 5
- Low Stock Alert: (varies)
- Today's Sales: PKR 0.00
- Pending Orders: 0

**Second Row:**
- Raw Materials: 10
- Low Raw Materials: (varies)
- This Month Sales: PKR 0.00
- Total Stockists: 3

**Recent Orders Table:**
- Shows last 5 orders (currently empty)

**Low Stock Products:**
- Shows products below minimum stock level

**Left Sidebar Menu:**
- INVENTORY
  - Products
  - Raw Materials
  - Stock IN
  - Stock OUT

- SALES
  - Sales Orders
  - Customers
  - Payments

- DISTRIBUTION
  - Stockists
  - Delivery Challans
  - Stock Transfer

- REPORTS
  - Sales Report
  - Stock Report
  - Stockist Report

- ADMIN (only for admin role)
  - Users
  - Suppliers
  - Settings
  - Shopify Sync

---

### PART 6: Testing the System (5 minutes)

**Test 1: View Sample Data**
1. Click "Inventory" → "Products"
2. You'll see 5 sample candle products
3. Note product codes: PROD001 to PROD005

**Test 2: View Raw Materials**
1. Click "Inventory" → "Raw Materials"
2. You'll see 10 raw materials
3. Materials like: Paraffin Wax, Soy Wax, Cotton Wick, etc.

**Test 3: View Stockists**
1. Click "Distribution" → "Stockists"
2. You'll see 3 sample stockists
3. Delhi Home Decor, Mumbai Gift Shop, Bangalore Lifestyle

**Test 4: View Customers**
1. Click "Sales" → "Customers"
2. You'll see 3 sample customers

**Test 5: Check Users**
1. Click "Admin" → "Users"
2. You'll see 3 user accounts:
   - admin (Admin)
   - stock_manager (Stock Manager)
   - sales_user (Sales)

---

### PART 7: Change Admin Password (3 minutes)

**For Security:**
1. Click your name in top right corner
2. Select "Profile"
3. Fill in form:
   - Current Password: `admin123`
   - New Password: (your secure password)
   - Confirm Password: (repeat new password)
4. Click "Save Changes"
5. Password updated successfully!

---

### PART 8: Common Tasks (10 minutes)

**Task 1: Add a New Product**
1. Go to: Inventory → Products
2. Click "Add New Product" button
3. Fill in form:
   - Product Code: PROD006
   - Product Name: Jasmine Candle
   - Category: Scented
   - Size: 200g
   - Fragrance: Jasmine
   - Unit Price: 400
   - Wholesale Price: 320
   - Min Stock Level: 15
   - Current Stock: 50
4. Click "Save Product"
5. Product added successfully!

**Task 2: Record Stock IN (Purchase)**
1. Go to: Inventory → Stock IN
2. Click "Add Stock IN"
3. Select:
   - Product: Jasmine Candle
   - Quantity: 100
   - Supplier: (select from dropdown)
   - Invoice Number: INV001
   - Purchase Price: 250 per unit
4. Click "Save"
5. Stock automatically updated!

**Task 3: Create Sales Order**
1. Go to: Sales → Sales Orders
2. Click "Create New Order"
3. Fill in:
   - Customer: Select from dropdown
   - Order Date: Today's date
   - Products: Add products to cart
   - Quantity: Enter quantity
4. System calculates total automatically
5. Click "Save Order"
6. Stock automatically deducted!

**Task 4: Generate Delivery Challan**
1. Go to: Distribution → Delivery Challans
2. Click "Create Challan"
3. Select:
   - Stockist: Choose stockist
   - Products: Add products
   - Transport Details: Fill in
4. Click "Generate Challan"
5. Click "Print" for physical copy

**Task 5: View Sales Report**
1. Go to: Reports → Sales Report
2. Select date range:
   - From: Start date
   - To: End date
3. Click "Generate Report"
4. View charts and tables
5. Click "Export PDF" or "Export Excel"

---

### PART 9: Troubleshooting (5 minutes)

**Problem 1: Can't Access localhost/jugnu_candle**
Solution:
1. Check XAMPP Control Panel
2. Ensure Apache shows "Running" (green)
3. Try: `http://127.0.0.1/jugnu_candle/`
4. Clear browser cache: Ctrl + Shift + Delete

**Problem 2: Database Connection Error**
Solution:
1. Check MySQL is running in XAMPP (green status)
2. Open `config.php` file
3. Verify:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('DB_NAME', 'jugnu_candle');
   ```
4. Restart MySQL in XAMPP

**Problem 3: Login Not Working**
Solution:
1. Clear browser cookies
2. Try default credentials again:
   - Username: admin
   - Password: admin123
3. If still not working, re-import database

**Problem 4: CSS Not Loading (White Page)**
Solution:
1. Check file structure is correct
2. Verify `assets/css/style.css` exists
3. Clear browser cache
4. Hard refresh: Ctrl + F5

**Problem 5: Cannot Add Products**
Solution:
1. Check you're logged in as admin or stock_manager
2. sales_user cannot add products (view only)
3. Check error messages
4. Verify database connection

---

### PART 10: Next Steps (2 minutes)

**You're all set! What's next?**

1. **Explore all features:**
   - Try each menu item
   - Add sample data
   - Generate reports

2. **Customize settings:**
   - Admin → Settings
   - Update company name
   - Set currency
   - Configure tax rates

3. **Add real data:**
   - Delete sample data (if needed)
   - Add your actual products
   - Add real customers
   - Add real stockists

4. **Continue development:**
   - Check PROJECT_PLAN.md
   - Phase 2-6 are ready to build
   - Follow the roadmap

5. **Get help:**
   - Read README.md for detailed docs
   - Check QUICK_START.md for quick tips
   - Review code comments

---

## 🎯 Quick Reference Card

### Default Login Credentials:
```
Admin: admin / admin123
Stock Manager: stock_manager / admin123
Sales User: sales_user / admin123
```

### Important URLs:
```
Application: http://localhost/jugnu_candle/
phpMyAdmin: http://localhost/phpmyadmin/
XAMPP Control: C:\xampp\xampp-control.exe
```

### Important Files:
```
Database: jugnu_candle_db.sql
Config: config.php
Main: index.php
Login: login.php
```

### Folder Structure:
```
C:\xampp\htdocs\jugnu_candle\
```

---

## 📞 Support Checklist

Before asking for help, check:
- [ ] Apache is running (green in XAMPP)
- [ ] MySQL is running (green in XAMPP)
- [ ] Database is imported correctly
- [ ] URL is correct: localhost/jugnu_candle/
- [ ] Credentials are correct: admin/admin123
- [ ] Browser cache is cleared
- [ ] Files are in correct folder

---

## ✅ Installation Complete!

**Congratulations!** You've successfully installed Jugnu Candle Inventory Management System.

**What you can do now:**
✅ Manage products and inventory
✅ Track sales and orders
✅ Manage customers and stockists
✅ Generate delivery challans
✅ View reports and analytics
✅ Monitor stock levels
✅ And much more!

**Enjoy managing your candle business efficiently!** 🕯️

---

**System Version:** 1.0.0 (Phase 1)  
**Tutorial Duration:** ~45 minutes  
**Difficulty:** Beginner-friendly  
**Last Updated:** January 2026
