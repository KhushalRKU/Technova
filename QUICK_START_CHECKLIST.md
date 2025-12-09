# Technova - Quick Start Checklist

A comprehensive checklist to quickly verify your Technova installation and begin testing.

## ✅ Pre-Installation Checklist

- [ ] XAMPP installed (version 8.0 or higher)
- [ ] Apache, MySQL, and PHP are compatible
- [ ] At least 500MB free disk space
- [ ] Project folder exists: `C:\xampp\htdocs\php\Technova1\`
- [ ] Administrator access to computer

## 🚀 Installation Steps

### Phase 1: Server Setup
- [ ] Start XAMPP Control Panel
- [ ] Click "Start" for Apache (should show "Running" in green)
- [ ] Click "Start" for MySQL (should show "Running" in green)
- [ ] Wait 30 seconds for both services to fully initialize
- [ ] Verify phpMyAdmin access: http://localhost/phpmyadmin

### Phase 2: Database Setup
- [ ] Log into phpMyAdmin
- [ ] Create new database named: `technova`
- [ ] Select collation: `utf8mb4_unicode_ci`
- [ ] Import SQL file: `Technova1/technova_database.sql`
- [ ] Verify 13 tables created:
  - [ ] users
  - [ ] roles
  - [ ] categories
  - [ ] brands
  - [ ] products
  - [ ] product_images
  - [ ] wishlist
  - [ ] carts
  - [ ] cart_items
  - [ ] orders
  - [ ] order_items
  - [ ] reviews
  - [ ] banners

### Phase 3: File Verification
- [ ] Check `includes/config.php` exists
- [ ] Check `includes/database.php` exists
- [ ] Check `includes/auth.php` exists
- [ ] Check `includes/functions.php` exists
- [ ] Check `includes/header.php` exists
- [ ] Check `includes/footer.php` exists
- [ ] Check `admin/` folder exists with:
  - [ ] dashboard.php
  - [ ] products.php
  - [ ] categories.php
  - [ ] brands.php
  - [ ] banners.php
  - [ ] users.php
  - [ ] orders.php
- [ ] Check `user/` folder exists with:
  - [ ] dashboard.php
  - [ ] profile.php
  - [ ] cart.php
  - [ ] wishlist.php
  - [ ] orders.php
  - [ ] checkout.php
- [ ] Check `api/` folder exists with all endpoint files
- [ ] Check `uploads/` folder exists with subdirectories:
  - [ ] products/
  - [ ] banners/

### Phase 4: Permissions
- [ ] Right-click `uploads/products/` → Properties → Security
  - [ ] Grant "Modify" permission to IUSR or Everyone
- [ ] Right-click `uploads/banners/` → Properties → Security
  - [ ] Grant "Modify" permission to IUSR or Everyone
- [ ] Verify `includes/` folder is readable

### Phase 5: Configuration Verification
- [ ] Open `includes/config.php`
- [ ] Verify database credentials:
  - [ ] DB_HOST = 'localhost'
  - [ ] DB_USER = 'root'
  - [ ] DB_PASS = '' (empty for local)
  - [ ] DB_NAME = 'technova'
- [ ] Verify site constants:
  - [ ] SITE_URL = 'http://localhost/php/Technova1'
  - [ ] SITE_NAME = 'Technova'

## 🧪 Testing Phase 1: Basic Access

### Homepage Test
- [ ] Navigate to: http://localhost/php/Technova1/
- [ ] Verify homepage loads without errors
- [ ] Check Technova logo appears
- [ ] Verify navigation bar is visible
- [ ] Test search bar is functional
- [ ] Check product cards display with images

### Login Test - Admin Account
- [ ] Click "Login" in navigation
- [ ] Enter: `admin@technova.com`
- [ ] Enter password: `admin123`
- [ ] Click "Login"
- [ ] Verify redirected to dashboard

### Login Test - Editor Account
- [ ] Logout (click profile icon → Logout)
- [ ] Login with: `editor@technova.com` / `editor123`
- [ ] Verify redirected to dashboard
- [ ] Verify "Products" link visible

### Login Test - Customer Account
- [ ] Logout
- [ ] Login with: `customer@technova.com` / `customer123`
- [ ] Verify in user dashboard
- [ ] Verify user menu shows correct options

## 🧪 Testing Phase 2: Navigation & Pages

### Product Browsing
- [ ] Navigate to Products page: http://localhost/php/Technova1/products.php
- [ ] Verify products display (should show demo products from database)
- [ ] Test product filtering:
  - [ ] Select category → products filter
  - [ ] Select brand → products filter
  - [ ] Adjust price range → products filter
  - [ ] Select rating filter → products filter
- [ ] Test sorting:
  - [ ] Sort by "Newest"
  - [ ] Sort by "Popular"
  - [ ] Sort by "Price: Low to High"
  - [ ] Sort by "Price: High to Low"
- [ ] Test search:
  - [ ] Type in search box
  - [ ] Verify matching products appear
- [ ] Click product → should open product detail page

### Product Detail Page
- [ ] Click on any product
- [ ] Verify product details display:
  - [ ] Product name
  - [ ] Product images (gallery)
  - [ ] Price and discount percentage
  - [ ] Stock status
  - [ ] Product specifications
  - [ ] Customer reviews section
  - [ ] Related products
- [ ] Test image gallery:
  - [ ] Click thumbnail → main image changes
  - [ ] Hover shows zoom effect

### User Dashboard (Logged in as Customer)
- [ ] Navigate to: http://localhost/php/Technova1/user/dashboard.php
- [ ] Verify stats cards display:
  - [ ] Total Orders
  - [ ] Total Spent
  - [ ] Wishlist Items
  - [ ] Cart Items
- [ ] Verify recent orders list displays
- [ ] Verify quick action buttons visible

### User Profile
- [ ] Click "Profile" in user menu
- [ ] Verify current user info displays
- [ ] Test edit profile:
  - [ ] Change first name
  - [ ] Change last name
  - [ ] Fill in address details
  - [ ] Click Save
  - [ ] Verify flash message "Profile updated successfully"

## 🛒 Testing Phase 3: Shopping Features

### Add to Cart
- [ ] Navigate to products page
- [ ] Click "Add to Cart" on any product
- [ ] Verify success message appears
- [ ] Check cart count badge increases (top right)
- [ ] Navigate to shopping cart: http://localhost/php/Technova1/user/cart.php
- [ ] Verify product appears in cart with:
  - [ ] Product image
  - [ ] Product name
  - [ ] Quantity selector
  - [ ] Unit price
  - [ ] Total price
  - [ ] Remove button

### Cart Operations
- [ ] Increase quantity using + button
  - [ ] Verify cart total updates
- [ ] Decrease quantity using - button
  - [ ] Verify cart total updates
- [ ] Remove item using Remove button
  - [ ] Verify item removed from cart
  - [ ] Verify totals recalculate
- [ ] Add multiple products:
  - [ ] Verify cart shows all items
  - [ ] Verify subtotal calculation is correct

### Cart Summary
- [ ] Verify subtotal calculation (unit price × quantity)
- [ ] Verify tax calculation (10% of subtotal)
- [ ] Verify shipping cost ($50 flat)
- [ ] Verify total calculation (subtotal + tax + shipping)

### Wishlist
- [ ] Go to product page
- [ ] Click heart icon to add to wishlist
- [ ] Verify "Added to wishlist" message
- [ ] Navigate to Wishlist: http://localhost/php/Technova1/user/wishlist.php
- [ ] Verify product appears in wishlist
- [ ] Test remove from wishlist:
  - [ ] Click remove button
  - [ ] Verify product removed

### Checkout Process
- [ ] With items in cart, click "Proceed to Checkout"
- [ ] Verify checkout page loads
- [ ] Verify shipping address form populated with:
  - [ ] Address from profile
  - [ ] City from profile
  - [ ] State from profile
- [ ] Verify payment method options:
  - [ ] Cash on Delivery (selected by default)
  - [ ] Credit/Debit Card (disabled)
- [ ] Verify order summary shows:
  - [ ] All cart items
  - [ ] Subtotal, tax, shipping calculations
  - [ ] Final total
- [ ] Modify shipping address:
  - [ ] Change address field
  - [ ] Verify changes don't affect total
- [ ] Click "Place Order"
- [ ] Verify success message
- [ ] Verify redirected to order detail page
- [ ] Verify order displays:
  - [ ] Order number
  - [ ] Order date
  - [ ] Order items with quantities
  - [ ] Shipping address
  - [ ] Order total

### Order History
- [ ] Navigate to Orders: http://localhost/php/Technova1/user/orders.php
- [ ] Verify recently placed order appears in list
- [ ] Click "View Details"
- [ ] Verify order detail page shows all information

## 👨‍💼 Testing Phase 4: Admin Features

### Admin Dashboard
- [ ] Logout and login with admin@technova.com / admin123
- [ ] Navigate to: http://localhost/php/Technova1/admin/dashboard.php
- [ ] Verify statistics display:
  - [ ] Total Products count
  - [ ] Total Users count
  - [ ] Total Orders count
  - [ ] Total Revenue
- [ ] Verify recent orders table shows data
- [ ] Verify top products table shows data

### Product Management
- [ ] Click "Products" in admin menu
- [ ] Verify product list displays with:
  - [ ] Product name
  - [ ] Category
  - [ ] Stock quantity
  - [ ] Price
  - [ ] Edit/Delete buttons
- [ ] Test Add Product:
  - [ ] Click "Add Product" button
  - [ ] Fill in form fields
  - [ ] Upload product image
  - [ ] Click Save
  - [ ] Verify product appears in list
- [ ] Test Edit Product:
  - [ ] Click Edit on a product
  - [ ] Modify fields
  - [ ] Click Save
  - [ ] Verify changes saved
- [ ] Test Delete Product:
  - [ ] Click Delete on a product
  - [ ] Confirm deletion
  - [ ] Verify product removed from list

### Category Management
- [ ] Click "Categories" in admin menu
- [ ] Verify category table displays
- [ ] Test add category:
  - [ ] Click Add Category
  - [ ] Fill form
  - [ ] Save
- [ ] Verify category appears in product filters

### Brand Management
- [ ] Click "Brands" in admin menu
- [ ] Verify brand table displays
- [ ] Check product count shows correctly

### User Management
- [ ] Click "Users" in admin menu
- [ ] Verify user list displays with:
  - [ ] User name
  - [ ] Email
  - [ ] Role
  - [ ] Status
  - [ ] Joined date

### Order Management
- [ ] Click "Orders" in admin menu
- [ ] Verify order list displays with:
  - [ ] Order number
  - [ ] Customer name
  - [ ] Order amount
  - [ ] Status
  - [ ] Date
- [ ] Click View Details on an order
- [ ] Verify order information displays correctly

## 🔒 Security Testing

### Session Security
- [ ] Login with customer account
- [ ] Open browser dev tools (F12)
- [ ] Check for CSRF tokens in form submissions
- [ ] Close browser
- [ ] Reopen browser and go to cart → should require login

### Input Validation
- [ ] Try injecting SQL in search: `' OR '1'='1`
  - [ ] Should show no results (not execute)
- [ ] Try XSS: `<script>alert('xss')</script>` in search
  - [ ] Should not execute script
- [ ] Register with invalid email format
  - [ ] Should show validation error

### File Upload Security
- [ ] Try uploading non-image file (txt, pdf)
  - [ ] Should show validation error
- [ ] Try uploading large file (>5MB)
  - [ ] Should show file size error
- [ ] Upload valid image
  - [ ] Should succeed
  - [ ] File should be renamed (random name)

## 📱 Responsive Design Testing

### Mobile View (375px width)
- [ ] Navigate to homepage
- [ ] Verify header is responsive
  - [ ] Logo visible and sized correctly
  - [ ] Menu collapses to hamburger icon
  - [ ] Search bar is visible
- [ ] Verify product grid stacks to single column
- [ ] Test product detail page
  - [ ] Image gallery is accessible
  - [ ] Specifications display correctly
- [ ] Test cart page
  - [ ] Cart items display vertically
  - [ ] Summary is readable

### Tablet View (768px width)
- [ ] Navigate to homepage
- [ ] Verify 2-column product grid
- [ ] Test product filtering sidebar
  - [ ] Should remain visible
- [ ] Test form layouts

### Desktop View (1200px width)
- [ ] Navigate to homepage
- [ ] Verify 3-4 column product grid
- [ ] Test filtering sidebar
- [ ] Verify hover effects work

## 🧹 Post-Testing Checklist

- [ ] No console errors in browser dev tools
- [ ] No 404 errors in network tab
- [ ] Session timeout works (1 hour)
- [ ] Logout successfully clears session
- [ ] Images load correctly from uploads/
- [ ] Database queries complete without errors
- [ ] Forms submit successfully with validation

## 📊 Performance Checks

- [ ] Homepage loads in <3 seconds
- [ ] Product list loads in <2 seconds
- [ ] Product detail loads in <2 seconds
- [ ] Cart operations respond in <1 second
- [ ] Admin pages load in <3 seconds

## 🐛 Common Issues & Solutions

### Issue: "Connection refused" error
**Solution**: 
- [ ] Verify MySQL is running in XAMPP
- [ ] Check DB credentials in config.php
- [ ] Restart MySQL service

### Issue: Page shows blank/500 error
**Solution**:
- [ ] Check Apache error log: C:\xampp\apache\logs\error.log
- [ ] Check PHP error log: C:\xampp\php\logs\php_error.log
- [ ] Enable error reporting in config.php

### Issue: File upload not working
**Solution**:
- [ ] Verify uploads/ folders exist
- [ ] Check folder permissions (right-click → Properties → Security)
- [ ] Verify upload_max_filesize in php.ini
- [ ] Restart Apache

### Issue: Cart not saving after page refresh
**Solution**:
- [ ] Verify user is logged in
- [ ] Check cart_items table in phpMyAdmin
- [ ] Verify session is active

### Issue: Product images not displaying
**Solution**:
- [ ] Check image files exist in uploads/products/
- [ ] Verify image file permissions
- [ ] Check database product_images table has image_url

## ✨ Features to Verify Completion

### Frontend Features
- [x] Homepage with hero section
- [x] Product browsing and search
- [x] Product filtering (category, brand, price, rating)
- [x] Product detail page with gallery
- [x] Customer reviews
- [x] Shopping cart
- [x] Wishlist
- [x] User authentication (login/register)
- [x] User dashboard
- [x] User profile management
- [x] Order checkout
- [x] Order history
- [x] Responsive mobile design

### Admin Features
- [x] Admin dashboard with statistics
- [x] Product CRUD (Create, Read, Update, Delete)
- [x] Product image uploads
- [x] Category management
- [x] Brand management
- [x] Banner management
- [x] User management
- [x] Order management
- [x] Role-based access control

### Security Features
- [x] CSRF token protection
- [x] SQL injection prevention (prepared statements)
- [x] XSS prevention (output encoding)
- [x] Password hashing (bcrypt)
- [x] Session management and timeout
- [x] File upload validation
- [x] Input validation and sanitization

## 📞 Final Verification

- [ ] All pages load without errors
- [ ] All forms submit successfully
- [ ] All database operations work
- [ ] All images display correctly
- [ ] Security measures are in place
- [ ] Responsive design works on all devices
- [ ] Performance is acceptable
- [ ] Documentation is complete

## 🎉 Deployment Ready!

Once all items in this checklist are verified:

1. ✅ Document any customizations made
2. ✅ Back up database: `technova_database.sql`
3. ✅ Export project folder as backup
4. ✅ Create user manual for admins
5. ✅ Set up regular backup schedule
6. ✅ Plan for production deployment (when needed)

---

**Status**: Complete ✅  
**Date Checked**: _________________  
**Checked By**: _________________  
**Notes**: _________________________

---

For detailed setup information, see [SETUP_GUIDE.md](SETUP_GUIDE.md)  
For API documentation, see [API_DOCUMENTATION.md](API_DOCUMENTATION.md)
