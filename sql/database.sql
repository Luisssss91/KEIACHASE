-- Create database
CREATE DATABASE IF NOT EXISTS keia_chase_store;
USE keia_chase_store;

-- Products table
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id VARCHAR(20) UNIQUE NOT NULL,
    name VARCHAR(255) NOT NULL,
    category VARCHAR(100) NOT NULL,
    stock INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Customers table
CREATE TABLE IF NOT EXISTS customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id VARCHAR(20) UNIQUE NOT NULL,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255),
    phone VARCHAR(20),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Orders table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id VARCHAR(20) UNIQUE NOT NULL,
    customer_id INT,
    total_amount DECIMAL(10,2) NOT NULL,
    status ENUM('pending', 'processing', 'completed', 'cancelled') DEFAULT 'pending',
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id)
);

-- Order items table
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT,
    product_id INT,
    quantity INT NOT NULL,
    unit_price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- Insert sample data
INSERT INTO products (product_id, name, category, stock, price, description) VALUES
('PRD-001', 'Wireless Bluetooth Headphones', 'Electronics', 42, 79.99, 'High-quality wireless headphones with noise cancellation'),
('PRD-002', 'Stainless Steel Water Bottle', 'Home & Kitchen', 8, 24.99, 'Durable stainless steel water bottle, 1L capacity'),
('PRD-003', 'Organic Cotton T-Shirt', 'Clothing', 0, 19.99, 'Comfortable organic cotton t-shirt, available in multiple colors'),
('PRD-004', 'Smart Fitness Tracker', 'Electronics', 15, 49.99, 'Track your steps, heart rate, and sleep patterns');

INSERT INTO customers (customer_id, name, email, phone, address) VALUES
('CUST-001', 'Michael Johnson', 'michael@email.com', '+1234567890', '123 Main St, New York, NY'),
('CUST-002', 'Sarah Williams', 'sarah@email.com', '+1234567891', '456 Oak Ave, Los Angeles, CA'),
('CUST-003', 'Robert Davis', 'robert@email.com', '+1234567892', '789 Pine Rd, Chicago, IL'),
('CUST-004', 'Jennifer Miller', 'jennifer@email.com', '+1234567893', '321 Elm St, Houston, TX');

INSERT INTO orders (order_id, customer_id, total_amount, status) VALUES
('ORD-7821', 1, 142.50, 'completed'),
('ORD-7820', 2, 89.99, 'processing'),
('ORD-7819', 3, 245.75, 'completed'),
('ORD-7818', 4, 56.25, 'cancelled');

INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES
(1, 1, 1, 79.99),
(1, 2, 2, 24.99),
(2, 4, 1, 49.99),
(2, 3, 2, 19.99),
(3, 1, 2, 79.99),
(3, 4, 1, 49.99),
(4, 2, 2, 24.99);