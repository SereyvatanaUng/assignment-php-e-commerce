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
        $total = getCartTotal();

        $query = "INSERT INTO orders (customer_id, order_number, total_amount, shipping_address, city, zip_code, country, status) 
                  VALUES (:customer_id, :order_number, :total_amount, :address, :city, :zip, :country, 'pending') 
                  RETURNING id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':customer_id', $customerId);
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
            $stmt->bindParam(':order_id', $orderId);
            $stmt->bindParam(':product_id', $item['id']);
            $stmt->bindParam(':quantity', $item['quantity']);
            $stmt->bindParam(':price', $item['price']);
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
