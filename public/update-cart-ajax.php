<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productId = (int)$_POST['product_id'];
    $quantity = (int)$_POST['quantity'];
    
    updateCartQuantity($productId, $quantity);
    
    $cartTotal = getCartTotal();
    
    echo json_encode([
        'success' => true,
        'cartTotal' => $cartTotal
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request'
    ]);
}
?>