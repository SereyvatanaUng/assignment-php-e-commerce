<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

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

if (isset($_SERVER['HTTP_REFERER'])) {
    header('Location: ' . $_SERVER['HTTP_REFERER']);
} else {
    header('Location: products.php');
}
exit;
