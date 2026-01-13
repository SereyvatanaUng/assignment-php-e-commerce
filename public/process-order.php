<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // In a real application, you would:
    // 1. Validate all input data
    // 2. Save order to database
    // 3. Process payment
    // 4. Send confirmation email
    
    // For now, just clear the cart and redirect to success page
    $_SESSION['order_data'] = [
        'name' => $_POST['name'],
        'email' => $_POST['email'],
        'total' => getCartTotal(),
        'items' => getCartItems(),
        'order_number' => 'ORD-' . strtoupper(substr(md5(time()), 0, 8))
    ];
    
    unset($_SESSION['cart']);
    header('Location: order-success.php');
    exit;
}

header('Location: checkout.php');
exit;
?>
