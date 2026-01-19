<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customerData = [
        'name' => $_POST['name'],
        'email' => $_POST['email'],
        'phone' => $_POST['phone'],
        'address' => $_POST['address'],
        'city' => $_POST['city'],
        'zip' => $_POST['zip'],
        'country' => $_POST['country']
    ];
    
    // Get selected items from session
    $cartItems = isset($_SESSION['checkout_items']) ? $_SESSION['checkout_items'] : [];
    
    if (empty($cartItems)) {
        $_SESSION['error_message'] = 'No items to checkout';
        header('Location: cart.php');
        exit;
    }
    
    $orderResult = createOrder($customerData, $cartItems);
    
    if ($orderResult) {
        $_SESSION['order_data'] = [
            'order_id' => $orderResult['order_id'],
            'order_number' => $orderResult['order_number'],
            'name' => $customerData['name'],
            'email' => $customerData['email'],
            'total' => $orderResult['total'],
            'items' => $cartItems
        ];
        
        // Remove checked out items from cart
        foreach ($cartItems as $item) {
            removeFromCart($item['id']);
        }
        
        // Clear checkout items from session
        unset($_SESSION['checkout_items']);
        
        header('Location: order-success.php');
        exit;
    } else {
        $_SESSION['error'] = 'Failed to process order. Please try again.';
        header('Location: checkout.php');
        exit;
    }
}

header('Location: checkout.php');
exit;
?>