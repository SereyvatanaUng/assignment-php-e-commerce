-- Create database (run this first)
CREATE DATABASE "php-e-commerce";

-- Connect to php-e-commerce database, then run:

CREATE TABLE products (
    id SERIAL PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    image VARCHAR(500),
    stock INTEGER DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Customers table
CREATE TABLE customers (
    id SERIAL PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    phone VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Orders table
CREATE TABLE orders (
    id SERIAL PRIMARY KEY,
    customer_id INTEGER REFERENCES customers(id),
    order_number VARCHAR(50) UNIQUE NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    status VARCHAR(50) DEFAULT 'pending',
    shipping_address TEXT,
    city VARCHAR(100),
    zip_code VARCHAR(20),
    country VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Order items table
CREATE TABLE order_items (
    id SERIAL PRIMARY KEY,
    order_id INTEGER REFERENCES orders(id) ON DELETE CASCADE,
    product_id INTEGER REFERENCES products(id),
    quantity INTEGER NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert sample products
INSERT INTO products (name, description, price, image, stock) VALUES
('Wireless Headphones', 'Premium wireless headphones with noise cancellation', 99.99, 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=400', 50),
('Smart Watch', 'Feature-rich smartwatch with health tracking', 249.99, 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=400', 30),
('Laptop Backpack', 'Durable backpack with laptop compartment', 79.99, 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=400', 100),
('Bluetooth Speaker', 'Portable speaker with amazing sound quality', 59.99, 'https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?w=400', 75),
('Wireless Mouse', 'Ergonomic wireless mouse for productivity', 29.99, 'https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?w=400', 150),
('USB-C Hub', 'Multi-port USB-C hub with fast data transfer', 49.99, 'https://images.unsplash.com/photo-1625948515291-69613efd103f?w=400', 60);

-- Create indexes for better performance
CREATE INDEX idx_orders_customer_id ON orders(customer_id);
CREATE INDEX idx_order_items_order_id ON order_items(order_id);
CREATE INDEX idx_order_items_product_id ON order_items(product_id);