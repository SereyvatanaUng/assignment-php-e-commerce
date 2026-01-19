<?php
if (!isset($_SESSION)) {
    session_start();
}
require_once __DIR__ . '/auth.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' . SITE_NAME : SITE_NAME; ?></title>
    <link href="/css/output.css" rel="stylesheet">
</head>

<body class="bg-gray-50">
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center space-x-7">
                    <a href="/index.php" class="text-2xl font-bold text-gray-800"><?php echo SITE_NAME; ?></a>
                </div>
                <div class="hidden md:flex items-center space-x-4">
                    <a href="/index.php" class="py-2 px-4 text-gray-700 hover:text-blue-600 transition">Home</a>
                    <a href="/products.php" class="py-2 px-4 text-gray-700 hover:text-blue-600 transition">Products</a>
                    <?php if (isLoggedIn()): ?>
                        <?php if (isAdmin()): ?>
                            <a href="/admin/dashboard.php" class="py-2 px-4 text-gray-700 hover:text-blue-600 transition">Admin</a>
                        <?php else: ?>
                            <!-- Customer links -->
                            <a href="/my-orders.php" class="py-2 px-4 text-gray-700 hover:text-blue-600 transition">My Orders</a>
                            <a href="/cart.php" class="py-2 px-4 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                                Cart (<?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?>)
                            </a>
                        <?php endif; ?>
                        <span class="text-gray-700">Hi, <?php echo $_SESSION['username']; ?></span>
                        <a href="/logout.php" class="py-2 px-4 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">Logout</a>
                    <?php else: ?>
                        <a href="/login.php" class="py-2 px-4 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">Login</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>