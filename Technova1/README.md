# 🚀 TECHNOVA - Premium Electronics E-Commerce Platform

**A production-ready, full-featured electronics e-commerce website built with PHP, MySQL, Bootstrap 5, and modern UI/UX design.**

---

## 📋 Table of Contents

- [Features](#features)
- [System Requirements](#system-requirements)
- [Installation & Setup](#installation--setup)
- [Database Setup](#database-setup)
- [Directory Structure](#directory-structure)
- [Demo Credentials](#demo-credentials)
- [Key Features Breakdown](#key-features-breakdown)
- [Security Features](#security-features)
- [API Endpoints](#api-endpoints)
- [Customization Guide](#customization-guide)
- [Troubleshooting](#troubleshooting)

---

## ✨ Features

### 🛍️ Customer Features
- **Product Browsing**: Advanced filtering, searching, and sorting
- **Smart Wishlist**: Save favorite products
- **Shopping Cart**: Manage cart items with live updates
- **Checkout Process**: Secure order placement
- **User Dashboard**: Profile, orders, and account management
- **Reviews & Ratings**: Product reviews with star ratings
- **Responsive Design**: Mobile, tablet, and desktop optimization
- **Order History**: Track past purchases and invoices

### 👨‍💼 Admin Features
- **Admin Dashboard**: Real-time analytics and statistics
- **Product Management**: Add, edit, delete products with bulk operations
- **Category & Brand Management**: Organize product catalog
- **Banner Management**: Promotional banners for homepage
- **User Management**: Admin only - manage users and roles
- **Order Management**: Track and update order statuses
- **Role-Based Access**: Admin and Editor roles with different permissions

### 🎨 UI/UX Features
- **Amazon-Style Design**: Modern e-commerce interface
- **Smooth Animations**: Enhanced user experience
- **Sticky Navigation**: Easy access to menu
- **Product Cards**: Beautiful product display with hover effects
- **Search & Filters**: Advanced product discovery
- **Flash Messages**: User feedback notifications
- **Mobile Responsive**: Perfect on all devices

---

## 🖥️ System Requirements

### Minimum Requirements
- **PHP**: 7.4 or higher
- **MySQL**: 5.7 or higher
- **Apache/Nginx**: With mod_rewrite enabled
- **Browser**: Modern browser with JavaScript enabled

### Recommended
- **PHP**: 8.0 or higher
- **MySQL**: 8.0 or higher
- **Memory**: 512MB or higher
- **Storage**: 1GB or higher

---

## 📥 Installation & Setup

### Step 1: Download & Extract
1. Extract the Technova folder to your XAMPP htdocs directory:
   ```
   C:\xampp\htdocs\php\Technova1
   ```

### Step 2: Create Database
1. Open phpMyAdmin: http://localhost/phpmyadmin
2. Create a new database named `technova_db`
3. Import the SQL file:
   - Click on the `technova_db` database
   - Go to "Import" tab
   - Select `technova_database.sql` from the Technova folder
   - Click "Import"

### Step 3: Configure Settings (Optional)
Edit `includes/config.php` to change:
- Database credentials
- Site URL (if not localhost)
- Upload directories
- Brand colors

### Step 4: Start Development
1. Start Apache and MySQL in XAMPP Control Panel
2. Navigate to: http://localhost/php/Technova1
3. You're all set!

### Step 5: File Permissions (Linux/Mac)
```bash
chmod -R 755 uploads/
chmod -R 755 logs/
```

---

## 🗄️ Database Setup

### Database Name
```
technova_db
```

### Tables Created
- `users` - User accounts with roles
- `roles` - User roles (Admin, Editor, User)
- `categories` - Product categories
- `brands` - Product brands
- `products` - Product listings
- `product_images` - Product image gallery
- `banners` - Homepage promotional banners
- `wishlist` - User wishlist items
- `carts` - Shopping carts
- `cart_items` - Cart item details
- `orders` - Order history
- `order_items` - Individual items in orders
- `reviews` - Product reviews and ratings

### Demo Data Included
- 3 sample users (Admin, Editor, Customer)
- 7 product categories
- 8 brands
- 10 sample products
- 3 promotional banners

---

## 📁 Directory Structure

```
Technova1/
├── admin/                          # Admin panel
│   ├── dashboard.php               # Admin dashboard
│   ├── products.php                # Product management
│   ├── categories.php              # Category management
│   ├── brands.php                  # Brand management
│   ├── banners.php                 # Banner management
│   ├── users.php                   # User management
│   └── orders.php                  # Order management
├── user/                           # User panel
│   ├── dashboard.php               # User dashboard
│   ├── profile.php                 # Edit profile
│   ├── cart.php                    # Shopping cart
│   ├── checkout.php                # Checkout page
│   ├── wishlist.php                # Wishlist page
│   └── orders.php                  # Order history
├── api/                            # API endpoints
│   ├── add_to_cart.php             # Add to cart
│   ├── add_to_wishlist.php         # Add to wishlist
│   ├── remove_from_cart.php        # Remove from cart
│   ├── get_cart_count.php          # Get cart item count
│   └── get_wishlist_count.php      # Get wishlist count
├── includes/                       # Core PHP files
│   ├── config.php                  # Configuration
│   ├── database.php                # Database connection
│   ├── auth.php                    # Authentication functions
│   ├── functions.php               # Helper functions
│   ├── header.php                  # Page header template
│   └── footer.php                  # Page footer template
├── assets/
│   ├── css/
│   │   └── style.css               # Main stylesheet
│   ├── js/
│   │   └── main.js                 # Main JavaScript
│   └── images/                     # Logo and images
├── uploads/
│   ├── products/                   # Product images
│   └── banners/                    # Banner images
├── logs/                           # Error logs
├── index.php                       # Homepage
├── login.php                       # Login page
├── register.php                    # Registration page
├── products.php                    # Product listing
├── product-detail.php              # Product details
├── logout.php                      # Logout handler
├── technova_database.sql           # Database SQL file
└── README.md                       # This file
```

---

## 🔐 Demo Credentials

### Admin Account
- **Email**: admin@technova.com
- **Password**: admin123
- **Role**: Full access to all features

### Editor Account
- **Email**: editor@technova.com
- **Password**: editor123
- **Role**: Limited access (Products, Categories, Brands)

### Customer Account
- **Email**: customer@technova.com
- **Password**: customer123
- **Role**: Standard user account

---

## 🎯 Key Features Breakdown

### 1. Product Management
- Add/Edit/Delete products
- Upload multiple images per product
- Set discounts and special offers
- Manage stock levels
- Add detailed specifications
- Featured product selection

### 2. User Management
- Role-based access control (RBAC)
- User registration and login
- Profile management
- Address management
- Order history tracking
- Wishlist functionality

### 3. Shopping System
- Product filtering and search
- Shopping cart management
- Wishlist system
- Checkout process
- Order placement
- Order tracking

### 4. Admin Dashboard
- Real-time statistics
- Product analytics
- User analytics
- Order management
- Revenue tracking
- Top-selling products

### 5. Security
- SQL injection prevention (Prepared statements)
- XSS protection (HTML escaping)
- CSRF token validation
- Password hashing (bcrypt)
- Session management
- Input validation and sanitization

---

## 🔒 Security Features

1. **Password Security**
   - bcrypt hashing (cost factor: 10)
   - Minimum 6 characters
   - Unique salt for each password

2. **Session Security**
   - Session timeout (1 hour default)
   - Session fixation prevention
   - Secure cookie handling

3. **Input Validation**
   - Server-side validation for all inputs
   - Email validation
   - File upload validation
   - XSS prevention through htmlspecialchars()

4. **Database Security**
   - Prepared statements for all queries
   - Parameterized queries
   - SQL injection prevention

5. **CSRF Protection**
   - Token generation for forms
   - Token validation on submission
   - Unique tokens per session

---

## 🔌 API Endpoints

### Cart Operations
```
POST /api/add_to_cart.php
  Parameters: product_id, quantity
  Response: {status: bool, message: string}

POST /api/remove_from_cart.php
  Parameters: cart_item_id
  Response: {status: bool, message: string}

POST /api/update_cart_quantity.php
  Parameters: cart_item_id, quantity
  Response: {status: bool, message: string}

GET /api/get_cart_count.php
  Response: {count: number}
```

### Wishlist Operations
```
POST /api/add_to_wishlist.php
  Parameters: product_id
  Response: {status: bool, message: string}

POST /api/remove_from_wishlist.php
  Parameters: product_id
  Response: {status: bool, message: string}

GET /api/get_wishlist_count.php
  Response: {count: number}
```

---

## 🎨 Customization Guide

### Change Brand Colors
Edit `includes/config.php`:
```php
define('PRIMARY_COLOR', '#0066CC');      // Main brand color
define('SECONDARY_COLOR', '#333333');   // Text color
define('ACCENT_COLOR', '#FF6B35');      // Accent/highlight
```

### Change Site Name
Edit `includes/config.php`:
```php
define('SITE_NAME', 'Technova');
define('SITE_DESC', 'Your description here');
```

### Upload Logo
1. Place your logo in `assets/images/`
2. Update logo references in `includes/header.php` and `includes/footer.php`

### Customize Email Templates
Add email sending functionality in:
- `user/checkout.php` (order confirmation)
- `api/add_to_cart.php` (notifications)

---

## 🐛 Troubleshooting

### Issue: Database Connection Error
**Solution**: 
- Check MySQL is running in XAMPP
- Verify credentials in `includes/config.php`
- Ensure database `technova_db` exists

### Issue: Upload Not Working
**Solution**:
- Check folder permissions (`chmod 755 uploads/`)
- Verify PHP upload_max_filesize
- Check file type restrictions

### Issue: Login Not Working
**Solution**:
- Clear browser cookies and cache
- Check database for users table
- Verify password_hash() function enabled

### Issue: Static Files Not Loading
**Solution**:
- Check SITE_URL in config.php
- Verify files exist in assets/ folder
- Check file permissions
- Clear browser cache

### Issue: Session Not Persisting
**Solution**:
- Check PHP session.save_path
- Verify session directory permissions
- Check for session_destroy() calls

---

## 📞 Support & Documentation

### Common Tasks

**Add a New Product**:
1. Login as Admin/Editor
2. Go to Admin > Products
3. Click "Add Product"
4. Fill in details and upload images
5. Save

**Create a Category**:
1. Login as Admin/Editor
2. Go to Admin > Categories
3. Click "Add Category"
4. Enter category name and icon
5. Save

**Manage Orders**:
1. Login as Admin
2. Go to Admin > Orders
3. View order details
4. Update order status
5. Send notifications

**Add Promotional Banner**:
1. Login as Admin
2. Go to Admin > Banners
3. Click "Add Banner"
4. Upload image and set text
5. Set position and save

---

## 🚀 Deployment

### Before Deploying to Production

1. **Update Security Settings**
   - Change demo credentials
   - Update SITE_URL
   - Enable error logging
   - Disable display_errors

2. **Database Backup**
   ```bash
   mysqldump -u root technova_db > backup.sql
   ```

3. **SSL Certificate**
   - Install SSL certificate
   - Update URLs to HTTPS

4. **Performance Optimization**
   - Enable caching
   - Optimize images
   - Minify CSS/JS

5. **Testing**
   - Test all features
   - Test on different browsers
   - Test responsive design
   - Test payment integration

---

## 📜 License

This project is provided as-is for educational and commercial use.

---

## 🙏 Credits

**Technova** - Premium Electronics E-Commerce Platform  
Built with PHP, MySQL, Bootstrap 5, and modern web technologies.

---

## 📝 Version History

### Version 1.0.0 (Current)
- Initial release
- Full e-commerce functionality
- Admin panel with role-based access
- Product management system
- User authentication and profiles
- Shopping cart and checkout
- Order management
- Review and rating system
- Responsive design

---

**Happy Selling! 🎉**

For questions or issues, please refer to the setup instructions or contact support.

