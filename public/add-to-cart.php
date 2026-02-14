<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

// Require login
if (!isLoggedIn()) {
    $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
    header('Location: login.php');
    exit;
}

// Block admins from adding to cart
if (isAdmin()) {
    header('Location: products.php');
    exit;
}

if (isset($_GET['id'])) {
    $productId = (int)$_GET['id'];
    $product = getProductById($productId);
    
    if ($product && $product['stock'] > 0) {
        addToCart($productId);
        $_SESSION['success_message'] = 'Product added to cart!';
    } else {
        $_SESSION['error_message'] = 'Product not available!';
    }
}

// Redirect back or to products page
if (isset($_SERVER['HTTP_REFERER'])) {
    header('Location: ' . $_SERVER['HTTP_REFERER']);
} else {
    header('Location: products.php');
}
exit;
?>