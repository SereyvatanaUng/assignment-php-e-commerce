<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

if (isset($_GET['id'])) {
    $productId = (int)$_GET['id'];
    addToCart($productId);
}

header('Location: ' . $_SERVER['HTTP_REFERER']);
exit;
?>
