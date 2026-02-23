# 🚀 QUICK START GUIDE - Jugnu Candle Inventory System

## ⚡ Fast Installation (5 Minutes)

### Step 1: Download & Extract
1. Download the entire `jugnu_candle` folder
2. Extract it to: `C:\xampp\htdocs\`
3. Final path should be: `C:\xampp\htdocs\jugnu_candle\`

### Step 2: Start XAMPP
1. Open XAMPP Control Panel
2. Click **Start** on Apache
3. Click **Start** on MySQL
4. Both should show green "Running" status

### Step 3: Create Database
1. Open browser: `http://localhost/phpmyadmin`
2. Click **New** in left sidebar
3. Database name: `jugnu_candle`
4. Collation: `utf8mb4_unicode_ci`
5. Click **Create**

### Step 4: Import Database
1. Click on `jugnu_candle` database (left sidebar)
2. Go to **Import** tab
3. Click **Choose File**
4. Select: `jugnu_candle_db.sql` from the project folder
5. Scroll down and click **Go**
6. Wait for "Import has been successfully finished"

### Step 5: Access Application
1. Open browser
2. Go to: `http://localhost/jugnu_candle/`
3. You'll see the login page

### Step 6: Login
**Username:** `admin`  
**Password:** `admin123`

---

## ✅ What You Get After Login

### Dashboard Shows:
- Total products count
- Low stock alerts
- Today's sales
- Pending orders
- Raw materials summary
- Recent orders
- Low stock products

### Left Menu Access:
- **Inventory:** Products, Raw Materials, Stock IN/OUT
- **Sales:** Orders, Customers, Payments
- **Distribution:** Stockists, Delivery Challans, Stock Transfer
- **Reports:** Sales, Stock, Stockist Reports
- **Admin:** Users, Suppliers, Settings, Shopify Sync

---

## 📝 First Steps After Installation

### 1. Change Admin Password
- Click your name (top right)
- Select "Profile"
- Change password from default

### 2. Add Your First Product
- Go to: Inventory → Products
- Click "Add New Product"
- Fill in details:
  - Product Code: PROD001
  - Product Name: Lavender Candle
  - Category: Scented
  - Price: 350
  - Min Stock: 20
- Click "Save"

### 3. Add Raw Materials
- Go to: Inventory → Raw Materials
- Click "Add Raw Material"
- Example: Paraffin Wax, Cotton Wick, Lavender Oil

### 4. Create Your First Sale
- Go to: Sales → Sales Orders
- Click "Create New Order"
- Select customer/stockist
- Add products
- Save order

---

## 🎯 Sample Data Included

The database comes with sample data:

### Users:
- **Admin:** admin / admin123
- **Stock Manager:** stock_manager / admin123
- **Sales User:** sales_user / admin123

### Products (5 sample candles):
- Lavender Bliss Candle - 200g
- Vanilla Dreams Candle - 200g
- Rose Garden Candle - 200g
- Lavender Mini Tin - 100g
- Unscented Pillar Candle - 500g

### Raw Materials (10 items):
- Paraffin Wax, Soy Wax, Beeswax
- Cotton Wicks (Small, Medium)
- Fragrances (Lavender, Vanilla, Rose)
- Glass Jars, Metal Tins

### 3 Suppliers
### 3 Stockists
### 3 Customers

---

## 🔧 Troubleshooting

### Problem: "Connection failed" error
**Solution:** 
- Ensure MySQL is running in XAMPP
- Check database name is exactly: `jugnu_candle`

### Problem: Login page doesn't load
**Solution:**
- Verify Apache is running
- Check URL is: `http://localhost/jugnu_candle/`
- Not: `http://localhost/` (missing folder name)

### Problem: CSS/Styling not working
**Solution:**
- Clear browser cache (Ctrl + Shift + Delete)
- Ensure folder structure is correct

### Problem: Can't login with admin/admin123
**Solution:**
- Re-import the database
- Delete and recreate `jugnu_candle` database
- Import SQL file again

---

## 📂 Folder Structure Check

After extraction, you should have:

```
C:\xampp\htdocs\jugnu_candle\
├── assets\
│   └── css\
│       └── style.css
├── classes\
│   ├── Auth.php
│   └── Database.php
├── includes\
│   ├── header.php
│   └── sidebar.php
├── config.php
├── index.php
├── login.php
├── logout.php
├── jugnu_candle_db.sql
└── README.md
```

---

## 🎨 Customization

### Change Company Name:
Edit `config.php`:
```php
define('APP_NAME', 'Your Company - Inventory Management');
define('CURRENCY', 'USD'); // or INR, EUR, etc.
```

### Change Colors:
Edit `assets/css/style.css`:
```css
:root {
    --primary-color: #667eea;  /* Change this */
    --secondary-color: #764ba2; /* Change this */
}
```

---

## 📱 Mobile Access

Access from mobile on same network:
1. Find your computer's IP address
2. On mobile browser: `http://YOUR-IP/jugnu_candle/`
3. Example: `http://192.168.1.100/jugnu_candle/`

---

## 🆘 Need Help?

1. Read full **README.md** file
2. Check database connection in **config.php**
3. Verify XAMPP services are running
4. Clear browser cache

---

## ✨ Next Steps

This is **Phase 1** - Core Foundation

**Coming in Phase 2-6:**
- Complete CRUD operations for all modules
- Advanced reporting with charts
- PDF/Excel export
- Barcode generation
- Email notifications
- Shopify integration
- Mobile app (optional)

---

**🎉 You're all set! Start managing your inventory like a pro!**
