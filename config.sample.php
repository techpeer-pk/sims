<?php
/**
 * Database Configuration Template for Jugnu Candle Inventory System
 * Rename this file to config.php and fill in your credentials.
 */

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'your_database_user');
define('DB_PASS', 'your_database_password');
define('DB_NAME', 'your_database_name');

// Application Configuration
define('APP_NAME', 'Jugnu Candle - Inventory Management');
define('APP_URL', 'http://localhost/jugnu_candle/');
define('TIMEZONE', 'Asia/Karachi');

// Session Configuration
define('SESSION_TIMEOUT', 3600); // 1 hour

// Upload Configuration
define('UPLOAD_DIR', __DIR__ . '/uploads/');
define('MAX_FILE_SIZE', 5242880); // 5MB

// Shopify Configuration (Optional)
define('SHOPIFY_ENABLED', false);
define('SHOPIFY_STORE_URL', '');
define('SHOPIFY_API_KEY', '');
define('SHOPIFY_API_SECRET', '');

// Pagination
define('RECORDS_PER_PAGE', 25);

// Currency
define('CURRENCY', 'PKR');

// Set timezone
date_default_timezone_set(TIMEZONE);
?>
