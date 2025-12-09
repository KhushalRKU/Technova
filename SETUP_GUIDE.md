# Technova E-Commerce Setup Guide

Complete step-by-step instructions to set up and run the Technova e-commerce platform locally on XAMPP.

## 📋 Prerequisites

Before you begin, ensure you have the following installed:

- **XAMPP** (with Apache, MySQL, PHP 7.4 or higher)
  - Download from: https://www.apachefriends.org/
  - Recommended version: XAMPP 8.0+ (includes PHP 8.0+)

- **Web Browser** (Chrome, Firefox, Edge, Safari)
- **Text Editor** (VS Code, Sublime Text, or any PHP-capable editor)
- **phpMyAdmin** (included with XAMPP)

## 🚀 Installation Steps

### Step 1: Extract Project Files

1. Navigate to your XAMPP htdocs directory:
   ```
   C:\xampp\htdocs\
   ```

2. Place the Technova project folder here:
   ```
   C:\xampp\htdocs\php\Technova1\
   ```

### Step 2: Start XAMPP Services

1. Open XAMPP Control Panel
2. Start the following services:
   - **Apache** (Web Server)
   - **MySQL** (Database Server)

   Both should show "Running" status with green highlights.

### Step 3: Create Database

1. Open phpMyAdmin in your browser:
   ```
   http://localhost/phpmyadmin
   ```

2. Create a new database:
   - Click "New" in the left sidebar
   - Database name: `technova`
   - Collation: `utf8mb4_unicode_ci`
   - Click "Create"

3. Import the database schema:
   - Select the `technova` database
   - Click "Import" tab
   - Click "Choose File" and select: `Technova1/technova_database.sql`
   - Click "Go/Import"

   You should see a success message with 13 tables created.

### Step 4: Configure Database Connection

1. Edit the configuration file:
   ```
   C:\xampp\htdocs\php\Technova1\includes\config.php
   ```

2. Verify database credentials (typically no changes needed for local XAMPP):
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');  // Usually empty for local XAMPP
   define('DB_NAME', 'technova');
   ```

### Step 5: Set Upload Permissions

Create upload directories and set permissions:

1. Create folders in `C:\xampp\htdocs\php\Technova1\uploads\`:
   - `products/` - for product images
   - `banners/` - for banner images
   - `users/` - for user profile images (optional)

2. For Windows, these folders should be writable by default. If you encounter permission errors:
   - Right-click folder → Properties → Security
   - Add "IUSR" (IIS User) with Full Control
   - Add "Network Service" with Modify permissions

### Step 6: Verify PHP Configuration

1. Open `C:\xampp\php\php.ini`

2. Verify/adjust these settings (search for them):
   ```ini
   ; File Upload Settings
   upload_max_filesize = 10M
   post_max_size = 10M
   
   ; Session Settings
   session.save_path = "C:\xampp\tmp"
   session.gc_maxlifetime = 3600
   ```

3. Restart Apache if you make changes

## ✅ Verification

### Test 1: Homepage Access

1. Open your browser and navigate to:
   ```
   http://localhost/php/Technova1/
   ```

2. You should see:
   - Technova logo and branding
   - Navigation bar with search and user menu
   - Featured products section
   - Featured products grid
   - Latest products grid

### Test 2: Database Connection

1. Navigate to:
   ```
   http://localhost/php/Technova1/admin/dashboard.php
   ```

2. You should see statistics cards loading (if not logged in, you'll be redirected to login)

### Test 3: Demo Login

Test each role:

**Admin Account:**
- Email: `admin@technova.com`
- Password: `admin123`
- Navigate to: `http://localhost/php/Technova1/admin/dashboard.php`

**Editor Account:**
- Email: `editor@technova.com`
- Password: `editor123`
- Can manage products but not access admin users/orders

**Customer Account:**
- Email: `customer@technova.com`
- Password: `customer123`
- Can browse, add to cart, place orders

## 📂 Directory Structure

```
Technova1/
├── admin/
│   ├── dashboard.php          # Admin dashboard with statistics
│   ├── products.php           # Product CRUD operations
│   ├── categories.php         # Category management
│   ├── brands.php             # Brand management
│   ├── banners.php            # Promotional banners (admin only)
│   ├── users.php              # User management (admin only)
│   └── orders.php             # Order management (admin only)
├── user/
│   ├── dashboard.php          # User dashboard with recent orders
│   ├── profile.php            # User profile and address
│   ├── cart.php               # Shopping cart
│   ├── wishlist.php           # Wishlist management
│   ├── orders.php             # Order history
│   └── checkout.php           # Checkout process
├── api/
│   ├── add_to_cart.php        # Add item to cart
│   ├── remove_from_cart.php   # Remove cart item
│   ├── update_cart_quantity.php # Update quantity
│   ├── add_to_wishlist.php    # Add to wishlist
│   ├── remove_from_wishlist.php # Remove from wishlist
│   ├── get_cart_count.php     # Get cart count
│   └── get_wishlist_count.php # Get wishlist count
├── includes/
│   ├── config.php             # Configuration and constants
│   ├── database.php           # Database connection class
│   ├── auth.php               # Authentication functions
│   ├── functions.php          # Helper functions
│   ├── header.php             # Header template
│   └── footer.php             # Footer template
├── assets/
│   ├── css/
│   │   └── style.css          # Main stylesheet (Technova branding)
│   └── js/
│       └── main.js            # JavaScript functionality
├── uploads/
│   ├── products/              # Product images
│   ├── banners/               # Banner images
│   └── users/                 # User profile images (optional)
├── index.php                  # Homepage
├── login.php                  # Login page
├── register.php               # Registration page
├── products.php               # Product listing with filters
├── product-detail.php         # Product detail page
├── logout.php                 # Logout handler
├── technova_database.sql      # Database schema
├── README.md                  # Main documentation
└── SETUP_GUIDE.md            # This file

```

## 🔧 Core Features & File Mapping

### Customer Features

| Feature | Files | Route |
|---------|-------|-------|
| Browse Products | `products.php`, `product-detail.php` | `/products.php`, `/product-detail.php?id=X` |
| Search Products | `products.php` + `main.js` | `/products.php?search=query` |
| Product Filtering | `products.php` | `/products.php?category=X&brand=Y&price=Z` |
| Shopping Cart | `user/cart.php`, `api/add_to_cart.php` | `/user/cart.php` |
| Wishlist | `user/wishlist.php`, `api/add_to_wishlist.php` | `/user/wishlist.php` |
| Checkout | `user/checkout.php` | `/user/checkout.php` |
| Order History | `user/orders.php` | `/user/orders.php` |
| User Profile | `user/profile.php` | `/user/profile.php` |
| Product Reviews | `product-detail.php` | `/product-detail.php?id=X#reviews` |

### Admin Features

| Feature | Files | Route | Role Required |
|---------|-------|-------|---|
| Dashboard | `admin/dashboard.php` | `/admin/dashboard.php` | Admin/Editor |
| Manage Products | `admin/products.php` | `/admin/products.php` | Admin/Editor |
| Manage Categories | `admin/categories.php` | `/admin/categories.php` | Admin |
| Manage Brands | `admin/brands.php` | `/admin/brands.php` | Admin |
| Manage Banners | `admin/banners.php` | `/admin/banners.php` | Admin |
| Manage Users | `admin/users.php` | `/admin/users.php` | Admin |
| Manage Orders | `admin/orders.php` | `/admin/orders.php` | Admin |

## 🔐 Security Features

The platform implements multiple security layers:

### 1. **SQL Injection Prevention**
- All database queries use prepared statements with `bind_param()`
- User input is properly parameterized

### 2. **CSRF Protection**
- CSRF tokens generated with `bin2hex(random_bytes(32))`
- Tokens validated on form submissions
- Helper functions: `getCSRFField()`, `verifyCSRFFromRequest()`

### 3. **Password Security**
- Passwords hashed with bcrypt (cost 10)
- `password_hash()` and `password_verify()` used
- No plain text passwords stored

### 4. **XSS Protection**
- All user input sanitized with `htmlspecialchars()`
- `sanitizeInput()` removes dangerous characters
- Output encoding on all dynamic content

### 5. **Session Security**
- Session timeout after 3600 seconds (1 hour)
- Session ID regeneration on login
- Secure session settings in config.php

### 6. **File Upload Security**
- File type validation (whitelist: jpg, png, gif, webp)
- File size limits (5MB max)
- Files stored outside web root in appropriate directories
- Random filename generation to prevent conflicts

## 🐛 Troubleshooting

### Problem: "Connection refused" error

**Solution:**
1. Ensure MySQL is running in XAMPP Control Panel
2. Verify database credentials in `includes/config.php`
3. Check phpMyAdmin can connect: `http://localhost/phpmyadmin`

### Problem: "Access denied for user 'root'@'localhost'"

**Solution:**
1. Open XAMPP Control Panel and start MySQL
2. Wait 30 seconds for MySQL to fully initialize
3. Verify `DB_PASS` in config.php (usually empty for local XAMPP)
4. If still failing, reset MySQL password:
   - Start MySQL
   - Use phpMyAdmin to manage user accounts

### Problem: "Call to undefined function mysqli_connect()"

**Solution:**
1. Verify PHP MySQLi extension is enabled
2. Edit `C:\xampp\php\php.ini`
3. Uncomment: `;extension=mysqli` → `extension=mysqli`
4. Restart Apache

### Problem: File upload not working

**Solution:**
1. Verify upload folders exist:
   - `uploads/products/`
   - `uploads/banners/`
2. Check folder permissions (right-click → Properties → Security)
3. Verify `upload_max_filesize` and `post_max_size` in php.ini (min 10M)
4. Restart Apache after php.ini changes

### Problem: "Undefined index" or "Undefined variable" warnings

**Solution:**
1. This is normal for development
2. To suppress, set error reporting in `includes/config.php`:
   ```php
   error_reporting(E_ALL);
   ini_set('display_errors', 1);  // Set to 0 for production
   ```

### Problem: Page shows blank or 500 error

**Solution:**
1. Check Apache error log: `C:\xampp\apache\logs\error.log`
2. Check PHP error log: `C:\xampp\php\logs\php_error.log`
3. Enable error reporting (see above)
4. Verify all `require_once` paths are correct and files exist

### Problem: Cart not persisting after logout

**Solution:**
1. This is expected - cart is stored in session
2. For persistent cart across sessions, check:
   - User is logged in before accessing user/cart.php
   - Session is being stored in database (see `getUserCart()` in functions.php)

## 📝 API Endpoints

All AJAX endpoints return JSON responses:

### Cart Endpoints

**Add to Cart**
```
POST /api/add_to_cart.php
Parameters: product_id, quantity
Response: {"success": true, "message": "Added to cart", "count": 5}
```

**Remove from Cart**
```
POST /api/remove_from_cart.php
Parameters: cart_item_id
Response: {"success": true, "message": "Removed from cart"}
```

**Update Cart Quantity**
```
POST /api/update_cart_quantity.php
Parameters: cart_item_id, quantity
Response: {"success": true, "updated_total": 5000}
```

**Get Cart Count**
```
GET /api/get_cart_count.php
Response: {"count": 5}
```

### Wishlist Endpoints

**Add to Wishlist**
```
POST /api/add_to_wishlist.php
Parameters: product_id
Response: {"success": true, "message": "Added to wishlist"}
```

**Remove from Wishlist**
```
POST /api/remove_from_wishlist.php
Parameters: wishlist_id
Response: {"success": true, "message": "Removed from wishlist"}
```

**Get Wishlist Count**
```
GET /api/get_wishlist_count.php
Response: {"count": 2}
```

## 🎨 Customization

### Change Brand Colors

Edit `includes/config.php`:
```php
define('COLOR_PRIMARY', '#0066CC');      // Main blue
define('COLOR_SECONDARY', '#333333');   // Dark gray
define('COLOR_ACCENT', '#FF6B35');      // Orange
```

Then update `assets/css/style.css` with new hex values.

### Change Site Name

Edit `includes/config.php`:
```php
define('SITE_NAME', 'Your Store Name');
define('SITE_URL', 'http://localhost/php/YourFolder/');
```

### Add Logo

1. Place logo image in `uploads/`
2. Update `includes/header.php`:
   ```php
   <img src="<?php echo SITE_URL; ?>uploads/logo.png" alt="Logo" height="40">
   ```

### Add Payment Gateway

Edit `user/checkout.php` and `includes/config.php`:
1. Add payment provider class
2. Create `/api/process_payment.php`
3. Update checkout form with payment processing

## 📞 Support & Maintenance

### Regular Maintenance Tasks

1. **Daily**: Monitor order processing, inventory levels
2. **Weekly**: Review system logs, update product information
3. **Monthly**: Database backup, security updates
4. **Quarterly**: Performance optimization, feature reviews

### Database Backup

```sql
-- Using phpMyAdmin
1. Select 'technova' database
2. Click 'Export'
3. Choose 'Quick' export
4. Format: SQL
5. Click 'Go'
```

Or using command line:
```bash
mysqldump -u root -p technova > backup_date.sql
```

### Performance Optimization

1. Add database indexes:
   ```sql
   ALTER TABLE products ADD INDEX (category_id, brand_id);
   ALTER TABLE orders ADD INDEX (user_id, created_at);
   ```

2. Enable query caching in MySQL

3. Implement product image compression

4. Use CDN for static assets in production

## 🚀 Deployment to Production

When ready to deploy:

1. **Change configuration**:
   - Update `DB_HOST`, `DB_USER`, `DB_PASS`
   - Update `SITE_URL` to production domain
   - Set `ENVIRONMENT = 'production'`
   - Disable error display (`display_errors = 0`)

2. **SSL Certificate**:
   - Install SSL certificate on hosting
   - Update all URLs to use HTTPS

3. **Database**:
   - Use hosted MySQL database
   - Implement proper backup strategy

4. **Security**:
   - Keep PHP updated
   - Remove demo credentials after testing
   - Implement Web Application Firewall (WAF)
   - Regular security audits

5. **Performance**:
   - Enable gzip compression
   - Minify CSS/JavaScript
   - Implement caching strategies
   - Use CDN for images

## 📚 Additional Resources

- **PHP Documentation**: https://www.php.net/manual/
- **MySQL Documentation**: https://dev.mysql.com/doc/
- **Bootstrap Documentation**: https://getbootstrap.com/docs/
- **XAMPP Documentation**: https://www.apachefriends.org/
- **Web Security**: https://owasp.org/

## ✨ Version Info

- **Technova Version**: 1.0
- **PHP Version Required**: 7.4+
- **MySQL Version Required**: 5.7+
- **Bootstrap Version**: 5.3
- **Database Tables**: 13
- **API Endpoints**: 7
- **Admin Roles**: 3 (Admin, Editor, User)

---

**Last Updated**: 2024
**Created for**: Educational & Commercial E-Commerce Projects
