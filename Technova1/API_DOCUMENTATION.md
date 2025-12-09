# Technova API Documentation

Complete API reference for all AJAX endpoints and available functions in the Technova platform.

## 📡 Base Information

- **Base URL**: `http://localhost/php/Technova1`
- **All endpoints** return JSON responses
- **Authentication**: Session-based (user must be logged in)
- **Request Method**: POST for state-changing operations, GET for retrieval

## 🛒 Cart Endpoints

### 1. Add to Cart

**Endpoint**: `/api/add_to_cart.php`  
**Method**: POST  
**Authentication**: Required

**Parameters**:
```json
{
  "product_id": 1,
  "quantity": 2
}
```

**Response (Success)**:
```json
{
  "success": true,
  "message": "Product added to cart",
  "cart_count": 5
}
```

**Response (Error)**:
```json
{
  "success": false,
  "message": "Product out of stock"
}
```

**Example Usage** (JavaScript):
```javascript
const data = {
  product_id: 1,
  quantity: 2
};

fetch('/api/add_to_cart.php', {
  method: 'POST',
  headers: {
    'Content-Type': 'application/x-www-form-urlencoded'
  },
  body: new URLSearchParams(data)
})
.then(response => response.json())
.then(data => {
  if (data.success) {
    console.log('Added to cart');
    updateCartCount();
  }
});
```

---

### 2. Remove from Cart

**Endpoint**: `/api/remove_from_cart.php`  
**Method**: POST  
**Authentication**: Required

**Parameters**:
```json
{
  "cart_item_id": 5
}
```

**Response**:
```json
{
  "success": true,
  "message": "Item removed from cart"
}
```

**Example Usage**:
```javascript
function removeFromCart(cartItemId) {
  fetch('/api/remove_from_cart.php', {
    method: 'POST',
    body: new URLSearchParams({
      cart_item_id: cartItemId
    })
  })
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      location.reload();
    }
  });
}
```

---

### 3. Update Cart Quantity

**Endpoint**: `/api/update_cart_quantity.php`  
**Method**: POST  
**Authentication**: Required

**Parameters**:
```json
{
  "cart_item_id": 5,
  "quantity": 3
}
```

**Response**:
```json
{
  "success": true,
  "message": "Quantity updated",
  "updated_total": 15000
}
```

**Note**: If quantity is set to 0, the item is removed from cart.

---

### 4. Get Cart Count

**Endpoint**: `/api/get_cart_count.php`  
**Method**: GET  
**Authentication**: Required

**Response**:
```json
{
  "count": 5
}
```

**Example Usage**:
```javascript
function updateCartCount() {
  fetch('/api/get_cart_count.php')
    .then(response => response.json())
    .then(data => {
      document.getElementById('cart-badge').textContent = data.count;
    });
}
```

---

## ❤️ Wishlist Endpoints

### 1. Add to Wishlist

**Endpoint**: `/api/add_to_wishlist.php`  
**Method**: POST  
**Authentication**: Required

**Parameters**:
```json
{
  "product_id": 1
}
```

**Response**:
```json
{
  "success": true,
  "message": "Added to wishlist"
}
```

**Error Response**:
```json
{
  "success": false,
  "message": "Already in wishlist"
}
```

---

### 2. Remove from Wishlist

**Endpoint**: `/api/remove_from_wishlist.php`  
**Method**: POST  
**Authentication**: Required

**Parameters**:
```json
{
  "wishlist_id": 3
}
```

**Response**:
```json
{
  "success": true,
  "message": "Removed from wishlist"
}
```

---

### 3. Get Wishlist Count

**Endpoint**: `/api/get_wishlist_count.php`  
**Method**: GET  
**Authentication**: Required

**Response**:
```json
{
  "count": 2
}
```

---

## 🛠️ Helper Functions

### Database Functions

All database operations use the `$db` object, which is a MySQLi connection wrapper.

```php
// Query with result
$result = $db->query("SELECT * FROM products");
$products = $result->fetch_all(MYSQLI_ASSOC);

// Prepared statement
$stmt = $db->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

// Insert/Update
$stmt = $db->prepare("INSERT INTO products (name, price) VALUES (?, ?)");
$stmt->bind_param("sd", $name, $price);
$stmt->execute();

// Get last inserted ID
$last_id = $db->lastInsertId();

// Get affected rows
$affected = $db->affectedRows();
```

### Authentication Functions

```php
// Check if user is logged in
if (isLoggedIn()) {
  // User is logged in
}

// Get current user data
$user = getCurrentUser();
echo $user['first_name'];
echo $user['email'];

// Check if user has specific role
if (checkRole('admin')) {
  // User is admin
}

// Require specific role (redirects if not)
requireAdmin();              // Only admin
requireAdminOrEditor();      // Admin or editor
requireCustomer();           // Any logged-in user

// Generate CSRF token
$token = generateCSRFToken();

// Verify CSRF token
if (!verifyCSRFFromRequest()) {
  die('Invalid token');
}

// Create CSRF form field
echo getCSRFField();  // Outputs hidden input

// Login user
loginUser($email, $password);

// Logout user
logoutUser();
```

### Input Sanitization Functions

```php
// Sanitize general input
$name = sanitizeInput($_POST['name']);

// Sanitize email
$email = sanitizeEmail($_POST['email']);

// Validate email format
if (!validateEmail($email)) {
  echo "Invalid email";
}

// Hash password
$hash = hashPassword($password);

// Verify password
if (verifyPassword($password, $hash)) {
  // Password matches
}
```

### Cart & Wishlist Functions

```php
// Get user's cart ID (creates if doesn't exist)
$cart_id = getUserCart($user_id);

// Get cart total
$total = getCartTotal($cart_id);

// Check if product is in wishlist
if (isProductInWishlist($user_id, $product_id)) {
  echo "In wishlist";
}

// Get wishlist count
$count = getWishlistCount($user_id);

// Get cart count
$count = getCartCount($cart_id);
```

### Formatting Functions

```php
// Format price with currency symbol
echo formatPrice(1500);  // Output: ₹1,500

// Format currency
echo formatCurrency(1500);  // Output: ₹1,500.00

// Get star rating HTML
echo getStarRating(4.5);  // Output: ★★★★☆ (4.5/5)

// Truncate text
echo truncateText("Long text here", 20);  // Output: "Long text here..."

// Format date
echo formatDate($timestamp);  // Output: Jan 15, 2024

// Calculate discount percentage
echo calculateDiscount(1000, 800);  // Output: 20%
```

### File Upload Functions

```php
// Validate image file
if (validateImageFile($_FILES['image'])) {
  // File is valid
}

// Upload product image
$filename = uploadProductImage($_FILES['image']);
// Returns: products/image_12345.jpg

// Upload banner image
$filename = uploadBannerImage($_FILES['image']);
// Returns: banners/banner_12345.jpg

// Get file MIME type
$mime = getMimeType("image.jpg");  // Output: image/jpeg
```

### Database Query Helpers

```php
// Get product by ID with full details
$product = getProductDetails($product_id);

// Search products
$results = searchProducts($query, $limit = 20);

// Get products by category
$products = getProductsByCategory($category_id, $limit = 12);

// Get featured products
$featured = getFeaturedProducts($limit = 6);

// Get top-rated products
$top_rated = getTopRatedProducts($limit = 5);

// Get related products
$related = getRelatedProducts($product_id, $limit = 4);

// Get user orders
$orders = getUserOrders($user_id);

// Get order details
$order = getOrderDetails($order_id);
```

### Other Utility Functions

```php
// Generate unique order number
$order_number = generateOrderNumber();  // Output: ORD-2024-001234

// Send redirect (with base URL handling)
redirect('/user/dashboard.php');

// Set flash message (one-time message)
setFlashMessage('Order placed successfully!', 'success');

// Get flash message
$message = getFlashMessage();

// Generate random string
$random = generateRandomString(16);

// Check if connection is secure HTTPS
if (isSecureConnection()) {
  // HTTPS is enabled
}

// Get client IP address
$ip = getClientIP();

// Log activity
logActivity($user_id, 'action_type', 'description');
```

---

## 🔑 Response Codes

| Code | Meaning |
|------|---------|
| 200 | OK - Request successful |
| 400 | Bad Request - Invalid parameters |
| 401 | Unauthorized - Not logged in |
| 403 | Forbidden - Insufficient permissions |
| 404 | Not Found - Resource doesn't exist |
| 500 | Internal Server Error |

---

## 🔐 Security Headers

All API responses include these security headers:

```
X-Content-Type-Options: nosniff
X-Frame-Options: SAMEORIGIN
X-XSS-Protection: 1; mode=block
Strict-Transport-Security: max-age=31536000; includeSubDomains
```

---

## 🧪 Testing Examples

### Testing Add to Cart

```bash
curl -X POST http://localhost/php/Technova1/api/add_to_cart.php \
  -H "Content-Type: application/x-www-form-urlencoded" \
  -d "product_id=1&quantity=2" \
  -b "PHPSESSID=your_session_id"
```

### Testing Remove from Cart

```bash
curl -X POST http://localhost/php/Technova1/api/remove_from_cart.php \
  -d "cart_item_id=5" \
  -b "PHPSESSID=your_session_id"
```

### Testing Get Cart Count

```bash
curl http://localhost/php/Technova1/api/get_cart_count.php \
  -b "PHPSESSID=your_session_id"
```

---

## ⚠️ Error Handling

All endpoints implement proper error handling:

```javascript
// Example error handling
fetch('/api/add_to_cart.php', { /* ... */ })
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      // Success handling
      console.log(data.message);
    } else {
      // Error handling
      console.error(data.message);
      showErrorNotification(data.message);
    }
  })
  .catch(error => {
    console.error('Network error:', error);
  });
```

---

## 📝 Rate Limiting

Currently, no rate limiting is implemented. For production:

1. Add IP-based rate limiting
2. Implement request throttling
3. Add CAPTCHA for sensitive operations

---

## 🔄 Webhook Events (Future)

Reserved for future implementation:
- Order placed webhook
- Payment confirmation webhook
- Low stock notification webhook
- User review submitted webhook

---

## 📞 API Support

For issues or questions:
1. Check error messages in browser console
2. Review server logs: `C:\xampp\apache\logs\error.log`
3. Enable debug mode in config.php
4. Contact development team

---

**API Version**: 1.0  
**Last Updated**: 2024
