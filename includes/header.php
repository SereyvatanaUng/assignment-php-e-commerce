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
                    <a href="index.php" class="text-2xl font-bold text-gray-800"><?php echo SITE_NAME; ?></a>
                </div>
                <div class="hidden md:flex items-center space-x-4">
                    <a href="index.php" class="py-2 px-4 text-gray-700 hover:text-blue-600 transition">Home</a>
                    <a href="products.php" class="py-2 px-4 text-gray-700 hover:text-blue-600 transition">Products</a>
                    <a href="cart.php" class="py-2 px-4 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                        Cart (<?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?>)
                    </a>
                </div>
            </div>
        </div>
    </nav>
