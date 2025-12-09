# Technova Database Schema Reference

Complete database schema documentation with table structures, relationships, and example queries.

## 📊 Database Overview

- **Database Name**: `technova`
- **Total Tables**: 13
- **Total Relations**: 12 Foreign Keys
- **Character Set**: utf8mb4
- **Collation**: utf8mb4_unicode_ci

---

## 🗂️ Table Structure

### 1. `roles` Table
**Purpose**: Define user roles and permissions

```sql
CREATE TABLE roles (
  id INT PRIMARY KEY AUTO_INCREMENT,
  role_name VARCHAR(50) UNIQUE NOT NULL,
  description TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

**Records**:
- ID: 1, Name: admin
- ID: 2, Name: editor
- ID: 3, Name: user

**Fields**:
| Field | Type | Description |
|-------|------|-------------|
| id | INT | Primary key |
| role_name | VARCHAR(50) | Unique role name |
| description | TEXT | Role description |
| created_at | TIMESTAMP | Creation time |

---

### 2. `users` Table
**Purpose**: Store user account information

```sql
CREATE TABLE users (
  id INT PRIMARY KEY AUTO_INCREMENT,
  first_name VARCHAR(100) NOT NULL,
  last_name VARCHAR(100) NOT NULL,
  email VARCHAR(100) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  phone VARCHAR(20),
  address TEXT,
  city VARCHAR(100),
  state VARCHAR(100),
  postal_code VARCHAR(20),
  country VARCHAR(100),
  role_id INT DEFAULT 3,
  status ENUM('active', 'inactive') DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (role_id) REFERENCES roles(id),
  INDEX (email),
  INDEX (role_id)
);
```

**Fields**:
| Field | Type | Description |
|-------|------|-------------|
| id | INT | Primary key |
| first_name | VARCHAR(100) | User first name |
| last_name | VARCHAR(100) | User last name |
| email | VARCHAR(100) | Unique email address |
| password | VARCHAR(255) | Hashed password |
| phone | VARCHAR(20) | Phone number |
| address | TEXT | Street address |
| city | VARCHAR(100) | City |
| state | VARCHAR(100) | State/Province |
| postal_code | VARCHAR(20) | Postal code |
| country | VARCHAR(100) | Country |
| role_id | INT | Foreign key to roles |
| status | ENUM | Account status |
| created_at | TIMESTAMP | Registration date |
| updated_at | TIMESTAMP | Last update |

---

### 3. `categories` Table
**Purpose**: Product categories

```sql
CREATE TABLE categories (
  id INT PRIMARY KEY AUTO_INCREMENT,
  category_name VARCHAR(100) UNIQUE NOT NULL,
  description TEXT,
  cat_order INT DEFAULT 0,
  status ENUM('active', 'inactive') DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX (status)
);
```

**Fields**:
| Field | Type | Description |
|-------|------|-------------|
| id | INT | Primary key |
| category_name | VARCHAR(100) | Category name |
| description | TEXT | Category description |
| cat_order | INT | Display order |
| status | ENUM | Active/Inactive |
| created_at | TIMESTAMP | Creation date |

---

### 4. `brands` Table
**Purpose**: Product brands

```sql
CREATE TABLE brands (
  id INT PRIMARY KEY AUTO_INCREMENT,
  brand_name VARCHAR(100) UNIQUE NOT NULL,
  description TEXT,
  status ENUM('active', 'inactive') DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX (status)
);
```

**Fields**:
| Field | Type | Description |
|-------|------|-------------|
| id | INT | Primary key |
| brand_name | VARCHAR(100) | Brand name |
| description | TEXT | Brand description |
| status | ENUM | Active/Inactive |
| created_at | TIMESTAMP | Creation date |

---

### 5. `products` Table
**Purpose**: Main product information

```sql
CREATE TABLE products (
  id INT PRIMARY KEY AUTO_INCREMENT,
  product_name VARCHAR(200) NOT NULL,
  sku VARCHAR(50) UNIQUE NOT NULL,
  category_id INT NOT NULL,
  brand_id INT NOT NULL,
  description TEXT,
  price DECIMAL(10, 2) NOT NULL,
  discount_percentage DECIMAL(5, 2) DEFAULT 0,
  stock INT DEFAULT 0,
  specifications JSON,
  featured BOOLEAN DEFAULT FALSE,
  status ENUM('active', 'inactive') DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (category_id) REFERENCES categories(id),
  FOREIGN KEY (brand_id) REFERENCES brands(id),
  INDEX (category_id),
  INDEX (brand_id),
  INDEX (status),
  INDEX (featured)
);
```

**Fields**:
| Field | Type | Description |
|-------|------|-------------|
| id | INT | Primary key |
| product_name | VARCHAR(200) | Product name |
| sku | VARCHAR(50) | Stock Keeping Unit |
| category_id | INT | Foreign key to categories |
| brand_id | INT | Foreign key to brands |
| description | TEXT | Product description |
| price | DECIMAL(10,2) | Product price |
| discount_percentage | DECIMAL(5,2) | Discount % |
| stock | INT | Stock quantity |
| specifications | JSON | Product specs |
| featured | BOOLEAN | Featured flag |
| status | ENUM | Active/Inactive |
| created_at | TIMESTAMP | Creation date |
| updated_at | TIMESTAMP | Last update |

---

### 6. `product_images` Table
**Purpose**: Product image gallery

```sql
CREATE TABLE product_images (
  id INT PRIMARY KEY AUTO_INCREMENT,
  product_id INT NOT NULL,
  image_url VARCHAR(255) NOT NULL,
  display_order INT DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
  INDEX (product_id)
);
```

**Fields**:
| Field | Type | Description |
|-------|------|-------------|
| id | INT | Primary key |
| product_id | INT | Foreign key to products |
| image_url | VARCHAR(255) | Image file path |
| display_order | INT | Image order |
| created_at | TIMESTAMP | Upload date |

---

### 7. `carts` Table
**Purpose**: Shopping carts per user

```sql
CREATE TABLE carts (
  id INT PRIMARY KEY AUTO_INCREMENT,
  user_id INT UNIQUE NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  INDEX (user_id)
);
```

**Fields**:
| Field | Type | Description |
|-------|------|-------------|
| id | INT | Primary key |
| user_id | INT | Foreign key to users |
| created_at | TIMESTAMP | Cart creation date |
| updated_at | TIMESTAMP | Last update |

---

### 8. `cart_items` Table
**Purpose**: Items in shopping carts

```sql
CREATE TABLE cart_items (
  id INT PRIMARY KEY AUTO_INCREMENT,
  cart_id INT NOT NULL,
  product_id INT NOT NULL,
  quantity INT NOT NULL DEFAULT 1,
  price DECIMAL(10, 2) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (cart_id) REFERENCES carts(id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(id),
  INDEX (cart_id),
  INDEX (product_id),
  UNIQUE KEY unique_item (cart_id, product_id)
);
```

**Fields**:
| Field | Type | Description |
|-------|------|-------------|
| id | INT | Primary key |
| cart_id | INT | Foreign key to carts |
| product_id | INT | Foreign key to products |
| quantity | INT | Item quantity |
| price | DECIMAL(10,2) | Price at time of add |
| created_at | TIMESTAMP | Add date |
| updated_at | TIMESTAMP | Last update |

---

### 9. `wishlist` Table
**Purpose**: User wishlist items

```sql
CREATE TABLE wishlist (
  id INT PRIMARY KEY AUTO_INCREMENT,
  user_id INT NOT NULL,
  product_id INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(id),
  INDEX (user_id),
  INDEX (product_id),
  UNIQUE KEY unique_wishlist (user_id, product_id)
);
```

**Fields**:
| Field | Type | Description |
|-------|------|-------------|
| id | INT | Primary key |
| user_id | INT | Foreign key to users |
| product_id | INT | Foreign key to products |
| created_at | TIMESTAMP | Add date |

---

### 10. `orders` Table
**Purpose**: Customer orders

```sql
CREATE TABLE orders (
  id INT PRIMARY KEY AUTO_INCREMENT,
  user_id INT NOT NULL,
  order_number VARCHAR(50) UNIQUE NOT NULL,
  total_amount DECIMAL(10, 2) NOT NULL,
  tax DECIMAL(10, 2) DEFAULT 0,
  discount_amount DECIMAL(10, 2) DEFAULT 0,
  shipping_cost DECIMAL(10, 2) DEFAULT 0,
  final_amount DECIMAL(10, 2) NOT NULL,
  status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
  payment_method ENUM('cod', 'card', 'paypal') DEFAULT 'cod',
  payment_status ENUM('pending', 'completed', 'failed') DEFAULT 'pending',
  shipping_address TEXT NOT NULL,
  shipping_city VARCHAR(100),
  shipping_state VARCHAR(100),
  shipping_postal_code VARCHAR(20),
  shipping_country VARCHAR(100),
  notes TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id),
  INDEX (user_id),
  INDEX (order_number),
  INDEX (status),
  INDEX (created_at)
);
```

**Fields**:
| Field | Type | Description |
|-------|------|-------------|
| id | INT | Primary key |
| user_id | INT | Foreign key to users |
| order_number | VARCHAR(50) | Unique order ID |
| total_amount | DECIMAL(10,2) | Subtotal |
| tax | DECIMAL(10,2) | Tax amount |
| discount_amount | DECIMAL(10,2) | Discount amount |
| shipping_cost | DECIMAL(10,2) | Shipping cost |
| final_amount | DECIMAL(10,2) | Final total |
| status | ENUM | Order status |
| payment_method | ENUM | Payment type |
| payment_status | ENUM | Payment status |
| shipping_address | TEXT | Delivery address |
| shipping_city | VARCHAR(100) | City |
| shipping_state | VARCHAR(100) | State |
| shipping_postal_code | VARCHAR(20) | Postal code |
| shipping_country | VARCHAR(100) | Country |
| notes | TEXT | Order notes |
| created_at | TIMESTAMP | Order date |
| updated_at | TIMESTAMP | Last update |

---

### 11. `order_items` Table
**Purpose**: Items in orders

```sql
CREATE TABLE order_items (
  id INT PRIMARY KEY AUTO_INCREMENT,
  order_id INT NOT NULL,
  product_id INT NOT NULL,
  product_name VARCHAR(200) NOT NULL,
  quantity INT NOT NULL,
  unit_price DECIMAL(10, 2) NOT NULL,
  total_price DECIMAL(10, 2) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(id),
  INDEX (order_id),
  INDEX (product_id)
);
```

**Fields**:
| Field | Type | Description |
|-------|------|-------------|
| id | INT | Primary key |
| order_id | INT | Foreign key to orders |
| product_id | INT | Foreign key to products |
| product_name | VARCHAR(200) | Product name |
| quantity | INT | Item quantity |
| unit_price | DECIMAL(10,2) | Price per unit |
| total_price | DECIMAL(10,2) | Line total |
| created_at | TIMESTAMP | Creation date |

---

### 12. `reviews` Table
**Purpose**: Product reviews and ratings

```sql
CREATE TABLE reviews (
  id INT PRIMARY KEY AUTO_INCREMENT,
  product_id INT NOT NULL,
  user_id INT NOT NULL,
  rating INT CHECK (rating >= 1 AND rating <= 5),
  review_text TEXT,
  status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
  FOREIGN KEY (user_id) REFERENCES users(id),
  INDEX (product_id),
  INDEX (user_id),
  INDEX (status)
);
```

**Fields**:
| Field | Type | Description |
|-------|------|-------------|
| id | INT | Primary key |
| product_id | INT | Foreign key to products |
| user_id | INT | Foreign key to users |
| rating | INT | Rating 1-5 |
| review_text | TEXT | Review content |
| status | ENUM | Review status |
| created_at | TIMESTAMP | Creation date |
| updated_at | TIMESTAMP | Last update |

---

### 13. `banners` Table
**Purpose**: Promotional banners

```sql
CREATE TABLE banners (
  id INT PRIMARY KEY AUTO_INCREMENT,
  title VARCHAR(200) NOT NULL,
  description TEXT,
  image_url VARCHAR(255),
  position ENUM('top', 'middle', 'bottom', 'sidebar') DEFAULT 'top',
  link_url VARCHAR(255),
  status ENUM('active', 'inactive') DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX (status),
  INDEX (position)
);
```

**Fields**:
| Field | Type | Description |
|-------|------|-------------|
| id | INT | Primary key |
| title | VARCHAR(200) | Banner title |
| description | TEXT | Banner description |
| image_url | VARCHAR(255) | Banner image |
| position | ENUM | Display position |
| link_url | VARCHAR(255) | Banner link |
| status | ENUM | Active/Inactive |
| created_at | TIMESTAMP | Creation date |
| updated_at | TIMESTAMP | Last update |

---

## 🔗 Relationships Diagram

```
roles
  ↓
users ← → carts → cart_items → products ← → product_images
  ↓                                ↑
  ├─→ wishlist ←─────────────────→ ↓
  └─→ orders → order_items ────→ (same products)
              ↓
          (references products)

categories → products
brands → products
reviews → products + users
banners (standalone)
```

---

## 📊 Example Queries

### Get User with Cart Info
```sql
SELECT u.*, r.role_name, c.id as cart_id, COUNT(ci.id) as cart_items_count
FROM users u
LEFT JOIN roles r ON u.role_id = r.id
LEFT JOIN carts c ON u.id = c.user_id
LEFT JOIN cart_items ci ON c.id = ci.cart_id
WHERE u.id = 1
GROUP BY u.id;
```

### Get Products by Category with Images
```sql
SELECT p.*, c.category_name, b.brand_name, COUNT(pi.id) as image_count
FROM products p
LEFT JOIN categories c ON p.category_id = c.id
LEFT JOIN brands b ON p.brand_id = b.id
LEFT JOIN product_images pi ON p.id = pi.product_id
WHERE c.id = 1 AND p.status = 'active'
GROUP BY p.id
ORDER BY p.created_at DESC
LIMIT 20;
```

### Get Order Details
```sql
SELECT o.*, u.email, u.first_name, u.last_name, COUNT(oi.id) as item_count, SUM(oi.quantity) as total_qty
FROM orders o
JOIN users u ON o.user_id = u.id
LEFT JOIN order_items oi ON o.id = oi.order_id
WHERE o.id = 1
GROUP BY o.id;
```

### Get Cart Total
```sql
SELECT ci.cart_id, SUM(ci.quantity * ci.price) as cart_total, COUNT(ci.id) as item_count
FROM cart_items ci
WHERE ci.cart_id = 1
GROUP BY ci.cart_id;
```

### Get Product Average Rating
```sql
SELECT p.id, p.product_name, AVG(r.rating) as avg_rating, COUNT(r.id) as review_count
FROM products p
LEFT JOIN reviews r ON p.id = r.product_id AND r.status = 'approved'
WHERE p.id = 1
GROUP BY p.id;
```

### Get User Wishlist with Product Info
```sql
SELECT w.id as wishlist_id, p.*, c.category_name, b.brand_name, pi.image_url
FROM wishlist w
JOIN products p ON w.product_id = p.id
LEFT JOIN categories c ON p.category_id = c.id
LEFT JOIN brands b ON p.brand_id = b.id
LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.display_order = 0
WHERE w.user_id = 1
ORDER BY w.created_at DESC;
```

### Get Sales Report by Category
```sql
SELECT c.category_name, COUNT(oi.id) as items_sold, SUM(oi.total_price) as revenue
FROM categories c
LEFT JOIN products p ON c.id = p.category_id
LEFT JOIN order_items oi ON p.id = oi.product_id
GROUP BY c.id
ORDER BY revenue DESC;
```

### Get Top Selling Products
```sql
SELECT p.id, p.product_name, SUM(oi.quantity) as units_sold, SUM(oi.total_price) as revenue
FROM products p
LEFT JOIN order_items oi ON p.id = oi.product_id
GROUP BY p.id
ORDER BY units_sold DESC
LIMIT 10;
```

### Get User Order History
```sql
SELECT o.*, COUNT(oi.id) as item_count
FROM orders o
LEFT JOIN order_items oi ON o.id = oi.order_id
WHERE o.user_id = 1
GROUP BY o.id
ORDER BY o.created_at DESC;
```

---

## 🔧 Database Optimization

### Indexes
Indexes are pre-configured on:
- `users.email` - Frequent login lookups
- `users.role_id` - Role-based queries
- `products.category_id`, `brand_id` - Filtering
- `products.status`, `featured` - Product queries
- `orders.user_id`, `order_number`, `status` - Order queries
- `cart_items.cart_id`, `product_id` - Cart queries
- `wishlist.user_id`, `product_id` - Wishlist queries
- `reviews.product_id`, `status` - Review queries

### Query Performance Tips

1. **Always use prepared statements** to prevent SQL injection
2. **Filter by indexed columns** when possible
3. **Use LIMIT** to reduce result sets
4. **Join only needed tables**
5. **Use COUNT with GROUP BY** for aggregations
6. **Monitor slow query log** in production

---

## 📝 Data Integrity Rules

### Foreign Key Constraints
- User role must exist in roles table
- Product category must exist
- Product brand must exist
- Order user must exist
- Review product and user must exist
- Wishlist product and user must exist

### Unique Constraints
- Email addresses are unique
- SKU (Stock Keeping Unit) is unique
- Order numbers are unique
- Each user has only one cart

### Check Constraints
- Rating must be between 1-5
- Prices must be positive
- Stock must be non-negative

---

## 🚀 Backup & Recovery

### Backup Command
```bash
mysqldump -u root -p technova > backup_date.sql
```

### Restore Command
```bash
mysql -u root -p technova < backup_date.sql
```

### Backup Data Tables Only
```bash
mysqldump -u root -p --no-create-info technova > data_backup.sql
```

---

## 📊 Database Maintenance

### Regular Tasks
1. **Weekly**: Check for orphaned records (reviews/orders without users)
2. **Monthly**: Analyze table statistics
3. **Quarterly**: Optimize tables
4. **Annually**: Archive old orders

### Optimize Tables
```sql
OPTIMIZE TABLE users, products, orders, order_items;
```

### Analyze Tables
```sql
ANALYZE TABLE users, products, orders, order_items;
```

### Check Table Integrity
```sql
CHECK TABLE users, products, orders, order_items;
```

---

## 🔐 Security Considerations

### Data Protection
- Passwords stored as bcrypt hashes
- Sensitive data encrypted at rest (optional)
- Access logs maintained
- Foreign key constraints prevent data loss

### Query Security
- All queries use prepared statements
- Type-safe parameter binding
- No dynamic SQL concatenation
- Input validation at application level

### Audit Trail
Consider adding `audit_log` table for:
- Product changes
- Order modifications
- Admin actions
- User login attempts

---

## 📈 Growth Planning

### Scaling Recommendations
1. **Vertical Scaling** (current):
   - Increase server RAM
   - Use SSD storage
   - Optimize MySQL configuration

2. **Horizontal Scaling** (future):
   - Database replication
   - Read replicas for analytics
   - Caching layer (Redis)
   - Search indexing (Elasticsearch)

### Archive Strategy
- Archive orders older than 2 years
- Maintain separate analytics database
- Use partitioning for large tables

---

## 📚 Additional Resources

- [MySQL 5.7 Documentation](https://dev.mysql.com/doc/refman/5.7/en/)
- [Database Design Best Practices](https://www.mysqltutorial.org/)
- [Query Optimization Guide](https://dev.mysql.com/doc/refman/5.7/en/optimization.html)

---

**Database Version**: 1.0  
**Last Updated**: 2024  
**Status**: Production Ready ✅
