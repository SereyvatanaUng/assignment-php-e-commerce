<?php
require_once 'database.php';

// Add new product
function addProduct($name, $description, $price, $image, $stock) {
    try {
        $db = getDB();
        
        $query = "INSERT INTO products (name, description, price, image, stock) 
                  VALUES (:name, :description, :price, :image, :stock) RETURNING id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':price', $price);
        $stmt->bindParam(':image', $image);
        $stmt->bindParam(':stock', $stock);
        $stmt->execute();
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return ['success' => true, 'product_id' => $result['id']];
    } catch(PDOException $e) {
        error_log("Add product error: " . $e->getMessage());
        return ['success' => false, 'message' => 'Failed to add product'];
    }
}

// Update product
function updateProduct($id, $name, $description, $price, $image, $stock) {
    try {
        $db = getDB();
        
        $query = "UPDATE products SET name = :name, description = :description, 
                  price = :price, image = :image, stock = :stock WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':price', $price);
        $stmt->bindParam(':image', $image);
        $stmt->bindParam(':stock', $stock);
        $stmt->execute();
        
        return ['success' => true];
    } catch(PDOException $e) {
        error_log("Update product error: " . $e->getMessage());
        return ['success' => false, 'message' => 'Failed to update product'];
    }
}

// Delete product
function deleteProduct($id) {
    try {
        $db = getDB();
        
        $query = "DELETE FROM products WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        return ['success' => true];
    } catch(PDOException $e) {
        error_log("Delete product error: " . $e->getMessage());
        return ['success' => false, 'message' => 'Failed to delete product'];
    }
}

// Get all orders for admin
function getAllOrders() {
    try {
        $db = getDB();
        
        $query = "SELECT o.*, c.name as customer_name, c.email as customer_email,
                  u.username, u.full_name as user_full_name
                  FROM orders o 
                  LEFT JOIN customers c ON o.customer_id = c.id
                  LEFT JOIN users u ON o.user_id = u.id
                  ORDER BY o.created_at DESC";
        $stmt = $db->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch(PDOException $e) {
        error_log("Get orders error: " . $e->getMessage());
        return [];
    }
}

// Update order status with optional rejection reason
function updateOrderStatus($orderId, $status, $rejectionReason = null) {
    try {
        $db = getDB();
        
        if ($status === 'rejected' && $rejectionReason) {
            $query = "UPDATE orders SET status = :status, rejection_reason = :rejection_reason WHERE id = :order_id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':status', $status);
            $stmt->bindParam(':rejection_reason', $rejectionReason);
            $stmt->bindParam(':order_id', $orderId);
        } else {
            $query = "UPDATE orders SET status = :status WHERE id = :order_id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':status', $status);
            $stmt->bindParam(':order_id', $orderId);
        }
        
        $stmt->execute();
        
        return ['success' => true];
    } catch(PDOException $e) {
        error_log("Update order status error: " . $e->getMessage());
        return ['success' => false, 'message' => 'Failed to update order status'];
    }
}

// Get dashboard statistics
function getDashboardStats() {
    try {
        $db = getDB();
        
        $stats = [];
        
        // Total products
        $query = "SELECT COUNT(*) as count FROM products";
        $stmt = $db->query($query);
        $stats['total_products'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
        
        // Total orders
        $query = "SELECT COUNT(*) as count FROM orders";
        $stmt = $db->query($query);
        $stats['total_orders'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
        
        // Total revenue
        $query = "SELECT SUM(total_amount) as total FROM orders WHERE status != 'cancelled' AND status != 'rejected'";
        $stmt = $db->query($query);
        $stats['total_revenue'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
        
        // Total customers
        $query = "SELECT COUNT(*) as count FROM users WHERE role = 'customer'";
        $stmt = $db->query($query);
        $stats['total_customers'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
        
        return $stats;
    } catch(PDOException $e) {
        error_log("Get stats error: " . $e->getMessage());
        return [];
    }
}
?>