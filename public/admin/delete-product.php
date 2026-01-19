<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/admin_functions.php';

requireAdmin();

if (!isset($_GET['id'])) {
    header('Location: products.php');
    exit;
}

$productId = (int)$_GET['id'];
$result = deleteProduct($productId);

if ($result['success']) {
    $_SESSION['success_message'] = 'Product deleted successfully!';
} else {
    $_SESSION['error_message'] = $result['message'];
}

header('Location: products.php');
exit;
?>