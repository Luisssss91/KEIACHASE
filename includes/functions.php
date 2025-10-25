<?php
require_once 'config/database.php';

// Product functions
function getAllProducts() {
    $conn = getDBConnection();
    $sql = "SELECT * FROM products ORDER BY created_at DESC";
    $result = $conn->query($sql);
    $products = [];
    
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
    }
    
    closeDBConnection($conn);
    return $products;
}

function getProductById($id) {
    $conn = getDBConnection();
    $sql = "SELECT * FROM products WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();
    
    closeDBConnection($conn);
    return $product;
}

function addProduct($data) {
    $conn = getDBConnection();
    $sql = "INSERT INTO products (product_id, name, category, stock, price, description) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssids", $data['product_id'], $data['name'], $data['category'], $data['stock'], $data['price'], $data['description']);
    
    $result = $stmt->execute();
    closeDBConnection($conn);
    return $result;
}

function updateProduct($id, $data) {
    $conn = getDBConnection();
    $sql = "UPDATE products SET name=?, category=?, stock=?, price=?, description=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssidsi", $data['name'], $data['category'], $data['stock'], $data['price'], $data['description'], $id);
    
    $result = $stmt->execute();
    closeDBConnection($conn);
    return $result;
}

function deleteProduct($id) {
    $conn = getDBConnection();
    $sql = "DELETE FROM products WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    
    $result = $stmt->execute();
    closeDBConnection($conn);
    return $result;
}

// Order functions
function getAllOrders() {
    $conn = getDBConnection();
    $sql = "SELECT o.*, c.name as customer_name FROM orders o 
            LEFT JOIN customers c ON o.customer_id = c.id 
            ORDER BY o.order_date DESC";
    $result = $conn->query($sql);
    $orders = [];
    
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $orders[] = $row;
        }
    }
    
    closeDBConnection($conn);
    return $orders;
}

// Customer functions
function getAllCustomers() {
    $conn = getDBConnection();
    $sql = "SELECT * FROM customers ORDER BY created_at DESC";
    $result = $conn->query($sql);
    $customers = [];
    
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $customers[] = $row;
        }
    }
    
    closeDBConnection($conn);
    return $customers;
}

// Dashboard statistics
function getDashboardStats() {
    $conn = getDBConnection();
    $stats = [];
    
    // Total products
    $result = $conn->query("SELECT COUNT(*) as total FROM products");
    $stats['total_products'] = $result->fetch_assoc()['total'];
    
    // Total orders today
    $result = $conn->query("SELECT COUNT(*) as total FROM orders WHERE DATE(order_date) = CURDATE()");
    $stats['orders_today'] = $result->fetch_assoc()['total'];
    
    // Total customers
    $result = $conn->query("SELECT COUNT(*) as total FROM customers");
    $stats['total_customers'] = $result->fetch_assoc()['total'];
    
    // Today's revenue
    $result = $conn->query("SELECT COALESCE(SUM(total_amount), 0) as total FROM orders WHERE DATE(order_date) = CURDATE() AND status = 'completed'");
    $stats['today_revenue'] = $result->fetch_assoc()['total'];
    
    closeDBConnection($conn);
    return $stats;
}

// Generate unique IDs
function generateProductId() {
    $conn = getDBConnection();
    $result = $conn->query("SELECT COUNT(*) as count FROM products");
    $count = $result->fetch_assoc()['count'] + 1;
    closeDBConnection($conn);
    return 'PRD-' . str_pad($count, 3, '0', STR_PAD_LEFT);
}

function generateOrderId() {
    $conn = getDBConnection();
    $result = $conn->query("SELECT COUNT(*) as count FROM orders");
    $count = $result->fetch_assoc()['count'] + 1;
    closeDBConnection($conn);
    return 'ORD-' . str_pad($count, 4, '0', STR_PAD_LEFT);
}

function generateCustomerId() {
    $conn = getDBConnection();
    $result = $conn->query("SELECT COUNT(*) as count FROM customers");
    $count = $result->fetch_assoc()['count'] + 1;
    closeDBConnection($conn);
    return 'CUST-' . str_pad($count, 3, '0', STR_PAD_LEFT);
}
?>