-- complete_database_setup.sql
-- Complete Database Setup for PHP E-Commerce

-- ============================================
-- 1. CREATE DATABASE
-- ============================================
CREATE DATABASE IF NOT EXISTS "php-e-commerce";

-- Connect to the database
\c "php-e-commerce"

-- ============================================
-- 2. CREATE TABLES
-- ============================================

-- Users table (Admin and Customer)
CREATE TABLE IF NOT EXISTS users (
    id SERIAL PRIMARY KEY,
    username VARCHAR(100) UNIQUE NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(50) DEFAULT 'customer',
    full_name VARCHAR(255),
    phone VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Products table
CREATE TABLE IF NOT EXISTS products (
    id SERIAL PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    image VARCHAR(500),
    stock INTEGER DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Customers table (for guest checkout or additional customer info)
CREATE TABLE IF NOT EXISTS customers (
    id SERIAL PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    phone VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Orders table
CREATE TABLE IF NOT EXISTS orders (
    id SERIAL PRIMARY KEY,
    customer_id INTEGER REFERENCES customers(id),
    user_id INTEGER REFERENCES users(id),
    order_number VARCHAR(50) UNIQUE NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    status VARCHAR(50) DEFAULT 'pending',
    shipping_address TEXT,
    city VARCHAR(100),
    zip_code VARCHAR(20),
    country VARCHAR(100),
    notes TEXT,
    rejection_reason TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Order items table
CREATE TABLE IF NOT EXISTS order_items (
    id SERIAL PRIMARY KEY,
    order_id INTEGER REFERENCES orders(id) ON DELETE CASCADE,
    product_id INTEGER REFERENCES products(id),
    quantity INTEGER NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Payments table
CREATE TABLE IF NOT EXISTS payments (
    id SERIAL PRIMARY KEY,
    order_id INTEGER REFERENCES orders(id) ON DELETE CASCADE,
    payment_method VARCHAR(50) NOT NULL,
    payment_status VARCHAR(50) DEFAULT 'pending',
    transaction_id VARCHAR(255),
    amount DECIMAL(10, 2) NOT NULL,
    payment_date TIMESTAMP,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================
-- 3. CREATE INDEXES FOR PERFORMANCE
-- ============================================
CREATE INDEX IF NOT EXISTS idx_orders_customer_id ON orders(customer_id);
CREATE INDEX IF NOT EXISTS idx_orders_user_id ON orders(user_id);
CREATE INDEX IF NOT EXISTS idx_order_items_order_id ON order_items(order_id);
CREATE INDEX IF NOT EXISTS idx_order_items_product_id ON order_items(product_id);
CREATE INDEX IF NOT EXISTS idx_payments_order_id ON payments(order_id);
CREATE INDEX IF NOT EXISTS idx_products_stock ON products(stock);
CREATE INDEX IF NOT EXISTS idx_users_role ON users(role);

-- ============================================
-- 4. INSERT USERS (ADMIN AND CUSTOMERS)
-- ============================================

-- Admin user (password: admin123)
INSERT INTO users (username, email, password, role, full_name, phone) 
VALUES 
('admin', 'admin@shop.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'Admin User', '+1234567890')
ON CONFLICT (username) DO NOTHING;

-- Customer users (password: customer123)
INSERT INTO users (username, email, password, role, full_name, phone) 
VALUES 
('customer', 'customer@example.com', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm', 'customer', 'John Doe', '+1234567891'),
('nana', 'nana@gmail.com', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm', 'customer', 'NaNa', '+1234567892'),
('alice', 'alice@example.com', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm', 'customer', 'Alice Smith', '+1234567893'),
('bob', 'bob@example.com', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm', 'customer', 'Bob Johnson', '+1234567894')
ON CONFLICT (username) DO NOTHING;

-- ============================================
-- 5. INSERT PRODUCTS
-- ============================================
INSERT INTO products (name, description, price, image, stock) VALUES
('Wireless Headphones', 'Premium wireless headphones with active noise cancellation and 30-hour battery life', 99.99, 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=400', 50),
('Smart Watch', 'Feature-rich smartwatch with health tracking, GPS, and water resistance', 249.99, 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=400', 30),
('Laptop Backpack', 'Durable laptop backpack with multiple compartments and USB charging port', 79.99, 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=400', 100),
('Bluetooth Speaker', 'Portable Bluetooth speaker with 360-degree sound and 12-hour playtime', 59.99, 'https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?w=400', 75),
('Wireless Mouse', 'Ergonomic wireless mouse with precision tracking and long battery life', 29.99, 'https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?w=400', 150),
('USB-C Hub', '7-in-1 USB-C hub with HDMI, USB 3.0, SD card reader, and PD charging', 49.99, 'https://images.unsplash.com/photo-1625948515291-69613efd103f?w=400', 60),
('Mechanical Keyboard', 'RGB mechanical gaming keyboard with custom switches and programmable keys', 129.99, 'https://images.unsplash.com/photo-1587829741301-dc798b83add3?w=400', 40),
('Webcam HD', '1080p HD webcam with auto-focus and built-in microphone', 69.99, 'https://images.unsplash.com/photo-1587825140708-dfaf72ae4b04?w=400', 80),
('External SSD', '1TB portable external SSD with USB 3.2 Gen 2 for fast data transfer', 139.99, 'https://images.unsplash.com/photo-1597872200969-2b65d56bd16b?w=400', 55),
('Phone Stand', 'Adjustable aluminum phone stand with cable management', 24.99, 'https://images.unsplash.com/photo-1601784551446-20c9e07cdbdb?w=400', 200),
('Desk Lamp', 'LED desk lamp with adjustable brightness and color temperature', 45.99, 'https://images.unsplash.com/photo-1507473885765-e6ed057f782c?w=400', 90),
('Cable Organizer', 'Silicone cable management clips for desk organization', 12.99, 'https://images.unsplash.com/photo-1625948515291-69613efd103f?w=400', 300),
('Monitor Stand', 'Wooden monitor stand with storage space for keyboard and mouse', 54.99, 'https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?w=400', 70),
('Laptop Sleeve', 'Waterproof laptop sleeve with extra pocket for accessories', 34.99, 'https://images.unsplash.com/photo-1588872657578-7efd1f1555ed?w=400', 120),
('Wireless Charger', 'Fast wireless charging pad compatible with all Qi-enabled devices', 39.99, 'https://images.unsplash.com/photo-1591290619762-1094b85c0d53?w=400', 110)
ON CONFLICT DO NOTHING;

-- ============================================
-- 6. INSERT SAMPLE CUSTOMERS
-- ============================================
INSERT INTO customers (name, email, phone) VALUES
('John Doe', 'john@example.com', '+1234567895'),
('Jane Smith', 'jane@example.com', '+1234567896'),
('Mike Wilson', 'mike@example.com', '+1234567897')
ON CONFLICT (email) DO NOTHING;

-- ============================================
-- 7. INSERT SAMPLE ORDERS
-- ============================================
INSERT INTO orders (customer_id, user_id, order_number, total_amount, status, shipping_address, city, zip_code, country) VALUES
(1, 2, 'ORD-SAMPLE01', 379.97, 'completed', '123 Main St, Apt 4B', 'New York', '10001', 'USA'),
(2, 3, 'ORD-SAMPLE02', 189.98, 'processing', '456 Oak Avenue', 'Los Angeles', '90001', 'USA'),
(3, 4, 'ORD-SAMPLE03', 129.99, 'pending', '789 Pine Road', 'Chicago', '60601', 'USA'),
(1, 2, 'ORD-SAMPLE04', 249.99, 'rejected', '123 Main St, Apt 4B', 'New York', '10001', 'USA')
ON CONFLICT (order_number) DO NOTHING;

-- Update rejection reason for rejected order
UPDATE orders SET rejection_reason = 'Payment method verification failed. Please contact support.' WHERE order_number = 'ORD-SAMPLE04';

-- ============================================
-- 8. INSERT SAMPLE ORDER ITEMS
-- ============================================
INSERT INTO order_items (order_id, product_id, quantity, price) VALUES
-- Order 1 items (completed)
(1, 1, 2, 99.99),
(1, 5, 3, 29.99),
(1, 6, 1, 49.99),
-- Order 2 items (processing)
(2, 2, 1, 249.99),
(2, 4, 1, 59.99),
-- Order 3 items (pending)
(3, 7, 1, 129.99),
-- Order 4 items (rejected)
(4, 2, 1, 249.99)
ON CONFLICT DO NOTHING;

-- ============================================
-- 9. INSERT SAMPLE PAYMENTS
-- ============================================
INSERT INTO payments (order_id, payment_method, payment_status, transaction_id, amount, payment_date) VALUES
(1, 'credit_card', 'completed', 'TXN-CC-123456789', 379.97, NOW() - INTERVAL '5 days'),
(2, 'paypal', 'completed', 'TXN-PP-987654321', 189.98, NOW() - INTERVAL '2 days'),
(3, 'credit_card', 'pending', NULL, 129.99, NULL),
(4, 'credit_card', 'failed', 'TXN-CC-FAILED001', 249.99, NOW() - INTERVAL '1 day')
ON CONFLICT DO NOTHING;

-- ============================================
-- 10. DISPLAY SUMMARY
-- ============================================
SELECT 'Database setup completed successfully!' AS status;
SELECT COUNT(*) AS total_users FROM users;
SELECT COUNT(*) AS total_products FROM products;
SELECT COUNT(*) AS total_customers FROM customers;
SELECT COUNT(*) AS total_orders FROM orders;
SELECT COUNT(*) AS total_payments FROM payments;