<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

$pageTitle = 'Products';
include '../includes/header.php';

$products = getProducts();
?>

<main class="max-w-7xl mx-auto px-4 py-12">
    <h1 class="text-4xl font-bold text-gray-800 mb-8">Our Products</h1>

    <?php if (isAdmin()): ?>
        <div class="bg-blue-50 border border-blue-200 text-blue-700 px-4 py-3 rounded mb-6">
            You are logged in as Admin. Go to <a href="/admin/dashboard.php" class="font-semibold underline">Admin Dashboard</a> to manage products.
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
        <?php foreach ($products as $product): ?>
            <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition">
                <a href="product-detail.php?id=<?php echo $product['id']; ?>">
                    <img src="<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>" class="w-full h-48 object-cover hover:scale-105 transition">
                </a>
                <div class="p-4">
                    <a href="product-detail.php?id=<?php echo $product['id']; ?>">
                        <h3 class="text-lg font-bold text-gray-800 mb-2 hover:text-blue-600 transition"><?php echo $product['name']; ?></h3>
                    </a>
                    <p class="text-gray-600 text-sm mb-4"><?php echo substr($product['description'], 0, 60); ?>...</p>
                    <div class="flex justify-between items-center mb-3">
                        <span class="text-xl font-bold text-blue-600">$<?php echo number_format($product['price'], 2); ?></span>
                        <span class="text-sm text-gray-600"><?php echo $product['stock']; ?> in stock</span>
                    </div>
                    <div class="flex space-x-2">
                        <a href="product-detail.php?id=<?php echo $product['id']; ?>" class="flex-1 bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition text-sm text-center">
                            View Details
                        </a>
                        <?php if (isLoggedIn() && !isAdmin()): ?>
                            <a href="add-to-cart.php?id=<?php echo $product['id']; ?>" class="flex-1 bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition text-sm text-center">
                                Quick Add
                            </a>
                        <?php elseif (!isLoggedIn()): ?>
                            <a href="login.php?redirect=<?php echo urlencode('product-detail.php?id=' . $product['id']); ?>" class="flex-1 bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition text-sm text-center">
                                Quick Add
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</main>

<?php include '../includes/footer.php'; ?>