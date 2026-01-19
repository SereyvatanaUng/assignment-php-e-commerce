<?php
require_once 'database.php';

function getDB()
{
    $database = new Database();
    return $database->connect();
}

function getProducts()
{
    try {
        $db = getDB();
        $query = "SELECT * FROM products WHERE stock > 0 ORDER BY id";
        $stmt = $db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching products: " . $e->getMessage());
        return [];
    }
}

function getProductById($id)
{
    try {
        $db = getDB();
        $query = "SELECT * FROM products WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching product: " . $e->getMessage());
        return null;
    }
}

function addToCart($productId)
{
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    if (isset($_SESSION['cart'][$productId])) {
        $_SESSION['cart'][$productId]++;
    } else {
        $_SESSION['cart'][$productId] = 1;
    }
}

// New function: Add to cart with specific quantity
function addToCartWithQuantity($productId, $quantity)
{
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    if (isset($_SESSION['cart'][$productId])) {
        $_SESSION['cart'][$productId] += $quantity;
    } else {
        $_SESSION['cart'][$productId] = $quantity;
    }
}

function removeFromCart($productId)
{
    if (isset($_SESSION['cart'][$productId])) {
        unset($_SESSION['cart'][$productId]);
    }
}

function updateCartQuantity($productId, $quantity)
{
    if ($quantity <= 0) {
        removeFromCart($productId);
    } else {
        $_SESSION['cart'][$productId] = $quantity;
    }
}

function getCartTotal()
{
    $total = 0;
    if (isset($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $productId => $quantity) {
            $product = getProductById($productId);
            if ($product) {
                $total += $product['price'] * $quantity;
            }
        }
    }
    return $total;
}

function getCartItems()
{
    $items = [];
    if (isset($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $productId => $quantity) {
            $product = getProductById($productId);
            if ($product) {
                $product['quantity'] = $quantity;
                $items[] = $product;
            }
        }
    }
    return $items;
}

function createOrGetCustomer($name, $email, $phone)
{
    try {
        $db = getDB();

        $query = "SELECT id FROM customers WHERE email = :email";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        $customer = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($customer) {
            return $customer['id'];
        }

        $query = "INSERT INTO customers (name, email, phone) VALUES (:name, :email, :phone) RETURNING id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':phone', $phone);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return $result['id'];
    } catch (PDOException $e) {
        error_log("Error creating customer: " . $e->getMessage());
        return false;
    }
}

function createOrder($customerData, $cartItems)
{
    try {
        $db = getDB();
        $db->beginTransaction();

        $customerId = createOrGetCustomer(
            $customerData['name'],
            $customerData['email'],
            $customerData['phone']
        );

        if (!$customerId) {
            throw new Exception("Failed to create customer");
        }

        $orderNumber = 'ORD-' . strtoupper(substr(md5(time() . $customerId), 0, 8));

        // FIXED: Calculate total from the actual cart items being ordered, not all cart items
        $total = 0;
        foreach ($cartItems as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        $userId = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;

        $query = "INSERT INTO orders (customer_id, user_id, order_number, total_amount, shipping_address, city, zip_code, country, status) 
                  VALUES (:customer_id, :user_id, :order_number, :total_amount, :address, :city, :zip, :country, 'pending') 
                  RETURNING id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':customer_id', $customerId);
        $stmt->bindParam(':user_id', $userId);
        $stmt->bindParam(':order_number', $orderNumber);
        $stmt->bindParam(':total_amount', $total);
        $stmt->bindParam(':address', $customerData['address']);
        $stmt->bindParam(':city', $customerData['city']);
        $stmt->bindParam(':zip', $customerData['zip']);
        $stmt->bindParam(':country', $customerData['country']);
        $stmt->execute();
        $orderResult = $stmt->fetch(PDO::FETCH_ASSOC);
        $orderId = $orderResult['id'];

        $query = "INSERT INTO order_items (order_id, product_id, quantity, price) 
                  VALUES (:order_id, :product_id, :quantity, :price)";
        $stmt = $db->prepare($query);

        foreach ($cartItems as $item) {
            $currentProduct = getProductById($item['id']);
            $currentPrice = $currentProduct['price'];

            $stmt->bindParam(':order_id', $orderId);
            $stmt->bindParam(':product_id', $item['id']);
            $stmt->bindParam(':quantity', $item['quantity']);
            $stmt->bindParam(':price', $currentPrice);
            $stmt->execute();

            $updateQuery = "UPDATE products SET stock = stock - :quantity WHERE id = :product_id";
            $updateStmt = $db->prepare($updateQuery);
            $updateStmt->bindParam(':quantity', $item['quantity']);
            $updateStmt->bindParam(':product_id', $item['id']);
            $updateStmt->execute();
        }

        $db->commit();

        return [
            'order_id' => $orderId,
            'order_number' => $orderNumber,
            'total' => $total
        ];
    } catch (Exception $e) {
        $db->rollBack();
        error_log("Error creating order: " . $e->getMessage());
        return false;
    }
}

function getOrderById($orderId)
{
    try {
        $db = getDB();

        $query = "SELECT o.*, c.name as customer_name, c.email as customer_email 
                  FROM orders o 
                  LEFT JOIN customers c ON o.customer_id = c.id 
                  WHERE o.id = :order_id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':order_id', $orderId);
        $stmt->execute();
        $order = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($order) {
            $query = "SELECT oi.*, p.name as product_name, p.image 
                      FROM order_items oi 
                      JOIN products p ON oi.product_id = p.id 
                      WHERE oi.order_id = :order_id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':order_id', $orderId);
            $stmt->execute();
            $order['items'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        return $order;
    } catch (PDOException $e) {
        error_log("Error fetching order: " . $e->getMessage());
        return null;
    }
}

function getCustomerOrders($userId)
{
    try {
        $db = getDB();

        $query = "SELECT * FROM orders WHERE user_id = :user_id ORDER BY created_at DESC";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching customer orders: " . $e->getMessage());
        return [];
    }
}
